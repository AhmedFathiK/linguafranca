<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentsReport;
use App\Models\User;
use App\Models\UsersBook;
use Illuminate\Http\Request;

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
        if(!hasAbility(['view_student_reports'])){
            abort(403);
        }
        $site_settings = SiteSetting::first();
        if($user){
            if($user->role_id != $site_settings->students_role_id){
                abort(404);
            }
        }
        
        $hasAbility = hasAbility(["edit_student_course_manually", "issue_books", "edit_student_report", "Delete_student_report"], "get_all");
        
        return view("cp.users.viewStudentsReports",compact('hasAbility', 'user', 'site_settings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Report($report, $user)
    {
        //check permissions
        if(!hasAbility(['view_student_reports'])){
            abort(403);
        }
        try{
            ############################ <validation of the form fields> #########################
            $site_settings = SiteSetting::first();
            $student = User::find($user);
            if(!$student){
                abort(404);
            }
            //check if the user is a student
            if($student->role_id != $site_settings->students_role_id){
                abort(404);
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
                                            ->where("student_id", "=", $user)
                                            ->get();
                break;
                case 'payments':
                    $reports_data = Receipt::with("course:id,name")
                                        ->with("student:id,first_name,surname")
                                        ->with("creator:id,first_name,surname")
                                        ->with("updated_user:id,first_name,surname")
                                        ->where("student_id", "=", $user)
                                        ->get();
                break;
                case 'attendance':
                    $reports_data = Attendance::with("course:id,name")
                                                ->with("group:id,name")
                                                ->with("level:id,name")
                                                ->with("creator:id,first_name,surname")
                                                ->with("updated_user:id,first_name,surname")
                                                ->where("student_id", "=", $user)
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
                                                ->where("student_id", "=", $user)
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
                                            ->where("user_id", "=", $user)
                                            ->get();
                break;
                default:
                    $reports_data = [];
                break;
            }
            //getting full names of notes and payments data
            if(in_array($report, ["notes", "payments"])){
                foreach ($reports_data as $report_data) {
                    $report_data->student->fullname = makeFullName($report_data->student);
                    $report_data->creator->fullname = makeFullName($report_data->creator);
                    $report_data->updated_user->fullname = makeFullName($report_data->updated_user);
                }
            }
            

            return $reports_data;
        }catch(\Exception $ex){
            return ['error' => $ex->getMessage()];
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
