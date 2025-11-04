<?php

// database/migrations/xxxx_add_social_columns_to_users.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users','provider'))    $t->string('provider')->nullable()->after('id');
            if (!Schema::hasColumn('users','provider_id')) $t->string('provider_id')->nullable()->after('provider');
            if (!Schema::hasColumn('users','photo'))       $t->string('photo')->nullable()->after('email');
            if (!Schema::hasColumn('users','remember_token')) $t->rememberToken()->nullable();
            // If telephone/role are currently NOT nullable, make them nullable so we can fill them on the next step
            // If you need to change existing columns, require doctrine/dbal OR create a new nullable column then backfill.
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['provider','provider_id','photo']);
});
}
};