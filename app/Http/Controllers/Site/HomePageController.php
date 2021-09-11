<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CoursesUser;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $site_settings = SiteSetting::first();
        if (session()->has('user')) {
            $user = User::find(session()->get("user"));
            $role = null;     
            $student_courses = null;
            if($user->role_id == $site_settings->students_role_id){
                $student_courses = CoursesUser::with("course")
                                                ->with("max_level")
                                                ->where("user_id", $user->id)
                                                ->where("state", "!=", "expelled")
                                                ->get();
                ########################### Study Progress ##############################
                    //for the progress bar (studied lessons / all reserved levels lessons)
                    foreach ($student_courses as $student_course) {
                        $levels = $student_course->course->levels->sortBy("level_order");
                        $student_studied_lessons_ids =  $student_course->studied_lessons->filter()->pluck("id");
                        $student_max_level = $student_course->max_level;
                        //lessons studying progress counter variable
                        $student_course->total_lessons_count = 0;
                        $student_course->studied_lessons_count = 0;
                        $student_course->reserved_levels = 0;

                        foreach ($levels as $level) {
                            if ($student_max_level) {
                                if($level->level_order <= $student_max_level->level_order){//make sure to stop counting on the last level the student has reserved from this course
                                    $level_lessons = $level->lessons;
                                    $student_course->total_lessons_count += count($level_lessons);
                                    $student_course->studied_lessons_count += count($level_lessons->whereIn("id",  $student_studied_lessons_ids));
                                    $student_course->reserved_levels += 1;
                                }else{
                                    break;
                                }
                            }else{
                                $level_lessons = $level->lessons;
                                $student_course->total_lessons_count += count($level_lessons);
                                $student_course->studied_lessons_count += count($level_lessons->whereIn("id",  $student_studied_lessons_ids));
                                $student_course->reserved_levels += 1;
                            }
                        }
                        //get progress bar percentage
                        $student_course->progress_bar_percentage = 0;
                        if($student_course->total_lessons_count > 0){//avoid division by 0
                            $student_course->progress_bar_percentage = round($student_course->studied_lessons_count * 100 / $student_course->total_lessons_count, 1);
                        }
                    }
                ######################### End Study Progress ############################

                return  view('students.home', compact("site_settings", "student_courses"));
            }elseif ($user->role_id == $site_settings->instructors_role_id) {
                return  view('instructors.home', compact("site_settings", "student_courses"));
            }
            
            
        }else{
            return view('welcome');
        }
        
    }
}
