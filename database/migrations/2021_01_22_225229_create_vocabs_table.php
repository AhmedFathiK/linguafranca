<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVocabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vocabs', function (Blueprint $table) {
            $table->id();
            $table->string('word');
            $table->string('wordtype')->nullable();
            $table->text('definition', 10000)->default('No definition available')->nullable();
            $table->string('translation')->nullable();
            $table->string("example")->nullable();
            $table->string("example_translation")->nullable();
            $table->text("image",1000)->nullable();
            $table->text("audio",1000)->nullable();
            $table->text("example_audio",1000)->nullable();
            $table->integer('dictionary_id');
            $table->integer('native');
            $table->integer('creator_id');
            $table->integer("updated_by");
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
        Schema::dropIfExists('vocabs');
    }
}
