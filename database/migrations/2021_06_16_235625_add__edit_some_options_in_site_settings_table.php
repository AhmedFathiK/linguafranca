<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEditSomeOptionsInSiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->integer("rejoin_course_price")->after("day_postpone_price");
            $table->string("action_after_postpone")->after("rejoin_course_price");
            $table->integer("post_postpone_action_deadline")->after("action_after_postpone");
            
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
            $table->dropColumn('action_after_postpone');
            $table->dropColumn('post_postpone_action_deadline');
        });
    }
}
