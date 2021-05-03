<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserVocabExtentionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_vocab_extentions', function (Blueprint $table) {
            $table->id();
            $table->string('word');
            $table->string('wordtype');
            $table->string('definition', 10000)->default('No definition available');
            $table->string('translation');
            $table->integer('dictionary_id');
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
        Schema::dropIfExists('user_vocab_extentions');
    }
}
