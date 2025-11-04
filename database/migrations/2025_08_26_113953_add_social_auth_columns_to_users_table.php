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
    Schema::table('users', function (Blueprint $table) {
        // if you don't have this yet (you had an earlier error about it)
        if (!Schema::hasColumn('users', 'remember_token')) {
            $table->rememberToken();
        }

        // Social auth IDs (index is enough; unique is optional)
        if (!Schema::hasColumn('users', 'google_id')) {
            $table->string('google_id')->nullable()->index();
        }
        if (!Schema::hasColumn('users', 'facebook_id')) {
            $table->string('facebook_id')->nullable()->index();
        }

        // Optional, if you plan to store these
        if (!Schema::hasColumn('users', 'avatar')) {
            $table->string('avatar')->nullable();
        }
        if (!Schema::hasColumn('users', 'provider')) {
            $table->string('provider')->nullable();
        }
        if (!Schema::hasColumn('users', 'provider_id')) {
            $table->string('provider_id')->nullable()->index();
        }
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['google_id','facebook_id','avatar','provider','provider_id']);
        // don't drop remember_token on down(), it exists in default Laravel schema
});
}

};