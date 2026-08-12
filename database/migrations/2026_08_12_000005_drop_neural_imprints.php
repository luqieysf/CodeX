<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Retire the unused neural_imprints feature: drop the FK column on cyber_users
 * and the table itself. Auth uses the hashed password on cyber_users now.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('cyber_users', 'neural_imprint_id')) {
            $driver = Schema::getConnection()->getDriverName();
            Schema::table('cyber_users', function (Blueprint $table) use ($driver) {
                // MySQL needs the FK dropped before the column; SQLite rebuilds
                // the table on dropColumn and has no named-FK support.
                if ($driver !== 'sqlite') {
                    $table->dropForeign(['neural_imprint_id']);
                }
                $table->dropColumn('neural_imprint_id');
            });
        }

        Schema::dropIfExists('neural_imprints');
    }

    public function down(): void
    {
        Schema::create('neural_imprints', function (Blueprint $table) {
            $table->id();
            $table->string('real_name');
            $table->string('cyber_nickname')->unique();
            $table->string('access_code')->unique();
            $table->timestamp('registered_at');
            $table->timestamps();
        });

        Schema::table('cyber_users', function (Blueprint $table) {
            $table->foreignId('neural_imprint_id')->nullable()->constrained('neural_imprints')->onDelete('cascade');
        });
    }
};
