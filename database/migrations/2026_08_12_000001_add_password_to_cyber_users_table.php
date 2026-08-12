<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cyber_users', 'password')) {
            Schema::table('cyber_users', function (Blueprint $table) {
                $table->string('password')->nullable()->after('cyber_nickname');
            });
        }

        // Legacy backfill: before this migration the cyber_nickname acted as the
        // secret. Give every existing operative a passkey equal to their nickname
        // (hashed) so nobody is locked out after the auth upgrade.
        DB::table('cyber_users')->whereNull('password')->orderBy('id')->each(function ($row) {
            DB::table('cyber_users')
                ->where('id', $row->id)
                ->update(['password' => Hash::make($row->cyber_nickname)]);
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('cyber_users', 'password')) {
            Schema::table('cyber_users', function (Blueprint $table) {
                $table->dropColumn('password');
            });
        }
    }
};
