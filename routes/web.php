<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\CpIndex;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserAuth;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Dictionary;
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
Route::get('/seed', function () {
    Artisan::call('db:seed');
    return "All is done";
});
Route::get('/rollback', function () {
    Artisan::call('migrate:rollback');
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
    //الملك الكامل $start = 1648551; $end = 1649497;
    //المنصورة ث بنات $start = 1647491; $end = 1648356;
    //جيهات $start = 1649503; $end = 1650008;
    
    /* for($i = 1649200; $i <= 1649497; $i++){
        $url = 'https://natega.elwatannews.com/Home/Result';

        $data = array('seating_no' => $i);

        $ch = curl_init($url);

        curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch,CURLOPT_AUTOREFERER,1);
        curl_setopt($ch,CURLOPT_POST,1);
        curl_setopt($ch,CURLOPT_POSTFIELDS,$data);

        $result = curl_exec($ch);


        curl_close($ch);
        if (stripos($result, "محمد مدحت") !== false) {
            echo "Mohamed Medhat >> $i" . "<br>";
        }else if (stripos($result, "أحمد هاني") !== false) {
            echo "Ahmed Hani >> $i" . "<br>";
        }else if (stripos($result, "احمد هاني") !== false) {
            echo "Ahmed Hani >> $i" . "<br>";
        }else if (stripos($result, "أحمد هانى") !== false) {
            echo "Ahmed Hani >> $i" . "<br>";
        }else if (stripos($result, "احمد هانى") !== false) {
            echo "Ahmed Hani >> $i" . "<br>";
        }else if (stripos($result, "شروق مدحت") !== false) {
            echo "Shrouk >> $i" . "<br>";
        }else if (stripos($result, "روان أسامة") !== false) {
            echo "Rawan >> $i" . "<br>";
        }else if (stripos($result, "روان اسامة") !== false) {
            echo "Rawan >> $i" . "<br>";
        }else if (stripos($result, "روان أسامه") !== false) {
            echo "Rawan >> $i" . "<br>";
        }else if (stripos($result, "روان اسامه") !== false) {
            echo "Rawan >> $i" . "<br>";
        }else if (stripos($result, "محمود محمد") !== false) {
            echo "Mahmoud Yasser >> $i" . "<br>";
        }else{
            echo $i . "<br>";
        }
    } */

    //print_r($result);
    /* return json_decode("[]");
    return date("Y-m-d H:i:s", time() - 86400);
    $yesterday = date("Y-m-d H:i:s", strtotime(now()) - 86400);
    $question = StudentsQuizzesQuestion::where("answered_right", null)->orderBy("id", "DESC")->first();
    $question->created_at;
    if($question->created_at < $yesterday){
        echo "yesssss";
    } */


    /* Showing dictinary vocabs
        if($request->length > 100){
            $request->length = 100;
        }

        switch ($request->order[0]["column"]) {
            case '1':
                $order_by_field = "word";
            break;
            case '2':
                $order_by_field = "wordtype";
            break;
            case '3':
                $order_by_field = "definition";
            break;
            case '4':
                $order_by_field = "translation";
            break;
            case '5':
                $order_by_field = "example";
            break;
            case '6':
                $order_by_field = "example_translation";
            break;
            default:
                $order_by_field = "id";
            break;
            }   
        $order_dir = $request->order[0]["dir"];
        $global_search_value = $request->search["value"];
        $total_vocab_count = Vocab::count();
        $vocabs_filtered_count      =  Vocab::select("id")
                                            ->where(function ($query) use($global_search_value)
                                            {
                                                $query->where("word", "like", "%" . $global_search_value . "%")
                                                    ->orwhere("wordtype", "like", "%" . $global_search_value . "%")
                                                    ->orwhere("definition", "like", "%" . $global_search_value . "%")
                                                    ->orwhere("translation", "like", "%" . $global_search_value . "%")
                                                    ->orwhere("example", "like", "%" . $global_search_value . "%")
                                                    ->orwhere("example_translation", "like", "%" . $global_search_value . "%");
                                            })
                                            ->where("word", "like", "%" . $request->columns[1]["search"]["value"] . "%")
                                            ->where("wordtype", "like", "%" . $request->columns[2]["search"]["value"] . "%")
                                            ->where("definition", "like", "%" . $request->columns[3]["search"]["value"] . "%")
                                            ->where("dictionary_id", $request->dict)
                                            ->where(function ($query){
                                                $query->where('native', 1)
                                                    ->orwhere('native', 0)
                                                    ->where('creator_id', session()->get('user'));
                                            })
                                            ->orderBy("$order_by_field", $order_dir)
                                            ->count();
        $vocabs_filtered_limited  =   Vocab::where(function ($query) use($global_search_value)
                                                {
                                                    $query->where("word", "like", "%" . $global_search_value . "%")
                                                        ->orwhere("wordtype", "like", "%" . $global_search_value . "%")
                                                        ->orwhere("definition", "like", "%" . $global_search_value . "%")
                                                        ->orwhere("translation", "like", "%" . $global_search_value . "%")
                                                        ->orwhere("example", "like", "%" . $global_search_value . "%")
                                                        ->orwhere("example_translation", "like", "%" . $global_search_value . "%");
                                                })
                                            ->where("word", "like", "%" . $request->columns[1]["search"]["value"] . "%")
                                            ->where("wordtype", "like", "%" . $request->columns[2]["search"]["value"] . "%")
                                            ->where("definition", "like", "%" . $request->columns[3]["search"]["value"] . "%")
                                            ->where("dictionary_id", $request->dict)
                                            ->where(function ($query){
                                                $query->where('native', 1)
                                                ->orwhere('native', 0)
                                                ->where('creator_id', session()->get('user'));
                                            })
                                            ->skip($request->start)
                                            ->take($request->length)
                                            ->orderBy("$order_by_field", $order_dir)
                                            ->get();
                                        

        $response_for_datatables = new stdClass;
        $response_for_datatables->draw = $request->draw;
        $response_for_datatables->recordsTotal = $total_vocab_count;
        if($vocabs_filtered_count == $total_vocab_count){
            $response_for_datatables->recordsFiltered = $total_vocab_count;
        }elseif ($vocabs_filtered_count < $total_vocab_count) {
            $response_for_datatables->recordsFiltered = $vocabs_filtered_count;
        }else{
            $response_for_datatables->recordsFiltered = $total_vocab_count;
        }

        foreach ($vocabs_filtered_limited as $word) {
            if ($word->native == 0 and $word->creator_id == session()->get('user')){
                $word->DT_RowClass = "bg-success";
            }elseif ($word->native == 0 and $word->creator_id != session()->get('user')) {
                $word->DT_RowClass = "bg-danger";
            }
            $word->DT_RowId = "word_". $word->id;
        }
        $response_for_datatables->data = $vocabs_filtered_limited;
        return response()->json($response_for_datatables); 
    */

    /* $text = "AHMED is the king";
    $url = str_replace(" ", "%2", "https://www.google.com/speech-api/v1/synthesize?text=AHMED+is+the+king&enc=mpeg&lang=en-us&speed=0.4&client=lr-language-tts&use_google_only_voices=1");
    
    $contents = file_get_contents($url);
    $name = "dictionaries/" . "1" .  "/audios/ahmed.mp3";
    $file = Storage::disk('public_uploads')->put($name, $contents);
    return basename($file); */
    $site_settings = SiteSetting::first();
        $not_suspended_students_ids = User::select("id", "role_id", "suspended")
                                    ->where("role_id", $site_settings->students_role_id)
                                    ->where('suspended', 0)
                                    ->get()
                                    ->pluck("id");
        $students_courses = CoursesUser::whereIn("user_id", $not_suspended_students_ids)
                                        ->where("state", "!=", "finished")
                                        ->get();
        $students_vocab = StudentsVocab::all("id","student_id", "courses_learned_from", "strength");
        $students_grammar = StudentsGrammarRule::all("student_id", "courses_learned_from", "strength");

        //start recording learning progress details for each student course
        foreach ($students_courses as $student_course) {
            
            $student_vocab = $students_vocab->where("student_id", $student_course->user_id)
            ->filter(function ($item) use($student_course)
            {
                return $item->courses_learned_from->contains($student_course->course_id);
            });
            $student_vocab_strength[] = $student_vocab->count() * $student_vocab->sum("strength");
            
        }
        return $student_vocab_strength;
})->name("test");
