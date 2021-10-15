<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLessonPlanToInstructorsLessonsAdditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('instructors_lessons_additions', function (Blueprint $table) {
            $table->longText("plan")->nullable()->after("text")->comment("This field will set the lesson plan for the instructor.");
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
            $table->dropColumn("plan");
        });
    }
}
