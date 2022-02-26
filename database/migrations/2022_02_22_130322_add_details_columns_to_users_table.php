<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text("bio")->after("points")->nullable();
            $table->string("about_me", 500)->after("bio")->nullable();
            $table->string("facebook_link")->after("about_me")->nullable();
            $table->string("twitter_link")->after("facebook_link")->nullable();
            $table->string("linkedin_link")->after("twitter_link")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn("bio");
            $table->dropColumn("about_me");
            $table->dropColumn("facebook_link");
            $table->dropColumn("twitter_link");
            $table->dropColumn("linkedin_link");
        });
    }
}
