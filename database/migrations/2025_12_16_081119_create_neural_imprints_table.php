<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('neural_imprints', function (Blueprint $table) {
            $table->id();
            $table->string('real_name');
            $table->string('cyber_nickname')->unique();
            $table->string('access_code')->unique();
            $table->timestamp('registered_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('neural_imprints');
    }
};
