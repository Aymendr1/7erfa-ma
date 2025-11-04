<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bank_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('plan', ['pro','premium']);
            $table->enum('period', ['monthly','yearly']);
            $table->unsignedInteger('amount');          // MAD
            $table->string('reference')->unique();
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('proof_path')->nullable();   // (optional upload later)
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('bank_transfers');
    }
};

