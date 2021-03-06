<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->longText('question');
            $table->string('tags', 1000)->default('[]');
            $table->string('title')->default('Question');
            $table->string('type');
            $table->string('comment_right')->nullable();
            $table->string('comment_wrong')->nullable();
            $table->integer('answered_right_times')->default('0');
            $table->integer('total_answered_times')->default('0');
            $table->string('difficulty')->default('Easy');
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
        Schema::dropIfExists('questions');
    }
}
