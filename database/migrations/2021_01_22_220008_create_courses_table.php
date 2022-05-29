<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description',1000)->nullable();
            $table->string('image',1000)->default('/public/dist/img/no-image-circle.png');
            $table->string('state',255)->default('In Progress');
            $table->integer('level_time')->default('0');
            $table->integer("level_price");
            $table->integer("max_absence_times")->default("0");
            $table->integer("max_absence_in_a_row")->default("0");
            $table->integer("max_apology_times")->default("0");
            $table->integer("max_apology_in_a_row")->default("0");
            $table->integer('creator_id');
            $table->integer('updated_by');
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
        Schema::dropIfExists('courses');
    }
}
