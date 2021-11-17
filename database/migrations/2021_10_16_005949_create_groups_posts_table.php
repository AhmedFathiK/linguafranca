<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('groups_posts', function (Blueprint $table) {
            $table->id();
            $table->integer("group_id");
            $table->longText("post_text");
            $table->string("image")->nullable();
            $table->integer("likes")->default(0);
            $table->tinyInteger("sticky")->default(0);
            $table->tinyInteger("allow_comments")->default(1);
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
        Schema::dropIfExists('groups_posts');
    }
}
