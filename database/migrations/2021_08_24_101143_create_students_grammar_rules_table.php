<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsGrammarRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_grammar_rules', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->integer("rule_id");
            $table->integer("strength")->default(0);
            $table->tinyInteger("favorite")->default(0)->nullable();
            $table->string("courses_learned_from")->default("[]")->comment("This is to filter student's learned grammar rules by course");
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
        Schema::dropIfExists('students_grammar_rules');
    }
}
