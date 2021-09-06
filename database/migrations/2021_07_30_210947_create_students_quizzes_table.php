<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_quizzes', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->integer("quiz_id")->comment("-1 means it's a review quiz and isn't a real quiz");
            $table->double("score", 5,2);
            $table->tinyInteger("passed")->comment("-1: means the student hasn't finished the quiz yet; 0: the student didn't pass the quiz; 1: the student passed the quiz");
            $table->tinyInteger("paid");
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
        Schema::dropIfExists('students_quizzes');
    }
}
