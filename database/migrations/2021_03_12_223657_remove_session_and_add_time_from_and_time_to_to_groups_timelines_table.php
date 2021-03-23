<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveSessionAndAddTimeFromAndTimeToToGroupsTimelinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('groups_timelines', function (Blueprint $table) {
            $table->dateTime('time_from')->after('net_hours');
            $table->dateTime('time_to')->after('time_from');
            $table->integer('instructor_id')->after('group_id');
            $table->dropColumn('session');
            $table->string('notes')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('groups_timelines', function (Blueprint $table) {
            $table->dropColumn('time_from');
            $table->dropColumn('time_to');
            $table->dropColumn('instructor_id');
            $table->integer('session')->after('level_id');
            $table->string('notes')->change();
        });
    }
}
