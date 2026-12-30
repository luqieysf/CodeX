<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('tag', 5)->unique();
            $table->string('motto', 120)->nullable();
            $table->string('invite_code', 12)->unique();
            $table->unsignedBigInteger('leader_id')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('handle', 24)->unique();
            $table->string('password');
            $table->string('specialty', 20);
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::table('teams', fn (Blueprint $table) => $table->foreign('leader_id')->references('id')->on('users')->nullOnDelete());

        // One waiting request per person.
        Schema::create('join_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 100);
            $table->text('details')->nullable();
            $table->string('status', 10)->default('todo');
            $table->string('priority', 10)->default('medium');
            $table->dateTime('due_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            $table->index(['team_id', 'status']);
        });

        Schema::create('mission_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->string('text', 140);
            $table->boolean('done')->default(false);
            $table->timestamps();
        });

        Schema::create('rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('question', 120);
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ideas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('round_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('mission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 100);
            $table->string('description', 500);
            $table->timestamps();
        });

        // The database itself refuses a second vote from the same person.
        Schema::create('idea_votes', function (Blueprint $table) {
            $table->foreignId('idea_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['idea_id', 'user_id']);
        });

        Schema::create('shared_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('file_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shared_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('number');
            $table->string('original_name');
            $table->string('path');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->timestamps();
            $table->unique(['shared_file_id', 'number']);
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('mission_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('shared_file_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('body', 1000);
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('message', 200);
            $table->timestamps();
            $table->index(['team_id', 'created_at']);
        });

        Schema::create('game_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('game', 10);
            $table->unsignedInteger('score');
            $table->timestamps();
            $table->index(['team_id', 'game', 'score']);
        });

        Schema::create('draw_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('status', 10)->default('lobby');
            $table->json('scores');
            $table->unsignedInteger('turn')->default(0);
            $table->string('word', 30)->nullable();
            $table->json('used_words');
            $table->json('guessed');
            $table->dateTime('ends_at', 3)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('teams', fn (Blueprint $table) => $table->dropForeign(['leader_id']));
        foreach (['draw_games', 'game_scores', 'activities', 'comments', 'file_versions', 'shared_files', 'idea_votes', 'ideas', 'rounds', 'mission_steps', 'missions', 'join_requests', 'users', 'teams'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
