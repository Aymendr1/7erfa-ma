<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes', function (Blueprint $table) {
            // artisan assigné à la demande (utilisateur avec role=artisan)
            $table->unsignedBigInteger('artisan_id')->nullable()->after('user_id');

            // statut de suivi (simple string pour rester souple)
            $table->string('status', 30)->default('nouvelle')->after('description');

            // FK vers users(id). Si l’artisan est supprimé, on met null.
            $table->foreign('artisan_id')
                  ->references('id')->on('users')
                  ->onDelete('set null');

            // Index utiles
            $table->index(['artisan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->dropIndex(['artisan_id', 'status']);
            $table->dropForeign(['artisan_id']);
            $table->dropColumn(['artisan_id', 'status']);
        });
    }
};
