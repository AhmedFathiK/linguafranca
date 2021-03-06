<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveDaysAndWeeklyHoursFromGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropColumn('day1');
            $table->dropColumn('day2');
            $table->dropColumn('weekly_hours');
            $table->dropColumn('shift');
            $table->dropColumn('time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->string('day1');
            $table->string('day2');
            $table->integer('weekly_hours');
            $table->integer('time');
            $table->string('shift');
        });
    }
}
