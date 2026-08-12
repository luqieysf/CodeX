<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_scores', function (Blueprint $table) {
            $table->id();
            $table->string('game');                       // memory | skribbl | codenames
            $table->unsignedBigInteger('cyber_user_id')->nullable();
            $table->integer('score');                     // higher is better
            $table->json('meta')->nullable();
            $table->timestamp('played_at')->nullable();
            $table->timestamps();

            $table->index(['game', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_scores');
    }
};
