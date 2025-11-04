<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('blog_posts', function (Blueprint $table) {
        $table->string('image_path')->nullable();
        $table->string('category')->nullable();
    });
}

public function down()
{
    Schema::table('blog_posts', function (Blueprint $table) {
        $table->dropColumn(['image_path', 'category']);
    });
}

};
