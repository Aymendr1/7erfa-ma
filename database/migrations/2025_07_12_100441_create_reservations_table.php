<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_client_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('user_artisan_id')->constrained('users')->onDelete('cascade');
    $table->date('date');
    $table->time('heure');
    $table->enum('statut', ['en_attente', 'confirmee', 'annulee']);
    $table->text('description');
    $table->json('photos')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
