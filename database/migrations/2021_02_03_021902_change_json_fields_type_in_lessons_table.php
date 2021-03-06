<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeJsonFieldsTypeInLessonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('unlocked_by', 1000)->change();
            $table->string('quizzes', 1000)->change();
            $table->string('vocab', 10000)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('unlocked_by', 255)->change();
            $table->string('quizzes', 255)->change();
            $table->mediumText('quizzes')->change();
        });
    }
}
