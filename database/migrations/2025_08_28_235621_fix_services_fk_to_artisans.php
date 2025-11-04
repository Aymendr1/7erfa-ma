<?php

// database/migrations/2025_08_29_000001_fix_services_fk_to_artisans.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Drop FK to users (name might differ; using column array is safe)
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['artisan_id']);
        });

        // If artisan_id currently stores users.id, map it to artisans.id
        DB::statement("
            UPDATE services s
            JOIN artisans a ON a.user_id = s.artisan_id
            SET s.artisan_id = a.id
        ");

        // Recreate FK to artisans(id)
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedBigInteger('artisan_id')->change();
            $table->foreign('artisan_id')
                ->references('id')->on('artisans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['artisan_id']);
            $table->foreign('artisan_id')
                ->references('id')->on('users')->cascadeOnDelete();
        });
    }
};

