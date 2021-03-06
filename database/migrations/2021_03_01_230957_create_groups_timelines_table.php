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
            $table->dateTime('day');
            $table->integer('level_id');
            $table->integer('session');
            $table->integer('hours');
            $table->integer('deducted_minutes');
            $table->integer('net_hours');
            $table->string('notes');
            $table->integer('updated_by');
            $table->integer('created_by');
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
        Schema::dropIfExists('groups_timelines');
    }
}
