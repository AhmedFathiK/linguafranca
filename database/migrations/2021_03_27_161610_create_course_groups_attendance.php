<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseGroupsAttendance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_groups_attendance', function (Blueprint $table) {
            $table->id();
            $table->integer("course_id");
            $table->integer("group_id");
            $table->integer("level_id");
            $table->integer("student_id");
            $table->integer("session_id");
            $table->dateTime("day");
            $table->string("state")->nullable();
            $table->string("note")->nullable();
            $table->integer("creator_id");
            $table->integer("updated_by");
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
        Schema::dropIfExists('course_groups_attendance');
    }
}
