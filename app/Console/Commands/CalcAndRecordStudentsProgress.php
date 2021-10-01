<?php

namespace App\Console\Commands;

use App\Models\CoursesUser;
use App\Models\SiteSetting;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsProgress;
use App\Models\StudentsVocab;
use App\Models\User;
use Illuminate\Console\Command;

class CalcAndRecordStudentsProgress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Students:CalcAndRecordProgress';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This is to calculate and record the students progress every specific period to show them in statistics';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $site_settings = SiteSetting::first();
        $not_suspended_students_ids = User::select("id", "role_id", "suspended")
                                    ->where("role_id", $site_settings->students_role_id)
                                    ->where('suspended', 0)
                                    ->get()
                                    ->pluck("id");
        $students_courses = CoursesUser::select("id", "user_id", "course_id", "points")
                                        ->whereIn("user_id", $not_suspended_students_ids)
                                        ->where("state", "!=", "finished")
                                        ->get();
        $students_vocab = StudentsVocab::all("student_id", "courses_learned_from", "strength");
        $students_grammar = StudentsGrammarRule::all("student_id", "courses_learned_from", "strength");

        //start recording learning progress details for each student course
        foreach ($students_courses as $student_course) {
            $student_vocab = $students_vocab->where("student_id", $student_course->user_id)
            ->filter(function ($item) use($student_course)
            {
                return $item->courses_learned_from->contains($student_course->course_id);
            });
            $student_vocab_strength = $student_vocab->count() * $student_vocab->sum("strength");

            $student_grammar = $students_grammar->where("student_id", $student_course->user_id)
            ->filter(function ($item) use($student_course)
            {
                return $item->courses_learned_from->contains($student_course->course_id);
            });
            $student_grammar_strength = $students_grammar->count() * $students_grammar->sum("strength");
            $student_progress_record = new StudentsProgress;
            $student_progress_record->student_id = $student_course->user_id;
            $student_progress_record->course_id = $student_course->course_id;
            $student_progress_record->course_user_id = $student_course->id;
            $student_progress_record->vocab_points = $student_vocab_strength;
            $student_progress_record->grammar_points = $student_grammar_strength;
            $student_progress_record->course_points = $student_course->points;
            $student_progress_record->total = $student_vocab_strength + $student_grammar_strength + $student_course->points;
            $student_progress_record->save();
        }
        
    }
}
