<?php
// database/migrations/xxxx_create_cyberpunk_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create cyber_users table
        if (!Schema::hasTable('cyber_users')) {
            Schema::create('cyber_users', function (Blueprint $table) {
                $table->id();
                $table->string('real_name');
                $table->string('cyber_nickname')->unique();
                $table->timestamps();
            });
        }

        // Create teams table
        if (!Schema::hasTable('teams')) {
            Schema::create('teams', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('tag')->unique();
                $table->text('motto')->nullable();
                $table->string('status')->default('active');
                $table->foreignId('leader_id')->nullable()->constrained('cyber_users');
                $table->timestamps();
            });
        }

        // Create crew_members table
        if (!Schema::hasTable('crew_members')) {
            Schema::create('crew_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('cyber_users');
                $table->foreignId('team_id')->nullable()->constrained();
                $table->string('role');
                $table->string('status')->default('active');
                $table->json('skills')->nullable();
                $table->timestamp('joined_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('crew_members');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('cyber_users');
    }
};