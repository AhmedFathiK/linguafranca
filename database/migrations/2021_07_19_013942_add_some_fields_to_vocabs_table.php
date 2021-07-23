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
            $table->string("image",1000)->after("example")->nullable();
            $table->string('wordtype')->nullable()->change();
            $table->string('definition', 10000)->default('No definition available')->nullable()->change();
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
            $table->dropColumn("image");
            $table->dropColumn("example");
            $table->string('wordtype')->nullable(false)->change();
            $table->string('definition', 10000)->default('No definition available')->nullable(false)->change();
            $table->string('translation')->nullable(false)->change();
        });
    }
}
