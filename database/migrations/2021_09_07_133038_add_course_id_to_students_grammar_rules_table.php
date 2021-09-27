<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCourseIdToStudentsGrammarRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_grammar_rules', function (Blueprint $table) {
            $table->string("courses_learned_from")->default("[]")->after("favorite")->comment("This is to filter student's learned grammar rules by course");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students_grammar_rules', function (Blueprint $table) {
            $table->dropColumn("courses_learned_from");
        });
    }
}
