<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('avis_votes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('avis_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->tinyInteger('vote'); // 1 = up, -1 = down
            $t->timestamps();
            $t->unique(['avis_id','user_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('avis_votes');}
};