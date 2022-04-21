<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemovePriceFieldsFromCoursesUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('courses_users', function (Blueprint $table) {
            $table->dropColumn("voucher_id");
            $table->dropColumn("original_price");
            $table->dropColumn("price_after_voucher");
            $table->dropColumn("paid");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('courses_users', function (Blueprint $table) {
            $table->integer("voucher_id")->nullable()->after("user_id");
            $table->integer("original_price")->after("voucher_id");
            $table->integer("price_after_voucher")->nullable()->after("original_price");
            $table->integer("paid")->after("price_after_voucher");
        });
    }
}
