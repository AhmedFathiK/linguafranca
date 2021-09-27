<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Vocab extends Model
{
    use HasFactory;    
    protected $casts = ['vocab' => 'json'];
    public function dictionary(){
        return $this->belongsTo(Dictionary::class, "dictionary_id");
    }
    public function creator(){
        return $this->belongsTo(User::class, "creator_id");
    }

    /**
     * delete the word from all the tables it apears in
     */
    public function delete_from_all(){
        $deleted_word_id = $this->id;

        //delete the word from the questions
        $questions = Question::where('vocab', 'like', '%"' . $deleted_word_id .'"%')->get();
        foreach ($questions as $question) {
            $question_vocab = collect($question->vocab)->filter()->pluck("id");
            if($question_vocab->contains($deleted_word_id)){
                // remove the deleted word from the question's vocab;
                $filtered_question_vocab = $question_vocab->filter(function ($word_id, $key) use($deleted_word_id)
                {
                    return $word_id != $deleted_word_id;
                })->map(function ($word_id, $key) {
                    return "$word_id";
                });
                $question->vocab = $filtered_question_vocab->values()->toArray();
                $question->save();
            }
        }

        //delete the word from the lessons
        $lessons = Lesson::where('vocab', 'like', '%"' . $deleted_word_id .'"%')->get();
        foreach ($lessons as $lesson) {
            $lesson_vocab = collect($lesson->vocab)->filter()->pluck("id");
            if($lesson_vocab->contains($deleted_word_id)){
                // remove the deleted word from the lesson's vocab;
                $filtered_lesson_vocab = $lesson_vocab->filter(function ($word_id, $key) use($deleted_word_id)
                {
                    return $word_id != $deleted_word_id;
                })->map(function ($word_id, $key) {
                    return "$word_id";
                });
                $lesson->vocab = $filtered_lesson_vocab->values()->toArray();
                $lesson->save();
            }
        }

        //delete the word from students vocab
        $lessons = StudentsVocab::where('word_id', $deleted_word_id)->delete();

        //finally delete the word itself
        $this->delete();
    }
}
