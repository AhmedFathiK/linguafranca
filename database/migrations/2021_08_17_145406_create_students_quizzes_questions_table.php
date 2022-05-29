<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsQuizzesQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_quizzes_questions', function (Blueprint $table) {
            $table->id();
            $table->integer("quiz_id");
            $table->integer("student_quiz_reservation_id")->comment("This col refers to students_quizzes table");
            $table->integer("student_id")->after("student_quiz_reservation_id");
            $table->integer("question_id");
            $table->tinyInteger("answered_right")->nullable();
            $table->string("student_answers", 1000)->nullable()->default("[]");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students_quizzes_questions');
    }
}
