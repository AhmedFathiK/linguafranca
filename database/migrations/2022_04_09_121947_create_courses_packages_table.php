<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursesPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courses_packages', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("course_id");
            $table->string("books")->default("[]");
            $table->string("exams")->default("[]");
            $table->integer("level_price");
            $table->integer("price")->default("0");
            $table->integer("starting_level_id");
            $table->integer("ending_level_id");
            $table->integer("preceeding_package_id")->nullable();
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
        Schema::dropIfExists('courses_packages');
    }
}
