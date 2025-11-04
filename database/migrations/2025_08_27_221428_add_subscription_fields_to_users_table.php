<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('plan', ['free','pro','premium'])->default('free')->after('remember_token');
            $table->enum('plan_period', ['monthly','yearly'])->nullable()->after('plan');
            $table->timestamp('plan_expires_at')->nullable()->after('plan_period');
            $table->timestamp('featured_until')->nullable()->after('plan_expires_at');
            $table->boolean('recommended_badge')->default(false)->after('featured_until');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['plan','plan_period','plan_expires_at','featured_until','recommended_badge']);
        });
    }
};

