<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsProgressOverTimeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_progress_over_time', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->integer("course_id");
            $table->integer("course_user_id");
            $table->integer("vocab_points")->default("0")->comment("These points are the result of all learned vocab * their strength");
            $table->integer("grammar_points")->default("0")->comment("These points are the result of all learned grammar * their strength");
            $table->integer("course_points")->default("0")->comment();
            $table->integer("total")->default("0")->comment("The total points that reflect student progress at this date.");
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
        Schema::dropIfExists('students_progress_over_time');
    }
}
