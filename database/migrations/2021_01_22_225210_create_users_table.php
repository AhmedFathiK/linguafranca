<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('surname');
            $table->string('password');
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->text("email")->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->integer('role_id');
            $table->string("phone1");
            $table->string("phone2")->nullable();
            $table->string("address")->nullable();
            $table->string("university")->nullable();
            $table->string("faculty")->nullable();
            $table->string("national_id")->nullable();
            $table->string('avatar')->default("/public/assets/img/faces/" . rand(1, 434) . ".png");
            $table->string('locale')->default('en');
            $table->string("switchable_branches");
            $table->string("used_branch");
            $table->integer("points")->default("0")->comment("These points can be exchanged with other things as if they were money");
            $table->text("bio")->nullable();
            $table->string("about_me", 500)->nullable();
            $table->string("facebook_link")->nullable();
            $table->string("twitter_link")->nullable();
            $table->string("linkedin_link")->nullable();
            $table->tinyInteger('suspended')->default('0');
            $table->tinyInteger('availability')->default('0');
            $table->rememberToken();
            $table->integer("creator_id");
            $table->integer("updated_by");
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
        Schema::dropIfExists('users');
    }
}
