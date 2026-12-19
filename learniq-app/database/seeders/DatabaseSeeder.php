<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Post;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Maria Villanueva',
            'email' => 'dean@pup.edu.ph',
            'password' => 'password',
            'role' => 'dean',
        ]);

        $teacher = User::create([
            'name' => 'Felipe Mendoza',
            'email' => 'instructor@pup.edu.ph',
            'password' => 'password',
            'role' => 'instructor',
        ]);

        $names = [
            'Ana Reyes', 'Ben Cruz', 'Carla Santos', 'Diego Ramos', 'Elena Garcia', 'Franco Lim',
            'Grace Tan', 'Hector Diaz', 'Isabel Flores', 'Jonas Navarro', 'Kristine Bautista', 'Luis Aquino',
        ];
        $students = collect($names)->map(fn ($n, $i) => User::create([
            'name' => $n,
            'email' => 'student' . ($i + 1) . '@pup.edu.ph',
            'password' => 'password',
            'role' => 'student',
        ]));

        $cs = Course::create([
            'instructor_id' => $teacher->id, 'name' => 'Programming Fundamentals', 'section' => 'A',
            'level' => '1st year', 'subject' => 'Computer Science', 'room' => 'Lab 2',
            'code' => '1234567', 'color' => 1,
        ]);
        $db = Course::create([
            'instructor_id' => $teacher->id, 'name' => 'Database Systems', 'section' => 'B',
            'level' => '2nd year', 'subject' => 'Information Technology', 'room' => 'Room 305',
            'code' => '7654321', 'color' => 2,
        ]);

        foreach ($students as $s) {
            $cs->students()->attach($s->id);
        }
        foreach ($students->take(6) as $s) {
            $db->students()->attach($s->id);
        }

        // Topics + graded quizzes for the first class (scores drift down on later topics).
        $quizzes = [
            ['Quiz 3: Loops', 'Loops', 85, 3],
            ['Quiz 4: Functions', 'Functions', 76, 2],
            ['Quiz 5: Arrays', 'Arrays', 61, 1],
            ['Quiz 6: Recursion', 'Recursion', 50, 0],
        ];
        foreach ($quizzes as [$title, $topicName, $mean, $daysAgo]) {
            $topic = $cs->topics()->firstOrCreate(['name' => $topicName]);
            $post = Post::create([
                'course_id' => $cs->id, 'user_id' => $teacher->id, 'topic_id' => $topic->id,
                'kind' => 'quiz', 'title' => $title, 'points' => 100,
                'due_date' => now()->subDays($daysAgo * 7)->toDateString(),
                'publish_at' => null, 'created_at' => now()->subDays($daysAgo * 7 + 3),
            ]);
            foreach ($students as $i => $s) {
                if ($i === 11 && $daysAgo === 0) {
                    continue; // one student missed the latest quiz
                }
                $score = max(20, min(100, $mean + (($i * 7) % 31) - 15));
                Submission::create([
                    'post_id' => $post->id, 'user_id' => $s->id, 'score' => $score,
                    'turned_in_at' => $post->due_date,
                ]);
            }
        }

        Post::create([
            'course_id' => $cs->id, 'user_id' => $teacher->id, 'kind' => 'material',
            'title' => 'Tracing the call stack', 'body' => 'Read this before Quiz 7.',
        ])->attachments()->create(['kind' => 'link', 'name' => 'https://example.com/call-stack', 'url' => 'https://example.com/call-stack']);

        Post::create([
            'course_id' => $cs->id, 'user_id' => $teacher->id, 'kind' => 'announcement',
            'body' => '<b>Quiz 7: Sorting</b> opens next week. Review recursion first.',
        ]);

        Post::create([
            'course_id' => $cs->id, 'user_id' => $teacher->id, 'kind' => 'quiz',
            'title' => 'Quiz 7: Sorting', 'points' => 100,
            'due_date' => now()->addDays(10)->toDateString(),
            'topic_id' => $cs->topics()->firstOrCreate(['name' => 'Sorting'])->id,
        ]);
    }
}
