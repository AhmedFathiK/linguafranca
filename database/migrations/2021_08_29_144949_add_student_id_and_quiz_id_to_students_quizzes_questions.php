<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStudentIdAndQuizIdToStudentsQuizzesQuestions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_quizzes_questions', function (Blueprint $table) {
            $table->integer("student_id")->after("student_quiz_reservation_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students_quizzes_questions', function (Blueprint $table) {
            $table->dropColumn("student_id");
        });
    }
}
