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
            $table->string("grammar_rules", 1000)->after("vocab")->nullable();
            $table->string("audio",500)->after("grammar_rules")->nullable();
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
            $table->dropColumn("grammar_rules");
            $table->dropColumn("audio");
            $table->dropColumn("updated_by");
        });
    }
}
