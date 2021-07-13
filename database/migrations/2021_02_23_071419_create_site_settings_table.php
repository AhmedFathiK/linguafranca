<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->tinyInteger('allow_register');
            $table->tinyInteger('students_role_id');
            $table->tinyInteger('instructors_role_id');
            $table->integer("leads_role_id");
            $table->integer("change_group_price")->default("0");
            $table->integer("change_level_price")->default("0");
            $table->integer("rejoin_course_price")->default("0");
            $table->double("day_postpone_price",10,2)->default("0");
            $table->string("action_after_postpone");
            $table->integer("post_postpone_action_deadline");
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
        Schema::dropIfExists('site_settings');
    }
}
