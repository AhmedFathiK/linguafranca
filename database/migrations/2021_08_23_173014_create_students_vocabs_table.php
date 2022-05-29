<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsVocabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_vocabs', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->integer("word_id");
            $table->integer("strength")->default(0);
            $table->tinyInteger("favorite")->default(0)->nullable();
            $table->string("courses_learned_from")->default("[]")->comment("This is to filter student's learned vocabs by course");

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
        Schema::dropIfExists('students_vocabs');
    }
}
