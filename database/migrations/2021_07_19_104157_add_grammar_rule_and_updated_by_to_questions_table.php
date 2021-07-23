<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGrammarRuleAndUpdatedByToQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->integer("grammar_rule")->after("vocab")->nullable();
            $table->string("audio",500)->after("grammar_rule")->nullable();
            $table->integer("updated_by")->after("creator_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn("grammar_rule");
            $table->dropColumn("audio");
            $table->dropColumn("updated_by");
        });
    }
}
