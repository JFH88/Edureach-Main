<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GoApiController;
use App\Http\Controllers\GoAuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\PlacementTestController;
use App\Http\Controllers\ProfileController;

Route::get('/login', [GoAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [GoAuthController::class, 'login']);

Route::get('/register', [GoAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [GoAuthController::class, 'register']);

Route::get('/profile', [ProfileController::class, 'showProfile']);
Route::get('/profile/edit', [ProfileController::class, 'showEditProfile']);
Route::post('/profile/edit', [ProfileController::class, 'updateProfile']);

Route::post('/placement-test/start', [PlacementTestController::class, 'showIntro']);
Route::get('/placement-test', [PlacementTestController::class, 'showPlacementTest']);
Route::get('/placement-test/result', [PlacementTestController::class, 'showOutro']);

Route::post('/logout', [GoAuthController::class, 'logout'])->name('logout');

Route::get('/api-test', function () {
    $response = Http::get('http://localhost:8080/');

    if ($response->successful()) {
        return 'Connected to Go API!';
    }

    return 'Failed to connect to Go API.';
});

Route::get('/', [GoApiController::class, 'getInterests']);

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/lessons', function () {
    return view('pages.lessons');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/subject/{interest_id}', [SubjectController::class, 'showSubjects']);

Route::get('/subject', function () {
    return view('pages.subject');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/course/{subject_id}', [SubjectController::class, 'showCourse']);

Route::get('/quiz/result', [QuizController::class, 'showOutro']);

Route::get('/quiz/start/{subject_id}', [QuizController::class, 'showIntro']);

Route::get('/quiz/{subject_id}', [QuizController::class, 'showQuiz']);

Route::get('/quiz/start', function () {
    return view('quiz.quiz');
});

Route::get('/placement', function () {
    return view('placements.placement');
});

Route::get('/placement/result', function () {
    return view('placements.result');
});

Route::get('/quiz/start/{course}', [QuizController::class, 'start'])->name('quiz.start');

Route::get('/test', function() {
    return view('pages.test');
});

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students', [GoApiController::class, 'getStudents']);

Route::get('/subject/{id}/topics', [SubjectController::class, 'showSubSubjects']);

Route::get('/sub-subject/{id}', [SubjectController::class, 'showSubDetail']);
