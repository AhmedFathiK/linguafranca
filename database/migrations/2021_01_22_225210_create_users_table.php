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
            $table->string("phone2");
            $table->string("address");
            $table->string("university");
            $table->string("faculty");
            $table->string("national_id");
            $table->string('avatar')->default('/public/dist/img/no-image-circle.png');
            $table->string('language')->default('en');
            $table->tinyInteger('suspended')->default('0');
            $table->tinyInteger('availability')->default('0');
            $table->string("creator_id");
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
