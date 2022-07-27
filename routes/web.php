<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\CpIndex;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserAuth;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Dictionary;
use App\Models\Lead;
use App\Models\LeadsFollowUp;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\Notification;
use App\Models\Question;
use App\Models\SiteSetting;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsProgress;
use App\Models\StudentsQuizzesQuestion;
use App\Models\StudentsVocab;
use App\Models\Tag;
use App\Models\User;
use App\Models\Vocab;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Storage;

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

//for switching the maintenance mode on and off
/* Route::get('/down', function () {
    Artisan::call('down');
});
Route::get('/up', function () {
    Artisan::call('up');
}); */
Route::get('/migrate', function () {
    Artisan::call('migrate',['--force' => true]);
    return "All is done";
});
Route::get('/migrate-fresh', function () {
    Artisan::call('migrate:fresh',['--force' => true]);
    return "All is done";
});
Route::get('/fill_leads_last_contacted_at_field', function () {
    $leads = Lead::has("follow_ups")->get();
    foreach ($leads as $lead) {
        $last_follow_up = LeadsFollowUp::select("id", "created_at")->where("lead_id", $lead->id)->orderBy("id", "DESC")->first();
        $lead->last_contacted_at = date("Y-m-d H:i:s", strtotime($last_follow_up->created_at));
        $lead->save();
    }
    return $leads;
});
Route::get('/seed', function () {
    Artisan::call('db:seed');
    return "All is done";
});
Route::get('/run-commands-scheduler', function () {
    Artisan::call('schedule:run');
    return "All is done";
});
Route::get('/rollback', function () {
    Artisan::call('migrate:rollback');
    return "All is done";
});
Route::get('/optimize', function () {
    Artisan::call('optimize:clear');
    Artisan::call('view:clear');
    return "All is done";
});

Route::get('/addnotification', function () {
    $notification = new Notification;
    $notification->sender_id        =   14;
    $notification->receiver_id      =   session()->get("user");
    $notification_data["msg"] = "Test notification.". rand(0,10);
    $notification_data["link"] = "javascript:void(0)";
    $notification->data     = $notification_data;
    $notification->save();
    return "All is done";
});

Route::get('fill-courses', function () {
    $courses    = 20;
    $levels     = 1;
    $lessons    = 1;
    for($c=1;$c<$courses+1;$c++){
        $course = new Course;
        $course->name = "Course $c";
        $course->description = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.";
        $course->state      = "In progress";
        $course->image      = "/public/uploads/courses/2021-Jan-05/1609864699_english.png";
        $course->difficulty = "easy";
        $course->creator_id = 3;
        $course->save();
        for($l=1;$l<$levels+1;$l++){
            $level= new Level;
            $level->name = "Level $l";
            $level->course_id = $course->id;
            $level->unlocked_by = 1;
            $level->exam        = 2;
            $level->save();
            for($less=1;$less<$lessons+1;$less++){
                $lesson_order               = Lesson::select('lesson_order')->orderBy('lesson_order', 'DESC')->first();
                $lesson = new Lesson;
                $lesson->title              = "Lesson $less";
                $lesson->description        = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.";
                $lesson->text               = "<p>
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.
                                                </p>
                                                <p>
                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.
                                                </p>
                                                <p>
                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.
                                                </p>
                                                <p>
                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.
                                                </p>
                                                <p>
                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;
                                                </p>
                                                <p>
                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.
                                                </p>";
                $lesson->state              = "public";
                $lesson->image              = "/public/uploads/lessons/2021-Jan-14/1610664141_download.jpg";
                $lesson->unlocked_by        = '["1","2"]';
                $lesson->pass_all_quizzes   = 0;
                $lesson->level_id           = $level->id;
                if(!$lesson_order){
                    $lesson->lesson_order   = 1;
                }else{
                    $lesson->lesson_order   = $lesson_order->lesson_order;
                }
                $lesson->quizzes            = '["2","4"]';
                $lesson->save();
            }
        }
        
    }
});



//test
Route::get('/test', function (Request $request) {
    return now();
    $string = "ﺪﯿﺴﻟا ﺪﻤﺤﻣ نﺎﻀﻣر ﺮﻤﺳ";
    header("content-type:text/html;charset=utf-8"); 

    $words = explode(' ', $string);
$words = array_map('strrev', $words);
echo implode(' ', $words);
return [null];
    function get_string_between($string, $start, $end){
        $string = ' ' . $string;
        $ini = strpos($string, $start);
        if ($ini == 0) return '';
        $ini += strlen($start);
        $len = strpos($string, $end, $ini) - $ini;
        return substr($string, $ini, $len);
    }
    
    $fullstring = 'this {is|\'s my dog';
    return $parsed = get_string_between($fullstring, '{', '}');
    
    print_r(explode("|",$parsed)); // (result = dog)
})->name("test");
