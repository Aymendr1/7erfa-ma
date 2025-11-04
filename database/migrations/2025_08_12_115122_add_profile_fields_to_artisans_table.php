<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('artisans', function (Blueprint $table) {
            $table->json('services_proposes')->nullable(); // array of strings
            $table->json('perimetre')->nullable();         // array of zones/cities
            $table->string('company_name')->nullable();
            $table->unsignedInteger('price_min')->nullable();
            $table->unsignedInteger('price_max')->nullable();
            $table->string('address')->nullable();
        });
    }

    public function down(): void {
        Schema::table('artisans', function (Blueprint $table) {
            $table->dropColumn([
                'services_proposes','perimetre','company_name','price_min','price_max','address'
            ]);
        });
    }
};
