<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMaxAbesenceTimesToCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->integer("max_absence_times")->default("0")->after("level_time");
            $table->integer("max_absence_in_a_row")->default("0")->after("max_absence_times");
            $table->integer("max_apology_times")->default("0")->after("max_absence_in_a_row");
            $table->integer("max_apology_in_a_row")->default("0")->after("max_apology_times");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn("max_absence_times");
            $table->dropColumn("max_absence_in_a_row");
            $table->dropColumn("max_apology_times");
            $table->dropColumn("max_apology_in_a_row");
        });
    }
}
