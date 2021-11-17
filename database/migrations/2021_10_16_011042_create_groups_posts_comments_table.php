<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsPostsCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('groups_posts_comments', function (Blueprint $table) {
            $table->id();
            $table->integer("post_id");
            $table->text("comment");
            $table->integer("parent")->nullable();
            $table->string("mentions",1000)->nullable();
            $table->integer("likes")->default("0");
            $table->tinyInteger("is_new");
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
        Schema::dropIfExists('groups_posts_comments');
    }
}
