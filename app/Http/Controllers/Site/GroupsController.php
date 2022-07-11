<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\GrammarRule;
use App\Models\Group;
use App\Models\GroupsPost;
use App\Models\Quiz;
use App\Models\SiteSetting;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsProgress;
use App\Models\StudentsQuiz;
use App\Models\StudentsVocab;
use App\Models\User;
use App\Models\Vocab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupsController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Group $group)
    {
        $current_user = User::findOrFail(session()->get('user'));
        $posts = GroupsPost::where("group_id", $group->id)
            ->with("creator:id,first_name,surname")
            ->with("updated_user:id,first_name,surname")
            ->with("comments")
            ->orderby("sticky", "DESC")
            ->orderBy("created_at")
            ->get();
        $hasAbility['edit_foreign_group_posts'] = hasAbility("edit_foreign_group_posts");
        return view("groups.main", compact("group", "posts", "current_user", "hasAbility"));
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
            $user_id = session()->get("user");
            $hasAbility['view_groups_students'] = hasAbility("view_groups_students");
            //check if the current user is the instructor of this group 
            //or a user with the ability to view groups studens
            if (!$group->instructor_id == $user_id and !$hasAbility['view_groups_students']) {
                abort(403);
            }
            
            $group->users = $group->users->where('state', 'active')
            ->map(function ($user, $key) {
                if ($user->student->suspended === 0) {
                    return $user;
                }
            })
            ->filter();
            //put only the students ids in an array
            $group_students_ids = $group->users->pluck("user_id");

            $group->students_course_vocab = StudentsVocab::whereIn("student_id", $group_students_ids)
                                                    ->where("courses_learned_from", "like", '%"' . $group->course_id . '"%')
                                                    ->get();
            $group->students_course_grammar = StudentsGrammarRule::whereIn("student_id", $group_students_ids)
                                                            ->where("courses_learned_from", "like", '%"' . $group->course_id . '"%')
                                                            ->get();
            //get the vocab and grammar rules and their average strength of each student
            foreach ($group->users as $student_course) {
                
                ################# <get-the-student-vocab-of-this-course> ####################
                $student_course->course_vocab = $group->students_course_vocab->where("student_id", $student_course->user_id);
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
                $student_course->course_grammar_rules = $group->students_course_grammar->where("student_id", $student_course->user_id);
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
            return $group->users;
        } catch (\Throwable $th) {
            throw $th;
            abort(403);
        }
    }

    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function searchMembersByAjax(Group $group, $search)
    {
        try {
            //get the current user
            $user_id = session()->get("user");
            //get all the group members for the search except the current user
            $group_members_ids = CoursesUser::select("user_id")
                                        ->where("group_id", $group->id)
                                        ->where("user_id", "!=", $user_id)
                                        ->get()
                                        ->pluck("user_id");
            //add the instructor's id
            $group_members_ids[] = $group->instructor_id;

            //get the members info
            $members_info = User::selectRaw("id, first_name, surname, avatar as profile_picture_url")
                                ->whereIn("id", $group_members_ids)
                                ->where(function ($query) use($search)
                                {
                                    $query->where("first_name", "like", "%$search%")->orWhere("surname", "like", "%$search%");
                                })
                                ->where("suspended", 0)
                                ->get();
            
            return $members_info;
        } catch (\Exception $ex) {
            throw $ex;
            return abort(505);
        }
    }
    /**
     * Show the page of users who have taken quizzes.
     *
     * @return \Illuminate\Http\Response
     */
    public function showGroupTakenQuizzes(Group $group, Quiz $quiz = null)
    {
        //get the current user
        $user_id = session()->get("user");

        $hasAbility['view_students_taken_quizzes'] = hasAbility("view_students_taken_quizzes");
        $hasAbility['edit_students_marks'] = hasAbility("edit_students_marks");
        //check if the current user is the instructor of this group 
        //or a user with the ability to view groups studens
        if (!$group->instructor_id == $user_id or !$hasAbility['view_students_taken_quizzes']) {
            abort(403);
        }

        //check if the link has a quiz filter
        if ($quiz) {
            //make sure the link is correct by matching the course id of the group and the quiz
            if ($quiz->course_id == $group->course_id) {
                $data_ajax_link = route('site.group.quizzes.ajax', ['group' => $group->id, 'quiz' => $quiz->id]);
                return view("groups.quizzes", compact("group","quiz", "data_ajax_link"));
            }
            abort(404);
        }

        $data_ajax_link = route('site.group.quizzes.ajax', ['group' => $group->id]);
        return view("groups.quizzes", compact("group","quiz", "hasAbility", "data_ajax_link"));
    }

    /**
     * Show the data of users who have taken quizzes such as their marks and stats.
     * 
     * @return \Illuminate\Http\Response
     */
    public function showGroupTakenQuizzesByAjax(Group $group, Quiz $quiz = null)
    {
        //get the current user
        $user_id = session()->get("user");

        $hasAbility['view_students_taken_quizzes'] = hasAbility("view_students_taken_quizzes");
        //check if the current user is the instructor of this group 
        //or a user with the ability to view groups studens
        if (!$group->instructor_id == $user_id or !$hasAbility['view_students_taken_quizzes']) {
            abort(403);
        }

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
                    $students_quizzes = StudentsQuiz::select('id', 'student_id', 'quiz_id', 'score', 'addon_marks', 'max_addon_marks', 'final_score')
                        ->whereIn('student_id', $group_students_ids)
                        ->where('quiz_id', $quiz->id)
                        ->orderBy('id', 'ASC')
                        ->with("student:id,first_name,surname,avatar,suspended")
                        ->with("quiz:id,name,image,addon_marks")
                        ->get();
                    foreach ($students_quizzes as $student_quiz) {
                        $student_quiz->quiz_percentage = 100 - $student_quiz->max_addon_marks;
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
            $students_quizzes = StudentsQuiz::select('id', 'student_id', 'quiz_id', 'score', 'addon_marks', 'max_addon_marks', 'final_score')
                ->whereIn('student_id', $group_students_ids)
                ->whereIn('quiz_id', $course_quizzes_ids)
                ->orderBy('quiz_id', 'ASC')
                ->orderBy('student_id', 'ASC')
                ->orderBy('id', 'ASC')
                ->with("student:id,first_name,surname,avatar,suspended")
                ->with("quiz:id,name,image,addon_marks")
                ->get();
            foreach ($students_quizzes as $student_quiz) {
                /* if(($student_quiz->total_marks - $student_quiz->addon_marks) == 0){
                    $student_quiz->quiz_percentage == 0;
                }else{
                    $student_quiz->quiz_percentage = round(($student_quiz->total_marks - $student_quiz->addon_marks) / $student_quiz->score * 100, 2);
                } */
                $student_quiz->quiz_percentage = 100 - $student_quiz->max_addon_marks;
                $student_quiz->edit_student_addon_marks_link = route("site.update.studnet.quiz.addon.marks", ["group"=> $group->id, "student_quiz" => $student_quiz->id]);
            }
            return $students_quizzes;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show group stats 
     */
    public function showGroupStats(Group $group, User $student = null)
    {
        //get the current user
        $user_id = session()->get("user");
        $hasAbility['view_groups_stats'] = hasAbility("view_groups_stats");
        //check if the current user is the instructor of this group 
        //or a user with the ability to view groups studens
        if (!$group->instructor_id == $user_id or !$hasAbility['view_groups_stats']) {
            abort(403);
        }
        
        //get only active and not suspended group user
        $group->users = $group->users->where('state', 'active')
        ->map(function ($user, $key) {
            if ($user->student->suspended === 0) {
                return $user;
            }
        })
        ->filter();
        $group_students_ids = $group->users->pluck('user_id');
        #################### <Get_data_For_Progress_Chart_And_Jquery_Knob> ####################
        #Chart data

        $students_progress = StudentsProgress::select("*", DB::raw("(DATE_FORMAT(created_at, '%b %Y')) as month_year"))
        ->whereIn("student_id", $group_students_ids)
        ->orderBy('created_at')
        ->get()
        ->groupBy('month_year');

        $students_progress->chart_lables = collect([]);
        $students_progress->chart_lables_values = collect([]);
        foreach ($students_progress as $date => $progress_record) {
            $students_progress->chart_lables->push( $date);
            $students_progress->chart_lables_values->push( $progress_record->sum('total'));
        }

        #Knob data

        //get all the group students vocab and grammar
        $group->students_course_vocab = StudentsVocab::whereIn("student_id", $group_students_ids)
                                                    ->where("courses_learned_from", "like", '%"' . $group->course_id . '"%')
                                                    ->get();
        $group->students_course_grammar = StudentsGrammarRule::whereIn("student_id", $group_students_ids)
                                                            ->where("courses_learned_from", "like", '%"' . $group->course_id . '"%')
                                                            ->get();
        
        //set the attributes in which the total strenghts will be stored
        $group->students_vocab_strength = 0;
        $group->students_grammar_strength = 0;
        $group->students_overall_vocab_and_grammar_strength = 0;

        //get the vocab and grammar rules and their average strength of each student
        foreach ($group->users as $student_course) {

            ################# <get-the-student-vocab-of-this-course> ####################

            //get the vocab of the student
            $student_course->course_vocab = $group->students_course_vocab->where("student_id", $student_course->user_id);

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
                $group->students_vocab_strength += round($student_course->course_vocab_strength * 100  / ($student_course->course_vocab->count() * $strong_word_stength), 2);
            }
            ################# </get-the-student-vocab-of-this-course> ####################

            ################# <get-the-student-grammar-rules-of-this-course> ####################
            //get all the grammar rules of the student
            $student_course->course_grammar_rules = $group->students_course_grammar->where("student_id", $student_course->user_id);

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
                $group->students_grammar_strength = round($student_course->course_grammar_rules_strength * 100  / ($student_course->course_grammar_rules->count() * $strong_rule_stength), 2);
            }
            ################# </get-the-student-grammar-rules-of-this-course> ####################

            //get overall learning strength by dividing the sum of vocab and grammar strengths by 2
            $group->students_overall_vocab_and_grammar_strength = round(($student_course->course_vocab_strength + $student_course->course_grammar_rules_strength) / 2, 2);
        }

        //make sure the group has users or division by zero error will pop up
        if($group->users->count() > 0){
            $group->students_vocab_strength = round($group->students_vocab_strength / $group->users->count(), 2);
            $group->students_grammar_strength = round($group->students_grammar_strength / $group->users->count(), 2);
        }else{
            $group->students_vocab_strength = 0;
            $group->students_grammar_strength = 0;
        }
        
        $group->students_overall_vocab_and_grammar_strength = round(($group->students_vocab_strength + $group->students_grammar_strength) / 2, 2);
        ###################</Get_data_For_Progress_Chart_And_Jquery_Knob> ###################

        ###################<Get_Data_for_weakest_vocab> ###################
        $students_vocab_grouped = $group->students_course_vocab->groupBy("word_id");
        $weakest_students_vocab = collect([]);
        //get the average strength of each word
        foreach ($students_vocab_grouped as $word_concurences) {
            $word_concurences->first()->average_strength = $word_concurences->sum("strength") / $word_concurences->count();
            $weakest_students_vocab->push($word_concurences->first());
        }
        $weakest_students_vocab_ids = $weakest_students_vocab->where("average_strength", "<", "3")->sortBy("average_strength")->values()->take(10)->pluck("word_id");
        $group->weakest_studets_vocab = Vocab::whereIn("id", $weakest_students_vocab_ids)->get();
        foreach ($group->weakest_studets_vocab as $word) {
            $word->students_have_it_weak = $group->students_course_vocab->where("word_id", $word->id)->where("strength", "<", 3)->count();
        }
        $group->weakest_studets_vocab = $group->weakest_studets_vocab->sortByDesc("students_have_it_weak");
        ###################</Get_Data_for_weakest_vocab> ###################
        
        ###################<Get_Data_for_weakest_grammar> ###################
        $students_grammar_grouped = $group->students_course_grammar->groupBy("rule_id");
        $weakest_students_grammar = collect([]);
        //get the average strength of each rule
        foreach ($students_grammar_grouped as $rule_concurences) {
            $rule_concurences->first()->average_strength = $rule_concurences->sum("strength") / $rule_concurences->count();
            $weakest_students_grammar->push($rule_concurences->first());
        }
        $weakest_students_grammar_ids = $weakest_students_grammar->where("average_strength", "<", "3")->sortBy("average_strength")->values()->take(10)->pluck("rule_id");
        $group->weakest_studets_grammar = GrammarRule::whereIn("id", $weakest_students_grammar_ids)->get();
        foreach ($group->weakest_studets_grammar as $rule) {
            $rule->students_have_it_weak = $group->students_course_grammar->where("rule_id", $rule->id)->where("strength", "<", 3)->count();
        }
        $group->weakest_studets_grammar = $group->weakest_studets_grammar->sortByDesc("students_have_it_weak");
        ###################</Get_Data_for_weakest_grammar> ###################
        

        return view("groups.stats", compact("group", "student", "students_progress"));
    }
}
