<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGrammarRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grammar_rules', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->integer("dictionary_id");
            $table->tinyInteger("primary_rule")->nullable()->default("0")->comment("main grammar rule category that will be excluded from questions grammar rules.");
            $table->integer("sub_rule_to")->nullable()->comment("This field is for the primary grammar rule of this sub rule. A sub rule is a rule that comes below a primary one. It can be included as a question grammar rule.");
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
        Schema::dropIfExists('grammar_rules');
    }
}
