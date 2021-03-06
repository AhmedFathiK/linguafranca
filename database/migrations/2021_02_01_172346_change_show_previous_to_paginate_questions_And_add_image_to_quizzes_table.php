<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class changeShowPreviousToPaginateQuestionsAndAddImageToQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('image',1000)->default('/public/dist/img/no-image-circle.png')->after('description');
            $table->renameColumn('show_previous', 'paginate_questions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('image');
            $table->renameColumn('paginate_questions', 'show_previous');
        });
    }
}
