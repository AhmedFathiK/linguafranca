<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddonAndTotalMarksToStudentsQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_quizzes', function (Blueprint $table) {
            $table->integer("course_user_id")->after("student_id")->nullable();
            $table->integer("addon_marks")->nullable()->after("score");
            $table->double("total_marks", 5,2)->default("0")->after("addon_marks");
            $table->integer("creator_id")->after("taken_time");
            $table->integer("updated_by")->after("creator_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students_quizzes', function (Blueprint $table) {
            $table->dropColumn("course_user_id");
            $table->dropColumn("addon_marks");
            $table->dropColumn("total_marks");
            $table->dropColumn("creator_id");
            $table->dropColumn("updated_by");
        });
    }
}
