<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Post;
use App\Models\User;
use App\Services\AiSuggester;
use App\Services\GradingSystem;
use App\Services\InsightService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function __construct(private InsightService $insights, private AiSuggester $ai)
    {
    }

    /** Instructor must own the class; student must be enrolled. */
    private function member(Course $course): User
    {
        $user = auth()->user();
        abort_unless(
            $course->isTaughtBy($user) || ($user->isStudent() && $course->hasStudent($user)),
            403
        );

        return $user;
    }

    private function instructorOnly(Course $course): User
    {
        $user = $this->member($course);
        abort_unless($user->isInstructor(), 403);

        return $user;
    }

    private function studentOnly(Course $course): User
    {
        $user = $this->member($course);
        abort_unless($user->isStudent(), 403);

        return $user;
    }

    /* ------------------------------------------------------------------ Home */

    public function index()
    {
        $user = auth()->user();

        if ($user->isDean()) {
            return redirect()->route('dean.professors');
        }

        if ($user->isInstructor()) {
            $courses = $user->taughtCourses()->withCount('students')->orderBy('id')->get();
            foreach ($courses as $c) {
                $stats = $this->insights->courseStats($c);
                $c->supportCount = $stats['support']->count();
                $c->watchCount = $stats['watch']->count();
            }

            return view('classes.home', compact('courses'));
        }

        $courses = $user->enrolledCourses()->with('instructor')->orderBy('courses.id')->get();
        $lowest = null;
        foreach ($courses as $c) {
            $c->nextDue = $c->posts()->published()->graded()->where('visibility', 'public')
                ->whereDate('due_date', '>=', today())
                ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id)
                    ->where(fn ($w) => $w->whereNotNull('score')->orWhereNotNull('turned_in_at')))
                ->orderBy('due_date')->first();

            $mine = $this->insights->studentStats($c, $user)['lowest'];
            if ($mine && ($lowest === null || $mine['mine'] < $lowest['mine'])) {
                $lowest = $mine + ['course' => $c->name];
            }
        }

        return view('classes.student-home', compact('courses', 'lowest'));
    }

    /* ------------------------------------------------- Create / join dialogs */

    public function createDialog()
    {
        abort_unless(auth()->user()->isInstructor(), 403);

        return view('dialogs.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->isInstructor(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'section' => ['nullable', 'string', 'max:60'],
            'level' => ['nullable', 'string', 'max:60'],
            'subject' => ['nullable', 'string', 'max:100'],
            'room' => ['nullable', 'string', 'max:60'],
        ]);

        $course = Course::create($data + [
            'instructor_id' => $user->id,
            'code' => Course::generateCode(),
            'color' => ($user->taughtCourses()->count() % 4) + 1,
        ]);

        return response()->json(['url' => route('classes.stream', $course)]);
    }

    public function joinDialog()
    {
        abort_unless(auth()->user()->isStudent(), 403);

        return view('dialogs.join');
    }

    public function join(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->isStudent(), 403);

        $request->validate(['code' => ['required', 'digits:7']]);

        $course = Course::where('code', $request->input('code'))->first();
        if (!$course) {
            return response()->json(['errors' => ['code' => ["We couldn’t find a class with that code."]]], 422);
        }

        $user->enrolledCourses()->syncWithoutDetaching([$course->id]);

        return response()->json(['url' => route('classes.stream', $course)]);
    }

    /* ----------------------------------------------------------- Class tabs */

    public function stream(Course $course)
    {
        $user = $this->member($course);
        $isInstructor = $user->isInstructor();

        $posts = $course->posts()->published()
            ->with(['author', 'attachments', 'submissions', 'topic'])
            ->when(!$isInstructor, fn ($q) => $q->where('visibility', 'public'))
            ->orderByRaw('COALESCE(publish_at, created_at) DESC')
            ->get();

        $upcoming = $course->posts()->published()->graded()->where('visibility', 'public')
            ->whereDate('due_date', '>=', today())
            ->when(!$isInstructor, fn ($q) => $q->whereDoesntHave('submissions', fn ($s) => $s->where('user_id', $user->id)
                ->where(fn ($w) => $w->whereNotNull('score')->orWhereNotNull('turned_in_at'))))
            ->orderBy('due_date')->limit(5)->get();

        return view('classes.stream', compact('course', 'user', 'isInstructor', 'posts', 'upcoming'));
    }

    public function classwork(Course $course)
    {
        $user = $this->member($course);
        $isInstructor = $user->isInstructor();

        $base = fn () => $course->posts()->with(['attachments', 'submissions', 'topic'])
            ->where('kind', '!=', 'announcement')
            ->when(!$isInstructor, fn ($q) => $q->where('visibility', 'public'));

        $scheduled = $base()->scheduled()->orderBy('publish_at')->get();

        if ($isInstructor) {
            $upcoming = $scheduled;
        } else {
            // Scheduled (public) work first, then work that is already open and due soon
            $dueSoon = $base()->published()->graded()->whereDate('due_date', '>=', today())
                ->whereDoesntHave('submissions', fn ($s) => $s->where('user_id', $user->id)
                    ->where(fn ($w) => $w->whereNotNull('score')->orWhereNotNull('turned_in_at')))
                ->orderBy('due_date')->get();

            $upcoming = $scheduled->concat($dueSoon);
        }

        $assignments = $base()->published()->whereIn('kind', ['assignment', 'question'])->latest()->get();
        $quizzes = $base()->published()->where('kind', 'quiz')->latest()->get();
        $materials = $base()->published()->where('kind', 'material')->latest()->get();

        $topics = $course->topics()->pluck('name');
        $reusable = $course->posts()->where('kind', '!=', 'announcement')->latest()->limit(30)
            ->get(['id', 'title', 'kind'])->map->only(['id', 'title', 'kind']);

        return view('classes.classwork', compact(
            'course', 'user', 'isInstructor', 'upcoming', 'assignments', 'quizzes', 'materials', 'topics', 'reusable'
        ));
    }

    public function people(Course $course)
    {
        $user = $this->member($course);
        $students = $course->students()->get();

        return view('classes.people', [
            'course' => $course,
            'user' => $user,
            'isInstructor' => $user->isInstructor(),
            'teacher' => $course->instructor,
            'students' => $students,
        ]);
    }

    public function grades(Course $course)
    {
        $user = $this->member($course);

        if ($user->isInstructor()) {
            $stats = $this->insights->courseStats($course);
            $stats['students'] = $stats['students']->map(function ($row) {
                $row['suggestion'] = $this->studentNote($row);
                return $row;
            });

            return view('classes.grades', ['course' => $course, 'user' => $user, 'isInstructor' => true, 'stats' => $stats]);
        }

        $mine = $this->insights->studentStats($course, $user);
        $tips = $this->insights->tipsFor($course, $user);

        return view('classes.grades', [
            'course' => $course, 'user' => $user, 'isInstructor' => false,
            'mine' => $mine, 'tip' => $tips[0] ?? null,
        ]);
    }

    /** Instructor picks the scale grades are shown in for this class. */
    public function updateGrading(Request $request, Course $course)
    {
        $this->instructorOnly($course);

        $data = $request->validate([
            'grading_system' => ['required', Rule::in(GradingSystem::keys())],
            'custom_grades' => ['exclude_unless:grading_system,custom', 'required', 'array', 'min:2', 'max:20'],
            'custom_grades.*.label' => ['exclude_unless:grading_system,custom', 'required', 'string', 'max:10'],
            'custom_grades.*.min' => ['exclude_unless:grading_system,custom', 'required', 'numeric', 'min:0', 'max:100', 'distinct'],
        ], [], ['custom_grades.*.label' => 'grade', 'custom_grades.*.min' => 'starting percentage']);

        $update = ['grading_system' => $data['grading_system']];
        if ($data['grading_system'] === 'custom') {
            $rows = collect($data['custom_grades'])
                ->map(fn ($r) => ['label' => trim($r['label']), 'min' => (float) $r['min']])
                ->sortByDesc('min')->values();
            // Every percentage needs a grade, so the lowest row must start at 0
            if ($rows->last()['min'] > 0) {
                return back()->withInput()->withErrors(['custom_grades' => 'The lowest grade must start at 0%.']);
            }
            $update['custom_grades'] = $rows->all();
        }

        $course->update($update);

        return redirect()->route('classes.grades', $course)
            ->with('status', 'Grading system set to ' . GradingSystem::label($data['grading_system']) . '.');
    }

    public function insightsPage(Course $course)
    {
        $user = $this->instructorOnly($course);
        $stats = $this->insights->courseStats($course);

        return view('classes.insights', compact('course', 'user', 'stats') + ['isInstructor' => true]);
    }

    public function studyTips(Course $course)
    {
        $user = $this->studentOnly($course);
        $mine = $this->insights->studentStats($course, $user);

        return view('classes.studytips', compact('course', 'user', 'mine') + ['isInstructor' => false]);
    }

    /* ------------------------------------------------------------ AI (JSON) */

    public function aiSuggestions(Course $course)
    {
        $this->instructorOnly($course);
        $stats = $this->insights->courseStats($course);
        $rules = $this->insights->suggestionsFor($course);

        // Aggregate numbers only: no names or emails leave the server.
        $payload = [
            'students' => $stats['total'],
            'needing_support' => $stats['support']->count(),
            'turn_in_rate_percent' => $stats['turnInRate'],
            'topics' => $stats['topics']->map(fn ($t) => \Illuminate\Support\Arr::only($t, ['name', 'avg']))->all(),
        ];

        return response()->json(['suggestions' => $this->ai->improve('instructor', $payload, $rules)]);
    }

    public function aiTips(Course $course)
    {
        $user = $this->studentOnly($course);
        $mine = $this->insights->studentStats($course, $user);
        $rules = $this->insights->tipsFor($course, $user);

        $payload = [
            'average_percent' => $mine['avg'],
            'topics' => $mine['topics']->map(fn ($t) => \Illuminate\Support\Arr::only($t, ['name', 'mine', 'class']))->all(),
        ];

        return response()->json(['tips' => $this->ai->improve('student', $payload, $rules)]);
    }

    /** Aggregated summary across all of an instructor's classes (home page pop-up). */
    public function homeInsights()
    {
        $user = auth()->user();
        abort_unless($user->isInstructor(), 403);

        $topics = collect();
        $support = collect();
        $suggestions = [];

        foreach ($user->taughtCourses as $course) {
            $stats = $this->insights->courseStats($course);
            foreach ($stats['topics'] as $t) {
                $topics->push($t);
            }
            foreach ($stats['support'] as $row) {
                $support->push([
                    'name' => $row['user']->name,
                    'initial' => mb_substr($row['user']->name, 0, 1),
                    'color' => $row['user']->avatarColor(),
                ]);
            }
            foreach (array_slice($this->insights->suggestionsFor($course), 0, 2) as $s) {
                $suggestions[] = $s + ['course' => $course->name];
            }
        }

        $weak = $topics->groupBy('name')->map(fn ($g, $name) => [
            'name' => $name,
            'avg' => (int) round($g->avg('avg')),
        ])->sortBy('avg')->take(4)->values()->map(fn ($t) => $t + [
            'badge' => InsightService::badgeForPercent((float) $t['avg']),
        ]);

        return response()->json([
            'topics' => $weak,
            'support_count' => $support->count(),
            'students' => $support->take(8)->values(),
            'suggestions' => array_slice($suggestions, 0, 4),
        ]);
    }

    /* ----------------------------------------------------------------- Misc */

    private function studentNote(array $row): string
    {
        $name = $row['user']->name;
        $avg = $row['avg'];
        $scored = collect($row['items'])->where('state', 'scored')->pluck('percent')->values();

        if ($avg === null) {
            return 'No scores recorded yet. Enter scores to see suggestions.';
        }

        $trend = '';
        if ($scored->count() >= 3 && $scored->last() < $scored->first()) {
            $trend = 'Scores dropped across recent work. ';
        }
        if ($row['missing'] > 0) {
            $trend .= $row['missing'] . ' missing item' . ($row['missing'] > 1 ? 's' : '') . '. ';
        }

        return match ($row['status']['key']) {
            'risk' => $trend . 'Consider a short consultation and targeted practice.',
            'watch' => $trend . 'A check-in and an ungraded practice set could help.',
            default => $trend . 'Doing well. No action needed.',
        };
    }
}