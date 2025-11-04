<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            // ajoute delivered_at seulement si absent
            if (!Schema::hasColumn('chat_messages', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('content');
            }

            // ajoute read_at seulement si absent
            if (!Schema::hasColumn('chat_messages', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('delivered_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            if (Schema::hasColumn('chat_messages', 'read_at')) {
                $table->dropColumn('read_at');
            }
            if (Schema::hasColumn('chat_messages', 'delivered_at')) {
                $table->dropColumn('delivered_at');
            }
        });
    }
};
