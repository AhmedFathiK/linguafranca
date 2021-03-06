<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('instructor_id');
            $table->string('day1');
            $table->string('day2');
            $table->integer('time');
            $table->string('shift');
            $table->integer('course_id');
            $table->integer('capacity')->default('0');
            $table->integer('weekly_hours');
            $table->integer('current_level_id');
            $table->integer('session');
            $table->integer('attendance')->default('0');
            $table->integer('last_attendance')->default('0');
            $table->string('state')->default('waiting');
            $table->integer('creator_id');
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
        Schema::dropIfExists('groups');
    }
}
