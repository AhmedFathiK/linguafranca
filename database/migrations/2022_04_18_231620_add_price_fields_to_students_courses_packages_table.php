<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriceFieldsToStudentsCoursesPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students_courses_packages', function (Blueprint $table) {
            $table->integer("voucher_id")->nullable()->after("package_id");
            $table->integer("original_price")->after("voucher_id");
            $table->integer("price_after_voucher")->nullable()->after("original_price");
            $table->string("level_change_price_system")->after("price_after_voucher");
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
            $table->dropColumn("voucher_id");
            $table->dropColumn("original_price");
            $table->dropColumn("price_after_voucher");
            $table->dropColumn("level_change_price_system");
        });
    }
}
