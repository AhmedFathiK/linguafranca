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
                $role = "student";
                $student_courses = CoursesUser::with("course")
                                                ->where("user_id", "=", $user->id)
                                                ->get();
            }
            return  view('home', compact("site_settings", "student_courses", "role"));
        }else{
            return view('welcome');
        }
        
    }
}
