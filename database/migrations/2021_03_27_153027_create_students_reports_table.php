<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_reports', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->integer("course_id");
            $table->integer("group_id")->nullable();
            $table->integer("level_id");
            $table->string("notes");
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
        Schema::dropIfExists('students_reports');
    }
}
