<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->integer("student_id");
            $table->string("title");
            $table->integer("course_id");
            $table->integer("branch_id");
            $table->integer("cost");
            $table->integer("paid");
            $table->string("voucher_code")->nullable();
            $table->integer("voucher")->default("0");
            $table->integer("remaining");
            $table->integer("creator_id");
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
        Schema::dropIfExists('receipts');
    }
}
