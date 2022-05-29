<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInsrtuctorsLessonsAdditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('instructors_lessons_additions', function (Blueprint $table) {
            $table->id();
            $table->integer("instructor_id");
            $table->integer("lesson_id");
            $table->integer("course_id");
            $table->string("vocab")->default("[]")->comment("This field will extend the lessons table vocab field but only for the respective instructor's groups.");
            $table->string("quizzes")->default("[]")->comment("This field will extend the lessons table quizzes field but only for the respective instructor's groups.");
            $table->longText("text")->nullable()->comment("This field will extend the lessons table text field but only for the respective instructor.");
            $table->longText("plan")->nullable()->comment("This field will set the lesson plan for the instructor.");
            $table->longText("notes")->nullable()->comment("This field contains the extra files, links or notes of the instructor.");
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
        Schema::dropIfExists('instructors_lessons_additions');
    }
}
