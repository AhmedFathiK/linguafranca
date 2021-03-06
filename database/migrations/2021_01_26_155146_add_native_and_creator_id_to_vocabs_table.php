<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNativeAndCreatorIdToVocabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vocabs', function (Blueprint $table) {
            $table->integer('native')->after('dictionary_id');
            $table->integer('creator_id')->after('native');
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
            $table->dropColumn('native');
            $table->dropColumn('creator_id');
        });
    }
}
