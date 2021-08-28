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
            $table->integer("quiz_id");
            $table->double("score", 5,2);
            $table->tinyInteger("passed");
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
