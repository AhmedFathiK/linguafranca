<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriceToCoursesPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('courses_packages', function (Blueprint $table) {
            $table->integer("price")->default("0")->after("level_price");
            $table->integer("level_change_price_system")->after("price");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('courses_packages', function (Blueprint $table) {
            $table->dropColumn("price");
            $table->dropColumn("level_change_price_system");
        });
    }
}
