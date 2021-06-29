<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAndDeleteFieldsFromStudentReportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_report', function (Blueprint $table) {
            $table->integer("creator_id")->after("notes");
            $table->integer("updated_by")->after("creator_id");
            $table->dropColumn("day");
            $table->dropColumn("group_day_id");
            $table->dropColumn("type");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_report', function (Blueprint $table) {
            $table->dropColumn("creator_id");
            $table->dropColumn("updated_by");
            $table->integer("day")->nullable()->after("group_id");
            $table->integer("group_day_id")->nullable()->after("day");
            $table->string("type")->after("level_id");

        });
    }
}
