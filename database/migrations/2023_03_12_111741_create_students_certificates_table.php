<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students_certificates', function (Blueprint $table) {
            $table->id();
            $table->string("student_name");
            $table->string("student_phone_number");
            $table->string("serial_number")->unique();
            $table->integer("certificate_id");
            $table->text("description");
            $table->string("image")->nullable();
            $table->tinyInteger("printed")->default(0);
            $table->tinyInteger("issued")->default(0);
            $table->dateTime("issuance_date");
            $table->integer("created_by");
            $table->integer("updated_by");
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
        Schema::dropIfExists('students_certificates');
    }
}
