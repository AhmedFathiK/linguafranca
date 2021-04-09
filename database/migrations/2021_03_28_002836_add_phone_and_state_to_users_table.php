<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhoneAndStateToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string("phone1")->after("role_id");
            $table->string("phone2")->after("phone1");
            $table->string("address")->after("phone2");
            $table->string("university")->after("address");
            $table->string("faculty")->after("university");
            $table->string("national_id")->after("faculty");
            $table->string("creator_id")->after("availability");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn("phone1");
            $table->dropColumn("phone2");
            $table->dropColumn("address");
            $table->dropColumn("university");
            $table->dropColumn("faculty");
            $table->dropColumn("national_id");
            $table->dropColumn("creator_id");
        });
    }
}
