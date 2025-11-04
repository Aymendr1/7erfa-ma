<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->bigIncrements('id');

                // cibles & contexte
                $table->unsignedBigInteger('service_id')->nullable()->index();
                $table->unsignedBigInteger('user_client_id')->nullable()->index();
                $table->unsignedBigInteger('user_artisan_id')->nullable()->index();

                // contenu
                $table->string('nom', 255)->nullable();
                $table->string('email', 255)->nullable();
                $table->string('telephone', 255)->nullable();
                $table->text('message')->nullable();

                // flags de lecture
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable()->index();

                $table->timestamps();
            });
        } else {
            Schema::table('contact_messages', function (Blueprint $table) {
                if (!Schema::hasColumn('contact_messages','service_id'))
                    $table->unsignedBigInteger('service_id')->nullable()->after('id')->index();

                if (!Schema::hasColumn('contact_messages','user_client_id'))
                    $table->unsignedBigInteger('user_client_id')->nullable()->after('service_id')->index();

                if (!Schema::hasColumn('contact_messages','user_artisan_id'))
                    $table->unsignedBigInteger('user_artisan_id')->nullable()->after('user_client_id')->index();

                if (!Schema::hasColumn('contact_messages','nom'))
                    $table->string('nom',255)->nullable()->after('user_artisan_id');

                if (!Schema::hasColumn('contact_messages','email'))
                    $table->string('email',255)->nullable()->after('nom');

                if (!Schema::hasColumn('contact_messages','telephone'))
                    $table->string('telephone',255)->nullable()->after('email');

                if (!Schema::hasColumn('contact_messages','message'))
                    $table->text('message')->nullable()->after('telephone');

                if (!Schema::hasColumn('contact_messages','is_read'))
                    $table->boolean('is_read')->default(false)->after('message')->index();

                if (!Schema::hasColumn('contact_messages','read_at'))
                    $table->timestamp('read_at')->nullable()->after('is_read')->index();

                if (!Schema::hasColumn('contact_messages','created_at'))
                    $table->timestamp('created_at')->nullable()->after('read_at');

                if (!Schema::hasColumn('contact_messages','updated_at'))
                    $table->timestamp('updated_at')->nullable()->after('created_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('contact_messages')) {
            Schema::drop('contact_messages');
  }
}
};