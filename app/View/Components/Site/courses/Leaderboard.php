<?php

namespace App\View\Components\site\courses;

use App\Models\Course;
use App\Models\CoursesUser;
use Illuminate\View\Component;

class Leaderboard extends Component
{
    public $course;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($course)
    {
        $this->course = $course; 
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $course_students = CoursesUser::where("course_id", $this->course)
                                    ->where("points", ">", 0)
                                    ->orderBy("points", "DESC")
                                    ->limit(100)
                                    ->with("student")
                                    ->get();
        return view('components.site.courses.leaderboard', compact("course_students"));
    }
}
