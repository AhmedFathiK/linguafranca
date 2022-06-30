<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCreatorIdAndUpdatedByInStudentsPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_courses_packages', function (Blueprint $table) {
            $table->integer("creator_id");
            $table->integer("updated_by");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students_courses_packages', function (Blueprint $table) {
            $table->dropColumn("creator_id");
            $table->dropColumn("updated_by");
        });
    }
}
