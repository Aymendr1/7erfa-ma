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
        Schema::create('avis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_client_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('user_artisan_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('service_id')->constrained('services')->onDelete('cascade'); // 🆕 ajouté
    $table->tinyInteger('note');
    $table->text('commentaire');
    $table->json('photos')->nullable();
    $table->date('date');
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
