<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsGrammarRule extends Model
{
    use HasFactory;
    public function grammar()
    {
        return $this->belongsTo(GrammarRule::class, "rule_id");
    }

    /**
     *  Get a collection of json stored courses IDs
     * @return collection
     */
    public function getCoursesLearnedFromAttribute($value)
    {
        $value = json_decode($value);
        if(is_array($value)){
            $courses = collect($value);
            return $courses;
        }else{
            return collect([]);
        }
    }

    /**
     * Store courses IDs in json format 
     */
    public function setCoursesLearnedFromAttribute($value){
        $this->attributes['courses_learned_from'] = json_encode($value->toArray());
    }

    /**
     * Get the lessons that contain this grammar rule and the student has studied 
     * @return collection
     */
    public function getStudentStudiedLessonsAttribute()
    {
        $user_id = session()->get("user");
        $studnt_grammar_rule = $this;
        $grammar_rule_lessons = Lesson::where("grammar_rules", "like", '%"' . $studnt_grammar_rule->rule_id . '"%')
            ->get();
        $student_courses = CoursesUser::where("user_id", $user_id)
            ->whereIn("course_id", $studnt_grammar_rule->courses_learned_from)
            ->get();
            
        $lessons = collect([""]);
        foreach ($student_courses as $student_course) {
            
            $student_course_studied_lessons = $student_course->studied_lessons->filter()->pluck("id");
            if ($grammar_rule_lessons) {
                foreach ($grammar_rule_lessons as $lesson) {
                    if ($student_course_studied_lessons->contains($lesson->id)) {
                        $lessons->push($lesson);
                    }
                }
            }
        }
        
        return $lessons->filter()->values();
    }
}
