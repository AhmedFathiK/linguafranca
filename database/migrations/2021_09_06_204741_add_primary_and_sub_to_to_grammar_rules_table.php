<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrimaryAndSubToToGrammarRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grammar_rules', function (Blueprint $table) {
            $table->tinyInteger("primary_rule")->after("dictionary_id")->nullable()->default("0")->comment("main grammar rule category that will be excluded from questions grammar rules.");
            $table->integer("sub_rule_to")->after("primary_rule")->nullable()->comment("This field is for the primary grammar rule of this sub rule. A sub rule is a rule that comes below a primary one. It can be included as a question grammar rule.");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('grammar_rules', function (Blueprint $table) {
            $table->dropColumn("primary_rule");
            $table->dropColumn("sub_rule_to");
        });
    }
}
