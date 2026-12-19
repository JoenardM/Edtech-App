<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DeanController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\ForcePasswordChange;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'landing'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware(['auth', ForcePasswordChange::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Change password (forced on first sign-in for accounts with a temporary password)
    Route::get('/account/password', [AccountController::class, 'showChangePassword'])->name('password.change');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('password.update');

    // Dean: manage professor accounts
    Route::middleware(EnsureRole::class . ':dean')->prefix('/dean')->group(function () {
        Route::get('/professors', [DeanController::class, 'professors'])->name('dean.professors');
        Route::post('/professors', [DeanController::class, 'storeProfessor'])->name('dean.professors.store');
        Route::post('/professors/{professor}/reset-password', [DeanController::class, 'resetPassword'])->name('dean.professors.reset');
        Route::delete('/professors/{professor}', [DeanController::class, 'destroyProfessor'])->name('dean.professors.destroy');
    });

    // Home (instructor: taught classes, student: enrolled classes)
    Route::get('/classes', [CourseController::class, 'index'])->name('classes.index');
    Route::get('/insights/home', [CourseController::class, 'homeInsights'])->name('insights.home');

    // Create / join pop-ups
    Route::get('/classes/create', [CourseController::class, 'createDialog'])->name('classes.create');
    Route::post('/classes', [CourseController::class, 'store'])->name('classes.store');
    Route::get('/classes/join', [CourseController::class, 'joinDialog'])->name('classes.join.dialog');
    Route::post('/classes/join', [CourseController::class, 'join'])->name('classes.join');

    // Class tabs
    Route::prefix('/classes/{course}')->whereNumber('course')->group(function () {
        Route::get('/', [CourseController::class, 'stream'])->name('classes.stream');
        Route::get('/classwork', [CourseController::class, 'classwork'])->name('classes.classwork');
        Route::get('/people', [CourseController::class, 'people'])->name('classes.people');
        Route::get('/grades', [CourseController::class, 'grades'])->name('classes.grades');
        Route::post('/grading', [CourseController::class, 'updateGrading'])->name('classes.grading.update');
        Route::get('/insights', [CourseController::class, 'insightsPage'])->name('classes.insights');
        Route::get('/study-tips', [CourseController::class, 'studyTips'])->name('classes.studytips');

        // AI suggestions (JSON)
        Route::get('/ai/suggestions', [CourseController::class, 'aiSuggestions'])->middleware('throttle:20,1,ai-read')->name('classes.ai.suggestions');
        Route::get('/ai/tips', [CourseController::class, 'aiTips'])->middleware('throttle:20,1,ai-read')->name('classes.ai.tips');
        Route::post('/ai/material', [PostController::class, 'aiMaterial'])->middleware('throttle:10,1')->name('classes.ai.material');
        Route::post('/ai/rubric', [PostController::class, 'aiRubric'])->middleware('throttle:10,1')->name('classes.ai.rubric');
        Route::post('/ai/quiz', [PostController::class, 'aiQuiz'])->middleware('throttle:10,1')->name('classes.ai.quiz');

        // Pop-ups and posting (instructor)
        Route::get('/announce', [PostController::class, 'announceDialog'])->name('classes.announce.dialog');
        Route::post('/announce', [PostController::class, 'storeAnnouncement'])->name('classes.announce.store');
        Route::get('/work/new', [PostController::class, 'workDialog'])->name('classes.work.dialog');
        Route::post('/work', [PostController::class, 'storeWork'])->name('classes.work.store');
        Route::post('/topics', [PostController::class, 'storeTopic'])->name('classes.topics.store');

        // View / edit / delete classwork
        Route::get('/posts/{post}', [PostController::class, 'show'])->whereNumber('post')->name('classes.posts.show');
        Route::get('/posts/{post}/edit', [PostController::class, 'editDialog'])->whereNumber('post')->name('classes.work.edit.dialog');
        Route::post('/posts/{post}', [PostController::class, 'updateWork'])->whereNumber('post')->name('classes.posts.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroyPost'])->whereNumber('post')->name('classes.posts.destroy');

        // Student work (instructor view of everyone's turn-ins)
        Route::get('/posts/{post}/submissions', [PostController::class, 'submissions'])->whereNumber('post')->name('classes.posts.submissions');

        // Grades / turn-in
        Route::post('/posts/{post}/scores', [PostController::class, 'setScore'])->name('classes.posts.score');
        Route::post('/posts/{post}/turn-in', [PostController::class, 'turnIn'])->name('classes.posts.turnin');
        Route::post('/posts/{post}/quiz', [PostController::class, 'submitQuiz'])->whereNumber('post')->name('classes.posts.quiz.submit');
        Route::post('/posts/{post}/unsubmit', [PostController::class, 'unsubmit'])->whereNumber('post')->name('classes.posts.unsubmit');
    });

    Route::get('/attachments/{attachment}', [PostController::class, 'download'])->name('attachments.download');
    Route::get('/submissions/{submission}', [PostController::class, 'downloadSubmission'])->name('submissions.download');
});