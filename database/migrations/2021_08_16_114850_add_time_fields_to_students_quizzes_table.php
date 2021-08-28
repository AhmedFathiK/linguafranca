<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimeFieldsToStudentsQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_quizzes', function (Blueprint $table) {
            $table->dateTime("started_at")->after("paid")->nullable();
            $table->dateTime("finished_at")->after("started_at")->nullable();
            $table->string("taken_time")->after("max_finishing_time")->nullable();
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
            $table->dropColumn("started_at");
            $table->dropColumn("finished_at");
            $table->dropColumn("taken_time");
        });
    }
}
