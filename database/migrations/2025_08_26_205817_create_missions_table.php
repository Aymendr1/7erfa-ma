<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();

            // Rattachements principaux
            $table->foreignId('client_id')       ->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('artisan_id')      ->constrained('users')->cascadeOnUpdate()->restrictOnDelete();

            // Optionnels si tu as ces tables (sinon laisse NULL sans contrainte)
            $table->foreignId('service_id')      ->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('demande_id')      ->nullable()->constrained('demandes')->nullOnDelete();

            // Infos métier
            $table->string('title', 180);
            $table->text('description')->nullable();

            // Statut & priorité (strings pour rester souple)
            // statuts suggérés: pending, accepted, in_progress, paused, completed, cancelled
            $table->string('status', 20)->default('pending')->index();
            $table->string('priority', 10)->default('normal'); // low|normal|high|urgent

            // Planning
            $table->dateTime('scheduled_at')->nullable(); // RDV prévu
            $table->dateTime('starts_at')->nullable();    // démarrage réel
            $table->dateTime('due_at')->nullable();       // échéance
            $table->dateTime('completed_at')->nullable(); // fin réelle

            // Localisation simple (tu peux enrichir plus tard)
            $table->string('city', 80)->nullable();
            $table->string('address')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();

            // Chiffrage
            $table->unsignedInteger('price_quote')->nullable(); // devis (MAD)
            $table->unsignedInteger('price_final')->nullable(); // facturé (MAD)
            $table->char('currency', 3)->default('MAD');

            // Divers
            $table->json('meta')->nullable(); // espace d’extension
            $table->softDeletes();
            $table->timestamps();

            // Index utiles
            $table->index(['artisan_id', 'status']);
            $table->index(['client_id', 'status']);
            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
}
};