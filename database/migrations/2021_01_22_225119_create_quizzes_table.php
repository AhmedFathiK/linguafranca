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
            $table->string('description')->default('No description');
            $table->string('image',1000)->default('/public/dist/img/no-image-circle.png');
            $table->integer("price")->default("0");
            $table->integer("course_id");
            $table->string('unlocked_by', 1000)->default('[]');
            $table->tinyInteger('show_comments')->default('0');
            $table->tinyInteger('paginate_questions')->default('0');
            $table->tinyInteger('show_statistics')->default('0');
            $table->tinyInteger('show_answers')->default('0');
            $table->tinyInteger('should_answer_all_right')->default('0')->comment("This is an option to make the quiz get the question answered wrong to the student over and over until he/she answers all the question correctly.");
            $table->tinyInteger('allow_retake')->default('0');
            $table->tinyInteger("addon_marks")->default(0);
            $table->tinyInteger('shuffle_questions')->default('0');
            $table->tinyInteger('shuffle_answers')->default('0');
            $table->integer('limited_time')->default('0');
            $table->decimal('average_score', $precision = 5, $scale = 2)->default('0');
            $table->tinyInteger('native')->default('0');
            $table->tinyInteger("published")->default(0);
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
