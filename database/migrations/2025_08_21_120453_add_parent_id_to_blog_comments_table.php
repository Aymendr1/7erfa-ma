<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('blog_comments', function (Blueprint $table) {
            // self-reference for replies
            $table->foreignId('parent_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('blog_comments')
                  ->cascadeOnDelete();   // delete replies when the parent is deleted

            $table->index('parent_id');
        });
    }

    public function down(): void
    {
        Schema::table('blog_comments', function (Blueprint $table) {
            // for Laravel 9+ :
            $table->dropConstrainedForeignId('parent_id');
            // if on older Laravel, use:
            // $table->dropForeign(['parent_id']);
            // $table->dropColumn('parent_id');
            });
}
};