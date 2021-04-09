<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentReportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_report', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->integer("course_id")->nullable();
            $table->integer("group_id")->nullable();
            $table->integer("day")->nullable();
            $table->integer("group_day_id")->nullable();
            $table->integer("level_id")->nullable();
            $table->string("type");
            $table->string("notes");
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
        Schema::dropIfExists('student_report');
    }
}
