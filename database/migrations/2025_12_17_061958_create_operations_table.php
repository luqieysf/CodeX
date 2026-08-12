<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('objective')->nullable();
            $table->json('roles')->nullable(); // store roles as JSON
            $table->dateTime('deadline')->nullable();
            $table->string('threat')->nullable();
            $table->string('status')->default('To Do');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
