<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('unlocked_by')->default('0');
            $table->tinyInteger('show_comments')->default('0');
            $table->tinyInteger('show_previous')->default('0');
            $table->tinyInteger('show_statistics')->default('0');
            $table->tinyInteger('show_answers')->default('0');
            $table->tinyInteger('should_answer_all_right')->default('0');
            $table->tinyInteger('allow_retake')->default('0');
            $table->tinyInteger('shuffle_questions')->default('0');
            $table->tinyInteger('shuffle_answers')->default('0');
            $table->integer('limited_questions_num')->default('0');
            $table->integer('limited_time')->default('0');
            $table->decimal('average_score', $precision = 5, $scale = 2)->default('0');
            $table->integer('creator_id');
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
        Schema::dropIfExists('quizzes');
    }
}
