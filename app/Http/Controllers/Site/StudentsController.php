<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Dictionary;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsVocab;
use Illuminate\Http\Request;

class StudentsController extends Controller
{

    public function toggleStudentFavoriteWord(StudentsVocab $student_word)
    {
        try {
            $user_id = session()->get("user");
            if($student_word->student_id != $user_id){
                return ["error" => "You haven't studied this word yet."];
            }
            //Toggle The Student's Favorite Word
            if(!$student_word->favorite){
                $student_word->favorite = 1;
                $student_word->save();
                return ["success" => "Added to favorites successfully."];
            }else{
                $student_word->favorite = 0;
                $student_word->save();
                return ["success" => "Removed from favorites successfully."];
            }
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    } 
    public function toggleStudentFavoriteGrammarRule(StudentsGrammarRule $student_rule)
    {
        try {
            $user_id = session()->get("user");
            if($student_rule->student_id != $user_id){
                return ["error" => "You haven't studied this rule yet."];
            }
            //Toggle The Student's Favorite Word
            if(!$student_rule->favorite){
                $student_rule->favorite = 1;
                $student_rule->save();
                return ["success" => "Added to favorites successfully."];
            }else{
                $student_rule->favorite = 0;
                $student_rule->save();
                return ["success" => "Removed from favorites successfully."];
            }
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    public function registrationForm()
    {
        $courses = Course::where("state", "Completed")->get();
        return view("students.registrationForm", compact("courses"));
    }
}
