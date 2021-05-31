<?php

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
Route::get('/', function () {
    if (session()->has('user')) {
        return  view('home');
    }
    return view('welcome');
})->name('main');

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
    //$users = userDetails('logged', "role")['authority'];
    //return $users;//view('noAccess', compact('users'));
    //$chosen_quizzes=['1','2','3'];
    //echo date("H");
    //return $vocab = Question::get();
    //return view('noAccess', compact('vocab'));
    echo "<pre>";
    $num = 50;
    $colors = ["red", "white", "black"];
    for ($i = $num / 2; $i <= $num; $i += 2) {
        for ($x = 1; $x < ($num - $i) /2; $x++) {
            echo "&nbsp;";
        }
        for ($x = 1; $x <= $i; $x++) {
            echo "<span style='color:". $colors[0] ."'>*</span>";
        }
        for ($x = 1; $x <= $num - $i; $x++) {
            echo "&nbsp;";
        }
        for ($x = 1; $x <= $i; $x++) {
            echo "<span style='color:". $colors[0] ."'>*</span>";
        }
        echo "<br/>";
    }

    for ($i = $num; $i >= 1; $i--) {
        for ($x = $i; $x < $num; $x++) {
            echo "&nbsp;";
        }
        for ($x = 1; $x <= ($i * 2) - 1; $x++) {
            echo "<span style='color:". $colors[2] ."'>*</span>";
        }
        echo "<br/>";
    }
    echo "</pre>";
});
