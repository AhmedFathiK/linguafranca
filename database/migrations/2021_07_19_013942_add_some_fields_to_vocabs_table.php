<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSomeFieldsToVocabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vocabs', function (Blueprint $table) {
            $table->integer("updated_by")->after("creator_id");
            $table->string("example")->after("translation")->nullable();
            $table->string("example_translation")->after("example")->nullable();
            $table->text("image",1000)->after("example_translation")->nullable();
            $table->text("audio",1000)->after("image")->nullable();
            $table->text("example_audio",1000)->after("audio")->nullable();
            //changes
            $table->string('wordtype')->nullable()->change();
            $table->text('definition', 10000)->default('No definition available')->nullable()->change();
            $table->string('translation')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vocabs', function (Blueprint $table) {
            $table->dropColumn("updated_by");
            $table->dropColumn("example");
            $table->dropColumn("example_translation");
            $table->dropColumn("image");
            $table->dropColumn("audio");
            $table->dropColumn("example_audio");
            $table->string('wordtype')->nullable(false)->change();
            $table->string('definition', 10000)->default('No definition available')->nullable(false)->change();
            $table->string('translation')->nullable(false)->change();
        });
    }
}
