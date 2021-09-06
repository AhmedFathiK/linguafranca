<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStudentsRevisionColumnsToSiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->integer("student_rev_max_items")->default("5")->after("post_postpone_action_deadline");
            $table->integer("student_rev_max_questions")->default("3")->after("student_rev_max_items");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn("student_rev_max_items");
            $table->dropColumn("student_rev_max_questions");
        });
    }
}
