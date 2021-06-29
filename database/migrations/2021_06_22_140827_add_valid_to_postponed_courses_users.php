<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValidToPostponedCoursesUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postponed_courses_users', function (Blueprint $table) {
            $table->tinyInteger("valid")->after("postponed_until");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('postponed_courses_users', function (Blueprint $table) {
            $table->dropColumn("valid");
        });
    }
}
