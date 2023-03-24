<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        
        $hasAbility = hasAbility(["view_groups", "use_cp"], "get_all");
        
        return view('site.main', compact('site_settings', 'hasAbility'));
    }
    
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function home()
    {
        $site_settings = SiteSetting::first();
        if (Auth::check()) {
            $user = User::find(session()->get("user"));    
            $student_courses = null;
            $role = null;
            $hasAbility = hasAbility(["view_groups"], "get_all");
            if($user->role_id == $site_settings->students_role_id){// home page of the students
                $role = "student";
                $student_courses = CoursesUser::with("course")
                                                ->with("max_level")
                                                ->with("group")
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
                        $student_course->merge([
                            "total_lessons_count" => 0,
                            "studied_lessons_count" => 0,
                            "reserved_levels" => 0,
                        ]);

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
                        $student_course->merge(["progress_bar_percentage" => 0]);
                        if($student_course->total_lessons_count > 0){//avoid division by 0
                            $student_course->progress_bar_percentage = round($student_course->studied_lessons_count * 100 / $student_course->total_lessons_count, 1);
                        }
                    }
                ######################### End Study Progress ############################

                return  view('students.home', compact("site_settings", "student_courses"));
            }elseif ($user->role_id == $site_settings->instructors_role_id) {// home page of the instructors
                $role = "instructor";
                $todays_groups =   Group::has("todays_session")
                                        ->with("course")
                                        ->where("instructor_id", $user->id)
                                        ->where("state", "active")
                                        ->get();
                //get all the active groups of this instructor
                $all_active_groups = Group::with("course")
                ->where("instructor_id", $user->id)
                ->get();
                return  view('employees.home', compact("todays_groups", "role", "all_active_groups", "hasAbility", "user", "site_settings"));

            }else{// home page of any other user (so we will check permissions)
                
                $role = "other";
                
                $todays_groups = null;
                $all_active_groups = null;
                if ($hasAbility["view_groups"]) {
                    $todays_groups =   Group::has("todays_session")
                                            ->with("course")
                                            ->where("state", "active")
                                            ->where("branch_id", session()->get("used_branch"))
                                            ->get();
                    //get all the active groups of all the instructors
                    $all_active_groups = Group::with("course") 
                                                ->where("state", "active")
                                                ->get();
                }
                return  view('employees.home', compact("hasAbility", "todays_groups", "role", "user", "site_settings", "all_active_groups"));
            }
            
            
        }else{
            //return view('site.main', compact('site_settings'));
            return redirect(route('login'));
        }
        
    }
    
}
