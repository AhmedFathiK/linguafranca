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
            $table->string('email');
            $table->integer('role_id');
            $table->string("phone1");
            $table->string("phone2")->nullable();
            $table->string("address")->nullable();
            $table->string("university")->nullable();
            $table->string("faculty")->nullable();
            $table->string("national_id")->nullable();
            $table->string('avatar')->default("/public/assets/img/faces/" . rand(1, 434) . ".png");
            $table->string('language')->default('en');
            $table->tinyInteger('suspended')->default('0');
            $table->tinyInteger('availability')->default('0');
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
