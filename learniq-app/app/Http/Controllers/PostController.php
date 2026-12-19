<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Course;
use App\Models\Post;
use App\Models\Submission;
use App\Services\HtmlSanitizer;
use App\Services\QuizSupport;
use App\Services\RubricSupport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    private function owner(Course $course)
    {
        $user = auth()->user();
        abort_unless($user->isInstructor() && $course->isTaughtBy($user), 403);

        return $user;
    }

    /** Instructor of the class, or a student enrolled in it. */
    private function viewer(Course $course)
    {
        $user = auth()->user();
        abort_unless($course->isTaughtBy($user) || ($user->isStudent() && $course->hasStudent($user)), 403);

        return $user;
    }

    /* ---------------------------------------------------------------- Dialogs */

    public function announceDialog(Course $course)
    {
        $this->owner($course);

        return view('dialogs.announce', compact('course'));
    }

    public function workDialog(Course $course)
    {
        $this->owner($course);

        return view('dialogs.work', compact('course'));
    }

    /* ------------------------------------------------------------------ Store */

    public function storeAnnouncement(Request $request, Course $course)
    {
        $user = $this->owner($course);
        $payload = $this->payload($request);

        $html = HtmlSanitizer::clean($payload['html'] ?? '');
        if (trim(strip_tags($html)) === '') {
            return response()->json(['errors' => ['html' => ['Write a message first.']]], 422);
        }
        if (mb_strlen(strip_tags($html)) > 1000) {
            return response()->json(['errors' => ['html' => ['Announcements are limited to 1000 characters.']]], 422);
        }

        $post = $course->posts()->create([
            'user_id' => $user->id,
            'kind' => 'announcement',
            'body' => $html,
        ]);

        $this->saveAttachments($post, $payload['attachments'] ?? [], $request);

        return response()->json(['ok' => true]);
    }

    public function storeWork(Request $request, Course $course)
    {
        $user = $this->owner($course);
        $payload = $this->payload($request);
        $work = $payload['work'] ?? [];

        // "Reuse post": copy an existing item of this class.
        if (!empty($work['postId'])) {
            $src = $course->posts()->with(['attachments', 'questions'])->findOrFail($work['postId']);
            $copy = $src->replicate(['publish_at']);
            $copy->user_id = $user->id;
            $copy->save();
            foreach ($src->attachments->where('kind', 'link') as $a) {
                $copy->attachments()->create($a->only(['kind', 'name', 'url']));
            }
            foreach ($src->questions as $q) {
                $copy->questions()->create($q->only(['position', 'type', 'question', 'options', 'answer']));
            }

            return response()->json(['ok' => true]);
        }

        $v = Validator::make($work, [
            'kind' => ['required', 'in:assignment,quiz,question,material'],
            'title' => ['required', 'string', 'max:200'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'due' => ['nullable', 'date'],
            'points' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'postAt' => ['nullable', 'date'],
            'visibility' => ['nullable', 'in:public,private'],
            'topic' => ['nullable', 'string', 'max:120'],
        ]);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $upcoming = !empty($work['upcoming']) && !empty($work['postAt']);
        $publishAt = $upcoming ? Carbon::parse($work['postAt']) : null;
        if ($publishAt && $publishAt->isPast()) {
            return response()->json(['errors' => ['postAt' => ['Pick a date and time in the future.']]], 422);
        }

        $dated = $work['kind'] !== 'material';
        $topic = !empty($work['topic'])
            ? $course->topics()->firstOrCreate(['name' => $work['topic']])
            : null;

        [$rubric, $rubricError] = $this->rubric($work, $work['kind'], $dated && is_numeric($work['points'] ?? null) ? (float) $work['points'] : null);
        if ($rubricError) {
            return response()->json(['errors' => ['rubric' => [$rubricError]]], 422);
        }

        $post = $course->posts()->create([
            'user_id' => $user->id,
            'topic_id' => $topic?->id,
            'kind' => $work['kind'],
            'title' => $work['title'],
            'body' => $work['instructions'] ?? null,
            'due_date' => $dated && !empty($work['due']) ? $work['due'] : null,
            'points' => $dated && isset($work['points']) && $work['points'] !== '' ? $work['points'] : null,
            'weight' => $dated && isset($work['weight']) && $work['weight'] !== '' ? $work['weight'] : null,
            'publish_at' => $publishAt,
            'visibility' => $upcoming ? ($work['visibility'] ?? 'public') : 'public',
            'rubric_json' => $rubric,
        ]);

        $this->saveAttachments($post, $work['attachments'] ?? [], $request);
        if ($post->kind === 'quiz') {
            $this->saveQuestions($post, (array) ($work['questions'] ?? []));
        }

        return response()->json(['ok' => true]);
    }

    /** Draft a material with AI. Nothing is saved: the instructor reviews it in the form first. */
    public function aiMaterial(Request $request, Course $course)
    {
        $this->owner($course);

        $v = Validator::make($request->all(), [
            'topic' => ['required', 'string', 'max:200'],
            'details' => ['nullable', 'string', 'max:1000'],
            'format' => ['nullable', 'in:text,pptx,pdf'],
        ]);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $ai = app(\App\Services\AiSuggester::class);
        if (!$ai->enabled()) {
            return response()->json(['message' => 'AI is not set up yet. Add an API key in the .env file.'], 503);
        }

        // Only the class name and what the instructor typed are sent. No student data.
        $result = $ai->generateMaterial((string) $course->name, trim($request->input('topic')), trim((string) $request->input('details')), (string) $request->input('format', 'text'));
        if (!$result) {
            return response()->json(['message' => "The AI couldn't write the material right now. Try again, or create it yourself."], 502);
        }

        return response()->json($result);
    }

    /** Draft a rubric. Nothing is saved: the instructor edits it in the form and saves to approve. */
    public function aiRubric(Request $request, Course $course)
    {
        $this->owner($course);

        $v = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:200'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'points' => ['required', 'numeric', 'min:1', 'max:1000'],
        ]);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        // Only the title, instructions and points are sent. No student data.
        return response()->json(app(\App\Services\AiSuggester::class)->generateRubric(
            trim($request->input('title')),
            trim((string) $request->input('instructions')),
            (float) $request->input('points'),
        ));
    }

    /** Draft quiz questions with AI. Nothing is saved: the instructor reviews them in the form first. */
    public function aiQuiz(Request $request, Course $course)
    {
        $this->owner($course);

        $v = Validator::make($request->all(), [
            'topic' => ['required', 'string', 'max:200'],
            'count' => ['nullable', 'integer', 'min:3', 'max:15'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $ai = app(\App\Services\AiSuggester::class);
        if (!$ai->enabled()) {
            return response()->json(['message' => 'AI is not set up yet. Add an API key in the .env file.'], 503);
        }

        $list = $ai->generateQuiz((string) $course->name, trim($request->input('topic')), (int) $request->input('count', 8), trim((string) $request->input('details')));
        if (!$list) {
            return response()->json(['message' => "The AI couldn't write the questions right now. Try again, or add them yourself."], 502);
        }

        // Same shape the form uses
        return response()->json(['questions' => array_map(fn ($q) => [
            'type' => $q['type'],
            'question' => $q['question'],
            'options' => $q['options'],
            'correct' => $q['type'] === 'short' ? null : $q['answer'],
            'answers' => $q['type'] === 'short' ? $q['answer'] : [],
        ], $list)]);
    }

    /** Student answers a quiz built inside LearnIQ. It is scored automatically. */
    public function submitQuiz(Request $request, Course $course, Post $post)
    {
        $user = auth()->user();
        abort_unless($user->isStudent() && $course->hasStudent($user), 403);
        abort_unless($post->course_id === $course->id && $post->kind === 'quiz' && $post->visibility === 'public', 404);

        if ($post->publish_at && $post->publish_at->isFuture()) {
            return back()->with('status', 'This opens on ' . $post->publish_at->format('M j, Y \a\t g:i A') . '.');
        }

        $questions = $post->questions;
        abort_if($questions->isEmpty(), 404);

        $sub = Submission::firstOrNew(['post_id' => $post->id, 'user_id' => $user->id]);
        if ($sub->turned_in_at) {
            return back()->with('status', 'You already submitted this quiz.');
        }

        $given = [];
        foreach ($questions as $q) {
            $v = $request->input('a.' . $q->id);
            $given[$q->id] = is_scalar($v) ? mb_substr(trim((string) $v), 0, 300) : '';
        }

        $res = QuizSupport::grade($questions, $given);
        $score = $post->points !== null
            ? round($res['correct'] / max(1, $res['total']) * (float) $post->points, 2)
            : $res['correct'];

        $sub->answers = $given;
        $sub->score = $score;
        $sub->turned_in_at = now();
        $sub->save();

        return redirect()->route('classes.posts.show', [$course, $post])
            ->with('status', "Quiz submitted. You got {$res['correct']} of {$res['total']} correct.");
    }

    private function quizHasAnswers(Post $post): bool
    {
        return $post->submissions()->whereNotNull('turned_in_at')->exists();
    }

    /**
     * The rubric submitted with the form, checked against the post's points.
     *
     * @return array{0: ?array, 1: ?string} rubric rows (null = none) and an error message
     */
    private function rubric(array $work, string $kind, ?float $points): array
    {
        $rows = in_array($kind, ['assignment', 'question'], true)
            ? RubricSupport::clean((array) ($work['rubric'] ?? []))
            : [];
        if (!$rows) {
            return [null, null];
        }
        if ($points === null || abs(RubricSupport::total($rows) - $points) > 0.001) {
            return [null, 'The rubric points must add up to the points of this item.'];
        }

        return [$rows, null];
    }

    /** Replace a quiz's questions with a cleaned list. */
    private function saveQuestions(Post $post, array $raw): void
    {
        $post->questions()->delete();
        foreach (QuizSupport::sanitize($raw) as $i => $q) {
            $post->questions()->create([
                'position' => $i,
                'type' => $q['type'],
                'question' => $q['question'],
                'options' => $q['options'],
                'answer' => $q['answer'],
            ]);
        }
    }

    public function storeTopic(Request $request, Course $course)
    {
        $this->owner($course);
        $payload = $this->payload($request);

        $v = Validator::make($payload, ['name' => ['required', 'string', 'max:120']]);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $course->topics()->firstOrCreate(['name' => trim($payload['name'])]);

        return response()->json(['ok' => true]);
    }

    /* ------------------------------------------------------- View / edit / delete */

    public function show(Course $course, Post $post)
    {
        $user = $this->viewer($course);
        $isInstructor = $user->isInstructor();
        abort_unless($post->course_id === $course->id && $post->kind !== 'announcement', 404);

        // Students can't open private posts by guessing the URL.
        // Scheduled public posts are visible, but locked until publish_at (see the view).
        if (!$isInstructor) {
            abort_unless($post->visibility === 'public', 404);
        }

        $post->load(['attachments', 'submissions.user', 'topic', 'questions']);
        $total = $course->students()->count();

        return view('classes.post', compact('course', 'post', 'user', 'isInstructor', 'total'));
    }

    public function editDialog(Course $course, Post $post)
    {
        $this->owner($course);
        abort_unless($post->course_id === $course->id && $post->kind !== 'announcement', 404);

        $editPost = [
            'id' => $post->id,
            'kind' => $post->kind,
            'title' => $post->title,
            'instructions' => $post->body,
            'due' => $post->due_date?->format('Y-m-d'),
            'points' => $post->points,
            'weight' => $post->weight,
            'topic' => $post->topic?->name,
            'topics' => $course->topics()->pluck('name'),
            'upcoming' => (bool) ($post->publish_at && $post->publish_at->isFuture()),
            'postAt' => $post->publish_at?->format('Y-m-d\TH:i'),
            'visibility' => $post->visibility ?? 'public',
            'questions' => $post->kind === 'quiz'
                ? $post->questions->map(fn ($q) => [
                    'type' => $q->type,
                    'question' => $q->question,
                    'options' => $q->options ?? [],
                    'correct' => $q->type === 'short' ? null : $q->answer,
                    'answers' => $q->type === 'short' ? (array) $q->answer : [],
                ])->values()
                : [],
            'rubric' => $post->rubric_json ?? [],
            'quizLocked' => $post->kind === 'quiz' && $this->quizHasAnswers($post),
            'attachments' => $post->attachments->map(fn ($a) => [
                'id' => $a->id,
                'kind' => $a->kind,
                'name' => $a->name ?: $a->url,
            ])->values(),
        ];

        return view('dialogs.work', compact('course', 'editPost'));
    }

    public function updateWork(Request $request, Course $course, Post $post)
    {
        $this->owner($course);
        abort_unless($post->course_id === $course->id && $post->kind !== 'announcement', 404);
        $work = $this->payload($request)['work'] ?? [];

        $v = Validator::make($work, [
            'title' => ['required', 'string', 'max:200'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'due' => ['nullable', 'date'],
            'points' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'postAt' => ['nullable', 'date'],
            'visibility' => ['nullable', 'in:public,private'],
            'topic' => ['nullable', 'string', 'max:120'],
        ]);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        // Already-posted items keep their timing and visibility
        $keepTiming = !empty($work['keepTiming']);
        $upcoming = !$keepTiming && !empty($work['upcoming']) && !empty($work['postAt']);
        $publishAt = $upcoming ? Carbon::parse($work['postAt']) : null;
        if ($publishAt && $publishAt->isPast()) {
            return response()->json(['errors' => ['postAt' => ['Pick a date and time in the future.']]], 422);
        }

        $dated = $post->kind !== 'material';
        $points = $dated && isset($work['points']) && $work['points'] !== '' ? (float) $work['points'] : null;

        // Don't let points drop below a score that was already entered
        $highest = $post->submissions()->max('score');
        if ($points !== null && $highest !== null && $points < $highest) {
            return response()->json(['errors' => ['points' => ["Points can’t be lower than {$highest}, a score already entered."]]], 422);
        }

        [$rubric, $rubricError] = $this->rubric($work, $post->kind, $points);
        if ($rubricError) {
            return response()->json(['errors' => ['rubric' => [$rubricError]]], 422);
        }

        $topic = !empty($work['topic'])
            ? $course->topics()->firstOrCreate(['name' => $work['topic']])
            : null;

        $data = [
            'topic_id' => $topic?->id,
            'title' => $work['title'],
            'body' => $work['instructions'] ?? null,
            'due_date' => $dated && !empty($work['due']) ? $work['due'] : null,
            'points' => $points,
            'weight' => $dated && isset($work['weight']) && $work['weight'] !== '' ? (float) $work['weight'] : null,
        ];
        if (!$keepTiming) {
            $data['publish_at'] = $publishAt;
            $data['visibility'] = $upcoming ? ($work['visibility'] ?? 'public') : 'public';
        }
        if (array_key_exists('rubric', $work)) {
            $data['rubric_json'] = $rubric;
        }
        $post->update($data);

        // Remove attachments the instructor took off (only this post's), then add new ones
        $removed = $post->attachments()->whereIn('id', (array) ($work['removedAttachments'] ?? []))->get();
        foreach ($removed as $a) {
            if ($a->kind === 'file' && $a->path) {
                Storage::disk('local')->delete($a->path);
            }
            $a->delete();
        }
        $this->saveAttachments($post, $work['attachments'] ?? [], $request);

        // Questions can be changed until a student has answered
        if ($post->kind === 'quiz' && array_key_exists('questions', $work) && !$this->quizHasAnswers($post)) {
            $this->saveQuestions($post, (array) $work['questions']);
        }

        return response()->json(['ok' => true]);
    }

    public function destroyPost(Course $course, Post $post)
    {
        $this->owner($course);
        abort_unless($post->course_id === $course->id && $post->kind !== 'announcement', 404);

        foreach ($post->attachments as $a) {
            if ($a->kind === 'file' && $a->path) {
                Storage::disk('local')->delete($a->path);
            }
        }
        $post->attachments()->delete();

        // Delete submitted files before the submission records are removed
        foreach ($post->submissions as $s) {
            if ($s->file_path) {
                Storage::disk('local')->delete($s->file_path);
            }
        }
        $post->submissions()->delete();

        $post->delete();

        return response()->json(['url' => route('classes.classwork', $course)]);
    }

    /* ------------------------------------------------ Student work (instructor) */

    public function submissions(Course $course, Post $post)
    {
        $user = $this->owner($course);
        abort_unless($post->course_id === $course->id && $post->isGraded(), 404);

        $post->load('submissions');

        $rows = $course->students()->orderBy('users.name')->get()->map(function ($student) use ($post) {
            $sub = $post->submissionFor($student->id);
            $turnedIn = $sub && $sub->turned_in_at;
            $late = $turnedIn && $post->due_date && $sub->turned_in_at->gt($post->due_date->copy()->endOfDay());
            $overdue = $post->due_date && $post->due_date->copy()->endOfDay()->isPast();

            $state = match (true) {
                $turnedIn && $late => 'late',
                (bool) $turnedIn => 'turned_in',
                $sub && $sub->score !== null => 'graded',
                $overdue => 'missing',
                default => 'assigned',
            };

            return ['user' => $student, 'sub' => $sub, 'state' => $state];
        });

        $selected = $rows->firstWhere('user.id', (int) request('student'))
            ?? $rows->first(fn ($r) => $r['sub'] && $r['sub']->turned_in_at)
            ?? $rows->first();

        $counts = [
            'turned_in' => $rows->whereIn('state', ['turned_in', 'late'])->count(),
            'assigned' => $rows->whereIn('state', ['assigned', 'graded'])->count(),
            'missing' => $rows->where('state', 'missing')->count(),
        ];

        return view('classes.submissions', [
            'course' => $course, 'post' => $post, 'user' => $user, 'isInstructor' => true,
            'rows' => $rows, 'selected' => $selected, 'counts' => $counts,
        ]);
    }

    /* ---------------------------------------------------- Scores & turn-in */

    public function setScore(Request $request, Course $course, Post $post)
    {
        $this->owner($course);
        abort_unless($post->course_id === $course->id && $post->isGraded(), 404);

        $data = $request->validate([
            'user_id' => ['required', 'integer'],
            'score' => ['nullable', 'numeric', 'min:0'],
        ]);
        abort_unless($course->students()->where('users.id', $data['user_id'])->exists(), 422);

        if ($post->points !== null && ($data['score'] ?? null) !== null && $data['score'] > $post->points) {
            return response()->json(['errors' => ['score' => ["Score can’t be higher than {$post->points} points."]]], 422);
        }

        $sub = Submission::firstOrNew(['post_id' => $post->id, 'user_id' => $data['user_id']]);
        $sub->score = $data['score'] ?? null;
        $sub->save();

        return response()->json(['ok' => true, 'percent' => $sub->percent($post->points)]);
    }

    public function turnIn(Request $request, Course $course, Post $post)
    {
        $user = auth()->user();
        abort_unless($user->isStudent() && $course->hasStudent($user), 403);
        abort_unless(
            $post->course_id === $course->id && $post->isGraded() && $post->visibility === 'public'
                && $post->kind !== 'material',
            404
        );

        // Quizzes built inside LearnIQ are answered on the page, not turned in as a file
        abort_if($post->kind === 'quiz' && $post->questions()->exists(), 404);

        // Scheduled work can't be turned in until it opens
        if ($post->publish_at && $post->publish_at->isFuture()) {
            return back()->with('status', 'This opens on ' . $post->publish_at->format('M j, Y \a\t g:i A') . '. You can turn in your work once it\'s available.');
        }

        $sub = Submission::firstOrNew(['post_id' => $post->id, 'user_id' => $user->id]);
        if ($sub->turned_in_at) {
            return back()->with('status', 'You already turned this in.');
        }

        $data = $request->validate([
            'link' => ['nullable', 'url', 'max:500', 'regex:#^https?://#i'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,png,jpg,jpeg,zip'],
        ]);

        if (!$request->hasFile('file') && blank($data['link'] ?? null) && !$sub->file_path) {
            return back()->withErrors(['submission' => 'Attach a file or paste a link before turning in.'])->withInput();
        }

        if ($request->hasFile('file')) {
            // Replacing the file from an earlier (unsubmitted) turn-in
            if ($sub->file_path) {
                Storage::disk('local')->delete($sub->file_path);
            }
            $f = $request->file('file');
            $sub->file_path = $f->store("submissions/{$post->id}", 'local');
            $sub->file_name = $f->getClientOriginalName();
        }
        $sub->link = $data['link'] ?? null;
        $sub->turned_in_at = now();
        $sub->save();

        return redirect()->route('classes.posts.show', [$course, $post])
            ->with('status', 'Turned in: ' . $post->heading());
    }

    /** Student takes back a turn-in (only until the instructor enters a grade). */
    public function unsubmit(Course $course, Post $post)
    {
        $user = auth()->user();
        abort_unless($user->isStudent() && $course->hasStudent($user), 403);
        abort_unless($post->course_id === $course->id && $post->isGraded(), 404);

        $sub = Submission::where('post_id', $post->id)->where('user_id', $user->id)->first();
        if (!$sub || !$sub->turned_in_at) {
            return back();
        }
        if ($sub->score !== null) {
            return back()->with('status', 'This has already been graded, so it can’t be unsubmitted.');
        }

        // Keep the file and link so the student can edit and turn in again
        $sub->turned_in_at = null;
        $sub->save();

        return back()->with('status', 'Unsubmitted. You can edit your work and turn it in again.');
    }

    /* -------------------------------------------------------------- Download */

    public function download(Attachment $attachment)
    {
        $user = auth()->user();
        $course = $attachment->post->course;
        abort_unless($course->isTaughtBy($user) || ($user->isStudent() && $course->hasStudent($user)), 403);
        abort_unless($attachment->kind === 'file' && $attachment->path, 404);

        // Students can't download attachments of scheduled work before it opens
        $publishAt = $attachment->post->publish_at;
        abort_if(!$course->isTaughtBy($user) && $publishAt && $publishAt->isFuture(), 403);

        return Storage::disk('local')->download($attachment->path, $attachment->name);
    }

    public function downloadSubmission(Submission $submission)
    {
        $user = auth()->user();
        $course = $submission->post->course;
        abort_unless($course->isTaughtBy($user) || $submission->user_id === $user->id, 403);
        abort_unless($submission->file_path, 404);

        return Storage::disk('local')->download($submission->file_path, $submission->file_name);
    }

    /* --------------------------------------------------------------- Helpers */

    /** Dialogs send multipart: a JSON "payload" field plus optional files[]. */
    private function payload(Request $request): array
    {
        $raw = $request->input('payload');
        $data = is_string($raw) ? json_decode($raw, true) : $request->all();

        return is_array($data) ? $data : [];
    }

    /** Links come from the payload; files from files[] in the same order as the "file" entries. */
    private function saveAttachments(Post $post, array $items, Request $request): void
    {
        $files = $request->file('files', []);
        $i = 0;

        foreach ($items as $item) {
            if (($item['kind'] ?? '') === 'link') {
                $url = $item['url'] ?? '';
                if (filter_var($url, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $url)) {
                    $post->attachments()->create(['kind' => 'link', 'url' => $url, 'name' => $url]);
                }
            } elseif (($item['kind'] ?? '') === 'file') {
                $file = $files[$i++] ?? null;
                if ($file && $file->isValid() && $file->getSize() <= 10 * 1024 * 1024) {
                    $post->attachments()->create([
                        'kind' => 'file',
                        'name' => $file->getClientOriginalName(),
                        'path' => $file->store("attachments/{$post->course_id}", 'local'),
                    ]);
                }
            }
        }
    }
}