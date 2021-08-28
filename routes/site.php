<?php

use App\Http\Controllers\Site\CoursesController;
use App\Http\Controllers\Site\HomePageController;
use App\Http\Controllers\Site\QuizzesController;
use App\Http\Controllers\Site\StudentsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Site\UserAuth;
use App\Models\Group;
use App\Models\GroupsTimeline;
use App\Models\User;
use App\Models\Vocab;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizzesQuestions;

/*
|--------------------------------------------------------------------------
| Site Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//login
Route::post('/session', [UserAuth::class, 'userLogin'])->name("check.login");

Route::get('login/', function () {
    App::setlocale('en');
    if (session()->has('user')) {
        return redirect(route('main'));
    } else {
        return view('login');
    }
})->name('login');

//logout page
Route::get('/logout', function () {
    if (session()->has('user')) {
        session()->pull('user');
    }
    header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
    header("Pragma: no-cache"); // HTTP 1.0.
    header("Expires: 0"); // Proxies.
    return redirect(route('login'))->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0');
})->name("logout");

//main page (landing pages for logged in users and for visitors)
Route::get('/', [HomePageController::class, 'index'])->name('main');

//Browse A Student's Course

    ###################################### Courses #######################################
    Route::group(['prefix' => 'courses'], function () {
        Route::get('/{course?}', [CoursesController::class, 'index'])->name('site.browse.courses');
        Route::get('/{course?}/quiz/{quiz}', [QuizzesController::class, 'showQuiz'])->name('site.show.quiz');
        Route::post('/{course?}/quiz/{quiz}/take', [QuizzesController::class, 'takeQuiz'])->name('site.take.quiz');
        Route::post('/{course?}/quiz/{quiz}/results', [QuizzesController::class, 'showResults'])->name('site.show.quiz.results');
        Route::post('/{course?}/quiz/{quiz}/question/{question}/check/', [QuizzesController::class, 'checkQuestion'])->name('site.check.quiz.question');
        Route::get('/{course}/browse', [CoursesController::class, 'show'])->name('site.browse.course');
        Route::get('/{course}/lesson/{lesson}', [CoursesController::class, 'showLesson'])->name('site.show.lesson');
    });
    ###################################### End Courses #######################################
    
    ###################################### Vocab #######################################
    Route::group(['prefix' => 'vocab'], function () {
        Route::get('/{dictionary?}/{filter?}', [StudentsController::class, 'vocab'])->name('site.student.vocab');
        Route::post('/add-favorite/{student_word?}', [StudentsController::class, 'toggleStudentFavoriteWord'])->name('site.Add.student.favorite.word');
    });
    ###################################### End Vocab #######################################