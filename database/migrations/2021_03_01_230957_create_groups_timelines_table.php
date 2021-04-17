<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsTimelinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('groups_timelines', function (Blueprint $table) {
            $table->id();
            $table->integer('group_id');
            $table->integer('instructor_id');
            $table->dateTime('day');
            $table->integer('group_day_id');
            $table->integer('level_id');
            $table->integer('session');
            $table->integer('hours');
            $table->integer('deducted_minutes');
            $table->integer('net_hours');
            $table->dateTime('time_from');
            $table->dateTime('time_to');
            $table->string('notes')->nullable();
            $table->integer('updated_by');
            $table->integer('created_by');
            $table->timestamps();
            $table->dropColumn('session');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('groups_timelines');
    }
}
