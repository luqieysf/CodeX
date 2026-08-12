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
        Schema::table('cyber_users', function (Blueprint $table) {
            $table->foreignId('neural_imprint_id')->nullable()->constrained('neural_imprints')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cyber_users', function (Blueprint $table) {
            //
        });
    }
};
