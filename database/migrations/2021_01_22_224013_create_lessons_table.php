<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('No title');
            $table->string('description')->default('No description');
            $table->longText('text');
            $table->string('state');
            $table->string('image',1000)->default('/public/dist/img/no-image-circle.png');
            $table->string('unlocked_by', 1000)->default('[]');
            $table->tinyInteger('pass_all_quizzes')->default('0');
            $table->integer("course_id");
            $table->integer('level_id');
            $table->integer('lesson_order');
            $table->string('quizzes', 1000)->default('[]');
            $table->text('vocab', 10000)->default('[]');
            $table->string("grammar_rules", 1000)->default("[]");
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
        Schema::dropIfExists('lessons');
    }
}
