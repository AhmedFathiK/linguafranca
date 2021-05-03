<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursesUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courses_users', function (Blueprint $table) {
            $table->id();
            $table->integer("course_id");
            $table->integer("user_id");
            $table->integer("voucher_id")->nullable();
            $table->integer("original_price");
            $table->integer("price_after_voucher")->nullable();
            $table->integer("paid");
            $table->integer("group_id")->nullable();
            $table->integer("level_id")->nullable();
            $table->integer("absence_times")->default("0");
            $table->integer("apology_times")->default("0");
            $table->string("state");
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
        Schema::dropIfExists('courses_users');
    }
}
