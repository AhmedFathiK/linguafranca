<?php

use App\Http\Controllers\Site\HomePageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Site\UserAuth;
use App\Models\Group;
use App\Models\GroupsTimeline;
use App\Models\User;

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
Route::post('/session', [UserAuth::class, 'userLogin']);
Route::get('/session', function () {
    return redirect('login');
});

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
    return redirect(route('login'))->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0');;
});

//main page (landing pages for logged in users and for visitors)
Route::get('/', [HomePageController::class, 'index'])->name('main');

//explore courses
Route::get('/courses', function () {
    return view('courses');
});
//test
use App\Models\Vocab;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizzesQuestions;

Route::get('/test', function () {

    $questions= Question::where('creator_id', '=', session()->get('user'))
    ->orWhere('native', '=', '1')
    ->get();

foreach($questions as $question){
$question->creator->fullname = makeFullName($question->creator);
$question->updated_user->fullname = makeFullName($question->updated_user);
}
return $questions;

});
