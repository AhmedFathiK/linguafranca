<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddonAndTotalMarksToStudentsQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_quizzes', function (Blueprint $table) {
            $table->integer("addon_marks")->default("0")->after("score");
            $table->integer("total_marks")->default("0")->after("addon_marks");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students_quizzes', function (Blueprint $table) {
            $table->dropColumn("addon_marks");
            $table->dropColumn("total_marks");
        });
    }
}
