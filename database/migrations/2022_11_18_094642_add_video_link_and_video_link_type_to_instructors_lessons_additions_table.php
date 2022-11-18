<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVideoLinkAndVideoLinkTypeToInstructorsLessonsAdditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('instructors_lessons_additions', function (Blueprint $table) {
            $table->text("video_link")->after("course_id")->nullable();
            $table->string("video_link_type")->after("video_link")->default("embeded");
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
            $table->dropColumn("video_link");
            $table->dropColumn("video_link_type");
        });
    }
}
