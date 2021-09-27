<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveVideoLinkFromInstructorsLessonsAdditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('instructors_lessons_additions', function (Blueprint $table) {
            $table->dropColumn("video_link");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('instructors_lessons_additions', function (Blueprint $table) {
            $table->string("video_link", 1000)->nullable()->after("course_id")->comment("the video of the lesson");
        });
    }
}
