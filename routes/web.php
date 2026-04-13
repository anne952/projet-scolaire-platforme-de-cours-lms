<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentCourseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
	Route::get('/inscription', [AuthController::class, 'show'])->name('inscription');
	Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
	Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
	Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
	Route::get('/espace-apprenant', [HomeController::class, 'dashboard'])->name('student.dashboard');
	Route::get('/two', [HomeController::class, 'dashboard'])->name('two');
	Route::get('/cours/{course}/suivi', [StudentCourseController::class, 'show'])->name('student.courses.progress');
	Route::get('/cours/{course}/lecons/{lesson}/fichier', [StudentCourseController::class, 'showLessonFile'])->name('student.courses.lesson-file');
	Route::post('/cours/{course}/suivi/suivant', [StudentCourseController::class, 'next'])->name('student.courses.next');
	Route::post('/cours/{course}/suivi/precedent', [StudentCourseController::class, 'previous'])->name('student.courses.previous');
	Route::post('/cours/{course}/suivi/auto', [StudentCourseController::class, 'autoSavePage'])->name('student.courses.autosave');
	Route::post('/cours/{course}/suivi/quiz', [StudentCourseController::class, 'markQuizPassed'])->name('student.courses.quiz');
	Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
	Route::post('/admin/courses', [AdminController::class, 'storeCourse'])->name('admin.courses.store');
	Route::put('/admin/courses/{course}', [AdminController::class, 'updateCourse'])->name('admin.courses.update');

	Route::post('/admin/lessons', [AdminController::class, 'storeLesson'])->name('admin.lessons.store');
	Route::put('/admin/lessons/{lesson}', [AdminController::class, 'updateLesson'])->name('admin.lessons.update');

	Route::post('/admin/quizzes', [AdminController::class, 'storeQuiz'])->name('admin.quizzes.store');
	Route::put('/admin/quizzes/{quiz}', [AdminController::class, 'updateQuiz'])->name('admin.quizzes.update');

	Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
	Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
});
