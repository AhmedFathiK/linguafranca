<?php

namespace App\View\Components\site\courses;

use App\Models\Course;
use App\Models\CoursesUser;
use Illuminate\View\Component;

class Leaderboard extends Component
{
    public $course_id;
    public $group_id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($course, $group=null)
    {
        $this->course_id = $course; 
        $this->group_id = $group; 
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if($this->group_id){
            $course_students = CoursesUser::where("course_id", $this->course_id)
            ->where("group_id", $this->group_id)
            ->where("points", ">", 0)
            ->orderBy("points", "DESC")
            ->limit(100)
            ->with("student")
            ->get();
            return view('components.site.courses.leaderboard', compact("course_students"));
        }
        
        $course_students = CoursesUser::where("course_id", $this->course_id)
                                    ->where("points", ">", 0)
                                    ->orderBy("points", "DESC")
                                    ->limit(100)
                                    ->with("student")
                                    ->get();
        return view('components.site.courses.leaderboard', compact("course_students"));
    }
}
