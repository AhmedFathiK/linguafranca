<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = Role::count();
        if($roles == 0){
            $superAdmin                 = new Role;
            $superAdmin->name           = "SuperAdmin";
            $superAdmin->permissions    = '["use_cp","update_settings","view_courses","view_courses_levels","add_courses","edit_courses","delete_courses","extend_courses","enroll_courses_students","change_student_course_level","change_student_course_group","postpone_student_course","rejoin_student_course","view_student_reports","view_groups","add_groups","edit_groups","delete_groups","view_group_users","append_group_users","remove_group_users","edit_group_timeline","view_users","view_suspended_users","add_users","edit_users","suspend_users","pay_installments","view_instructors_sessions","edit_instructors_sessions","view_groups_attendance","take_groups_attendance","edit_old_attendance","add_roles","edit_roles","view_roles","delete_roles","assign_roles","view_all_invoices","view_daily_financial_report","view_expenses","add_expenses","edit_expenses","delete_expenses","add_expenses_categories","edit_expenses_categories","delete_expenses_categories","add_transactions_manually","view_all_receipts","view_receipts_user_created","view_books","add_books","edit_books","issue_books","delete_books","view_dictionaries","add_dictionaries","edit_dictionaries","extend_dictionaries","view_questions","add_questions","edit_questions","delete_questions","view_quizzes","add_quizzes","edit_quizzes","extend_quizzes","delete_quizzes"]';
            $superAdmin->authority      = "1";
            $superAdmin->save();

            $teacher                    = new Role;
            $teacher->name              = "Teacher";
            $teacher->permissions       = '["use_cp"]';
            $teacher->authority         = "2";
            $teacher->save();

            $sales_manager                    = new Role;
            $sales_manager->name              = "Sales Manager";
            $sales_manager->permissions       = '[]';
            $sales_manager->authority         = "3";
            $sales_manager->save();

            $sales_employee                    = new Role;
            $sales_employee->name              = "Sales Employee";
            $sales_employee->permissions       = '[]';
            $sales_employee->authority         = "4";
            $sales_employee->save();

            $student                    = new Role;
            $student->name              = "Student";
            $student->permissions       = '[]';
            $student->authority         = "10101996";
            $student->save();

            
        }
        
        

    }
}
