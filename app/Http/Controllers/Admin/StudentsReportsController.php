<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\Notification;
use App\Models\PostponedCoursesUser;
use App\Models\Quiz;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentsQuiz;
use App\Models\StudentsReport;
use App\Models\User;
use App\Models\UsersBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class StudentsReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(User $user = null)
    {
        //check permissions
        if (!hasAbility(['view_student_reports'])) {
            abort(403);
        }
        $site_settings = SiteSetting::first();
        if ($user) {
            if ($user->role_id != $site_settings->students_role_id) {
                abort(404);
            }
        }
        $branches = Branch::whereIn("id", auth()->user()->switchable_branches)->get();
        $hasAbility = hasAbility(
            [
                "edit_student_course_manually",
                "issue_books",
                "edit_student_report",
                "Delete_student_report",
                'edit_students_marks'
            ],
            "get_all"
        );

        return view("cp.users.viewStudentsReports", compact('hasAbility', 'user', 'site_settings', 'branches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Report($report, $user)
    {
        //check permissions
        if (!hasAbility(['view_student_reports'])) {
            abort(403);
        }

        try {
            ############################ <validation of the form fields> #########################
            $site_settings = SiteSetting::first();
            $student = User::where("id", $user)->where('role_id', $site_settings->students_role_id)->first();
            if (!$student) {
                //abort(404);
                return ["error" => "error"];
            }
            ######################## </validation of the form fields> ##############################
            switch ($report) {
                case 'notes':
                    $reports_data = StudentsReport::with("course:id,name")
                        ->with("group:id,name")
                        ->with("level:id,name")
                        ->with("student:id,first_name,surname")
                        ->with("creator:id,first_name,surname")
                        ->with("updated_user:id,first_name,surname")
                        ->where("student_id", $student->id)
                        ->get();
                    break;
                case 'payments':
                    $reports_data = Receipt::with("course:id,name")
                        ->with("student:id,first_name,surname")
                        ->with("creator:id,first_name,surname")
                        ->with("updated_user:id,first_name,surname")
                        ->where("student_id", $student->id)
                        ->get();
                    break;
                case 'attendance':
                    $reports_data = Attendance::with("course:id,name")
                        ->with("group:id,name")
                        ->with("level:id,name")
                        ->with("creator:id,first_name,surname")
                        ->with("updated_user:id,first_name,surname")
                        ->where("student_id", $student->id)
                        ->get();
                    $reports_data->append("course_user");
                    //getting full names
                    foreach ($reports_data as $report_data) {
                        $report_data->creator->fullname = makeFullName($report_data->creator);
                        $report_data->updated_user->fullname = makeFullName($report_data->updated_user);
                    }
                    break;
                case 'books':
                    $reports_data = UsersBook::with("creator:id,first_name,surname")
                        ->with("updated_user:id,first_name,surname")
                        ->with("book")
                        ->where("student_id", $student->id)
                        ->get();
                    //getting full names
                    foreach ($reports_data as $report_data) {
                        $report_data->creator->fullname = makeFullName($report_data->creator);
                        $report_data->updated_user->fullname = makeFullName($report_data->updated_user);
                    }
                    break;
                case 'courses':
                    $reports_data = CoursesUser::with("group:id,name")
                        ->with("course:id,name")
                        ->with("course_package:id,name")
                        ->with("level:id,name")
                        ->with("max_level:id,name")
                        ->with("group:id,name")
                        ->with("branch:id,name")
                        ->where("user_id", $student->id)
                        ->get();
                    foreach ($reports_data as $student_course) {
                        if ($student_course->state == "postponed") {
                            $postponement_data = PostponedCoursesUser::where("course_user", $student_course->id)
                                ->where("valid", 1)
                                ->orderBy("id", "DESC")
                                ->first();
                            if ($postponement_data) {
                                $student_course->postponed_until = $postponement_data->postponed_until;
                            }
                        }
                    }
                    break;
                case 'paid_exams':
                    $paid_quizzes = Quiz::where("price", ">", 0)->where("native", 1)->get();
                    $reports_data = StudentsQuiz::where("student_id", $student->id)
                        ->whereIn("quiz_id", $paid_quizzes->pluck("id"))
                        ->with("quiz:id,name")
                        ->with("course_user:id,course_id")
                        ->with("course:courses.id,courses.name")
                        ->get();
                    foreach ($reports_data as $student_quiz) {
                        $student_quiz->quiz_percentage = 100 - $student_quiz->max_addon_marks;
                        $student_quiz->edit_student_addon_marks_link = route("update.student.quiz.addon.marks", ["student_quiz" => $student_quiz->id]);
                        $student_quiz->edit_student_exam_state_link = route("update.student.quiz.state", ["student_quiz" => $student_quiz->id, "state" => "finish"]);
                        $student_quiz->edit_student_reset_exam_link = route("update.student.quiz.state", ["student_quiz" => $student_quiz->id, "state" => "reset"]);
                    }
                    break;
                case 'free_exams':
                    $paid_quizzes = Quiz::where("price", 0)->where("native", 1)->get();
                    $reports_data = StudentsQuiz::where("student_id", $student->id)
                        ->whereIn("quiz_id", $paid_quizzes->pluck("id"))
                        ->with("quiz:id,name")
                        ->with("course_user:id,course_id")
                        ->with("course:courses.id,courses.name")
                        ->get();
                    foreach ($reports_data as $student_quiz) {
                        $student_quiz->quiz_percentage = 100 - $student_quiz->max_addon_marks;
                        $student_quiz->edit_student_addon_marks_link = route("update.student.quiz.addon.marks", ["student_quiz" => $student_quiz->id]);
                        $student_quiz->edit_student_exam_state_link = route("update.student.quiz.state", ["student_quiz" => $student_quiz->id, "state" => "finish"]);
                        $student_quiz->edit_student_reset_exam_link = route("update.student.quiz.state", ["student_quiz" => $student_quiz->id, "state" => "reset"]);
                    }
                    break;
                default:
                    $reports_data = [];
                    break;
            }
            //getting full names of notes and payments data
            if (in_array($report, ["notes", "payments"])) {
                foreach ($reports_data as $report_data) {
                    $report_data->student->fullname = makeFullName($report_data->student);
                    $report_data->creator->fullname = makeFullName($report_data->creator);
                    $report_data->updated_user->fullname = makeFullName($report_data->updated_user);
                }
            }


            return $reports_data;
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\StudentsReport  $studentsReport
     * @return \Illuminate\Http\Response
     */
    public function show(StudentsReport $studentsReport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\StudentsReport  $studentsReport
     * @return \Illuminate\Http\Response
     */
    public function edit(StudentsReport $studentsReport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StudentsReport  $studentsReport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StudentsReport $studentsReport)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\StudentsReport  $studentsReport
     * @return \Illuminate\Http\Response
     */
    public function destroy(StudentsReport $studentsReport)
    {
        //
    }
}
