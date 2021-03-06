<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteLimitedQuestionsNumAndAddDescriptionAndNativeToQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('limited_questions_num');
            $table->string('description')->after('name')->default('No description');
            $table->integer('native')->after('average_score')->default('0');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->integer('limited_questions_num')->after('limited_time')->default('0');
            $table->dropColumn('description');
            $table->dropColumn('native');
        });
    }
}
