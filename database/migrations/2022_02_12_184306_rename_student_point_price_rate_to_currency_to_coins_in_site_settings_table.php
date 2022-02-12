<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameStudentPointPriceRateToCurrencyToCoinsInSiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->renameColumn("student_point_price_rate", "currency_to_coins");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('currency_to_coins_in_site_settings', function (Blueprint $table) {
            $table->renameColumn("currency_to_coins", "student_point_price_rate");
        });
    }
}
