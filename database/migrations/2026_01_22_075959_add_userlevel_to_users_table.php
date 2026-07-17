<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    // Gunakan 'pengguna' bukan 'users'
    Schema::table('pengguna', function (Blueprint $table) {
        if (!Schema::hasColumn('pengguna', 'userlevel')) {
            $table->string('userlevel')->nullable()->after('password');
        }
    });
}

public function down(): void
{
    Schema::table('pengguna', function (Blueprint $table) {
        if (Schema::hasColumn('pengguna', 'userlevel')) {
            $table->dropColumn('userlevel');
        }
    });
}
};