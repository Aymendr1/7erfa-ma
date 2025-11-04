<?php

// php artisan make:migration alter_avis_make_service_id_nullable
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('avis', function (Blueprint $table) {
            // if a FK exists, drop and re-add with SET NULL
            if (Schema::hasColumn('avis','service_id')) {
                // @phpstan-ignore-next-line (FK name may differ; adjust if needed)
                $table->dropForeign(['service_id']);
                $table->unsignedBigInteger('service_id')->nullable()->change();
                $table->foreign('service_id')
                      ->references('id')->on('services')
                      ->nullOnDelete(); // ON DELETE SET NULL
            }
        });
    }

    public function down(): void {
        Schema::table('avis', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->unsignedBigInteger('service_id')->nullable(false)->change();
            $table->foreign('service_id')
                  ->references('id')->on('services')
                  ->cascadeOnDelete();
        });
    }
};

