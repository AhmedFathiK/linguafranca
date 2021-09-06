<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Dictionary;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsVocab;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /* *
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    /* public function vocab(Dictionary $dictionary,  $filter = null)
    {
        $user_id = session()->get("user");
        //get the student's vocab related to the chosen dictionary
        $student_vocabs = StudentsVocab::select('students_vocabs.*', 'vocabs.id as wordID', 'vocabs.dictionary_id')
                ->leftJoin('vocabs', function($join){
                    $join->on('students_vocabs.word_id', '=', 'vocabs.id');
                })
                ->where("vocabs.dictionary_id", "=", $dictionary->id)
                ->where("students_vocabs.student_id", "=", $user_id)
                ->get();
        
        if($student_vocabs){//make sure there's at least one word in the quesry above
            
            //assign a defualt value detailes array to the variables of the words categories
            $weak_words = $medium_words = $strong_words = $favorite_words =  [
                "count" => 0,
                "graph_height" => 0,
                "words" => [],
                "selected" => "",
                "disabled" => ""
            ];
            $total_words = [
                "count" => count($student_vocabs),
                "words" =>  [],
                "selected" => "",
                "disabled" => ""
            ];
            //start getting detailes about each word and fill out the respective arrays created above

            foreach ($student_vocabs as $word) {
                $total_words["words"][] = $word;
                if($word->strength < 3){//a weak word
                    $weak_words["count"] += 1;
                    $weak_words["words"][] = $word;
                }elseif($word->strength < 6){ //a medium word
                    $medium_words["count"] += 1;
                    $medium_words["words"][] = $word;
                }elseif($word->strength > 5){//a strong word
                    $strong_words["count"] += 1;
                    $strong_words["words"][] = $word;
                }
                if($word->favorite == 1){//favorite word
                    $favorite_words["count"] += 1;
                    $favorite_words["words"][] = $word;
                }
            }

            //get the height of words strength graphs
            if($total_words["count"] > 0){
                $weak_words["graph_height"] = $weak_words["count"] * 100 / $total_words["count"];
                $medium_words["graph_height"] = $medium_words["count"] * 100 / $total_words["count"];
                $strong_words["graph_height"] = $strong_words["count"] * 100 / $total_words["count"];
            }
            
            //assign the words categories arrays into the $student_vocabs object
            $student_vocabs->weak_words = $weak_words;
            $student_vocabs->medium_words = $medium_words;
            $student_vocabs->strong_words = $strong_words;
            $student_vocabs->favorite_words = $favorite_words;
            $student_vocabs->total_words = $total_words;

            //disable categories from filter (select2) if they don't have any words  
            if($student_vocabs->favorite_words['count'] < 1){
                $student_vocabs->favorite_words["disabled"] = "disabled";
            }
            if($student_vocabs->weak_words['count'] < 1){
                $student_vocabs->weak_words["disabled"] = "disabled";
            }
            if($student_vocabs->medium_words['count'] < 1){
                $student_vocabs->medium_words["disabled"] = "disabled";
            }
            if($student_vocabs->strong_words['count'] < 1){
                $student_vocabs->strong_words["disabled"] = "disabled";
            }

            //get the selected filter and its vocabulary
            switch ($filter) {
                case "favourite":
                    $student_vocabs->filtered_vocab = $student_vocabs->favorite_words;
                    $student_vocabs->favorite_words["selected"] = "selected";
                    
                break;
                case "weak":
                    $student_vocabs->filtered_vocab = $student_vocabs->weak_words;
                    $student_vocabs->weak_words["selected"] = "selected";
                    
                break;
                case "medium":
                    $student_vocabs->filtered_vocab = $student_vocabs->medium_words;
                    $student_vocabs->medium_words["selected"] = "selected";
                    
                break;
                case "strong":
                    $student_vocabs->filtered_vocab = $student_vocabs->strong_words;
                    $student_vocabs->strong_words["selected"] = "selected";
                    
                break;
                default:
                    $student_vocabs->filtered_vocab = $total_words;
                    $student_vocabs->total_words["selected"] = "selected";
                    
                break;
            }
        }
        
        return view("students.review", compact("student_vocabs","dictionary", "filter"));
    } */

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
}
