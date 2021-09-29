<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\Quiz;
use App\Models\SiteSetting;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsQuiz;
use App\Models\StudentsVocab;
use App\Models\User;
use App\Models\Vocab;
use Illuminate\Http\Request;

class GroupsController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Group $group)
    {
        return view("groups.main");
    }

    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function showMembers(Group $group)
    {
        try {
            //get the current user
            $user = User::find(session()->get("user"));
            //a collection with the needed permissions 
            $hasAbility = collect([]);
            $hasAbility->view_groups_students = hasAbility("view_groups_students");
            //check if the current user is the instructor of this group 
            //or a user with the ability to view groups studens
            if ($group->instructor_id == $user->id or $hasAbility->view_groups_students) {
                return view("groups.members", compact("group", "hasAbility"));
            } else {
                abort(403);
            }
        } catch (\Throwable $th) {
            //throw $th;
            abort(403);
        }
    }

    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function showMembersByAjax(Group $group)
    {
        try {
            //get the current user
            $user = User::find(session()->get("user"));

            //a collection with the needed permissions 
            $hasAbility = collect([]);
            $hasAbility->view_groups_students = hasAbility("view_groups_students");
            //check if the current user is the instructor of this group 
            //or a user with the ability to view groups studens
            if ($group->instructor_id == $user->id or $hasAbility->view_groups_students) {
                $group->load("users");
                $group->all_students_vocab_strength = 0;
                $group->all_students_grammar_strength = 0;
                //get the vocab and grammar rules and their average strength of each student
                foreach ($group->users as $student_course) {
                    ################# <get-the-student-vocab-of-this-course> ####################
                    $student_course->course_vocab = StudentsVocab::where("student_id", $student_course->user_id)
                        ->where("courses_learned_from", "like", '%"' . $group->course_id . '"%')
                        ->get();

                    // get the total strength of the student's vocab depending on the strength of each student word
                    $student_course->course_vocab_strength = 0;
                    $strong_word_stength = 6;
                    foreach ($student_course->course_vocab as $word) {
                        //ignore word strength that is over $strong_word_stength to make sure strength is not over 100%
                        //if I didn't do this step, the strength overflow will compensate 
                        //the weak words' strenth, hence, we don't get accurate results 
                        if ($word->strength > $strong_word_stength) {
                            $student_course->course_vocab_strength += 6;
                        } elseif ($word->strength >= 0 and $word->strength <= 6) { //add the strength of the word to the total strength
                            $student_course->course_vocab_strength += $word->strength;
                        }
                    }
                    //now get the percentage of the total strength
                    if ($student_course->course_vocab->count() > 0) {
                        $student_course->course_vocab_strength = round($student_course->course_vocab_strength * 100  / ($student_course->course_vocab->count() * $strong_word_stength), 2);
                    }
                    ################# </get-the-student-vocab-of-this-course> ####################

                    ################# <get-the-student-grammar-rules-of-this-course> ####################
                    $student_course->course_grammar_rules = StudentsGrammarRule::where("student_id", $student_course->user_id)
                        ->where("courses_learned_from", "like", '%"' . $group->course_id . '"%')
                        ->get();

                    // get the total strength of the student's grammar rules depending on the strength of each student grammar rule
                    $student_course->course_grammar_rules_strength = 0;
                    $strong_rule_stength = 6;
                    foreach ($student_course->course_grammar_rules as $grammar_rule) {
                        //ignore grammar rule strength that is over $strong_rule_stength to make sure strength is not over 100%
                        //if I didn't do this step, the strength overflow will compensate 
                        //the weak rules' strenth, hence, we don't get accurate results 
                        if ($grammar_rule->strength > $strong_rule_stength) {
                            $student_course->course_grammar_rules_strength += 6;
                        } elseif ($grammar_rule->strength >= 0 and $grammar_rule->strength <= 6) { //add the strength of the grammar_rule to the total strength
                            $student_course->course_grammar_rules_strength += $grammar_rule->strength;
                        }
                    }
                    //now get the percentage of the total strength
                    if ($student_course->course_grammar_rules->count() > 0) {
                        $student_course->course_grammar_rules_strength = round($student_course->course_grammar_rules_strength * 100  / ($student_course->course_grammar_rules->count() * $strong_rule_stength), 2);
                    }
                    ################# </get-the-student-grammar-rules-of-this-course> ####################

                    //get overall learning strength by dividing the sum of vocab and grammar strengths by 2
                    $student_course->overall_learning_strength = round(($student_course->course_vocab_strength + $student_course->course_grammar_rules_strength) / 2, 2);
                }
            } else {
                abort(403);
            }
            return $group;
        } catch (\Throwable $th) {
            throw $th;
            abort(403);
        }
    }

    /**
     * Show the page of users who have taken quizzes.
     *
     * @return \Illuminate\Http\Response
     */
    public function showGroupTakenQuizzes(Group $group, Quiz $quiz = null)
    {
        try {
            if ($quiz) {
                if ($quiz->course_id == $group->course_id) {
                    $data_ajax_link = route('site.group.quizzes.ajax', ['group' => $group->id, 'quiz' => $quiz->id]);
                    return view("groups.quizzes", compact("group","quiz", "data_ajax_link"));
                }
                abort(404);
            }
            $data_ajax_link = route('site.group.quizzes.ajax', ['group' => $group->id]);
            return view("groups.quizzes", compact("group","quiz", "data_ajax_link"));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the data of users who have taken quizzes such as their marks and stats.
     *
     * @return \Illuminate\Http\Response
     */
    public function showGroupTakenQuizzesByAjax(Group $group, Quiz $quiz = null)
    {
        try {
            //get only active and not suspended group user
            $group_students_ids = $group->users->where('state', 'active')
                ->map(function ($user, $key) {
                    if ($user->student->suspended === 0) {
                        return $user;
                    }
                })
                ->filter()
                ->pluck('user_id');
            //get only this quizzes 
            if ($quiz) {
                if ($quiz->course_id == $group->course_id) {
                    $students_quizzes = StudentsQuiz::select('id', 'student_id', 'quiz_id', 'score', 'addon_marks', 'total_marks')
                        ->whereIn('student_id', $group_students_ids)
                        ->where('quiz_id', $quiz->id)
                        ->orderBy('id', 'ASC')
                        ->with("student:id,first_name,surname,avatar,suspended")
                        ->with("quiz:id,name,image,addon_marks")
                        ->get();
                    foreach ($students_quizzes as $student_quiz) {
                        $student_quiz->quiz_percentage = round(($student_quiz->total_marks - $student_quiz->addon_marks) * 100 / $student_quiz->score, 2);
                        $student_quiz->edit_student_addon_marks_link = route("site.update.studnet.quiz.addon.marks", ["group"=> $group->id, "student_quiz" => $student_quiz->id]);
                    }
                    return $students_quizzes;
                }

                //abort if the quiz is not of this group's course
                abort(405);
            }

            //get all the course quizzes
            $course_quizzes_ids = Quiz::select('id', 'course_id')
                ->where('course_id', $group->course_id)
                ->get()
                ->pluck('id');

            //get all the taken quizzes by this group's members
            $students_quizzes = StudentsQuiz::select('id', 'student_id', 'quiz_id', 'score', 'addon_marks', 'total_marks')
                ->whereIn('student_id', $group_students_ids)
                ->whereIn('quiz_id', $course_quizzes_ids)
                ->orderBy('quiz_id', 'ASC')
                ->orderBy('student_id', 'ASC')
                ->orderBy('id', 'ASC')
                ->with("student:id,first_name,surname,avatar,suspended")
                ->with("quiz:id,name,image,addon_marks")
                ->get();
            foreach ($students_quizzes as $student_quiz) {
                $student_quiz->quiz_percentage = round(($student_quiz->total_marks - $student_quiz->addon_marks) * 100 / $student_quiz->score, 2);
                $student_quiz->edit_student_addon_marks_link = route("site.update.studnet.quiz.addon.marks", ["group"=> $group->id, "student_quiz" => $student_quiz->id]);
            }
            return $students_quizzes;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
