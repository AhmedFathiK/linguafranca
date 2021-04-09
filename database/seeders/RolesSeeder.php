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
        $superAdmin                 = new Role;
        $superAdmin->name           = "SuperAdmin";
        $superAdmin->permissions    = '["use_cp","view_courses","add_courses","edit_courses","delete_courses","extend_courses","view_groups","add_groups","edit_groups","delete_groups","view_group_users","append_group_users","remove_group_users","edit_group_timeline","view_users","add_users","edit_users","suspend_users","view_instructors_sessions","edit_instructors_sessions","view_groups_students","edit_groups_students","add_roles","edit_roles","view_roles","delete_roles","assign_roles","view_dictionaries","add_dictionaries","edit_dictionaries","extend_dictionaries","view_questions","add_questions","edit_questions","delete_questions","view_quizzes","add_quizzes","edit_quizzes","extend_quizzes","delete_quizzes"]';
        $superAdmin->authority      = "1";
        $superAdmin->save();

        $teacher                    = new Role;
        $teacher->name              = "Teacher";
        $teacher->permissions       = '["use_cp"]';
        $teacher->authority         = "2";
        $teacher->save();

        $student                    = new Role;
        $student->name              = "Student";
        $student->permissions       = '[]';
        $student->authority         = "10101996";
        $student->save();

        $student                    = new Role;
        $student->name              = "Lead";
        $student->permissions       = '[]';
        $student->authority         = "10101996";
        $student->save();

    }
}
