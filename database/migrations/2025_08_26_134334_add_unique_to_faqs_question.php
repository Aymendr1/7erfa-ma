<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_unique_to_faqs_question.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('faqs', function (Blueprint $table) {
            $table->unique('question');
        });
    }
    public function down(): void {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropUnique(['question']);
    });
}
};