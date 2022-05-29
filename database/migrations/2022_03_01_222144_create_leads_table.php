<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('surname');
            $table->string("phone1");
            $table->string("phone2")->nullable();
            $table->string("address")->nullable();
            $table->string("university")->nullable();
            $table->string("faculty")->nullable();
            $table->string("national_id")->nullable();
            $table->unsignedInteger("course_id");
            $table->string("state");
            $table->dateTime("done_date")->nullable()->default(null);
            $table->integer("sales_employee_id")->nullable();
            $table->timestamps();

            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leads');
    }
}
