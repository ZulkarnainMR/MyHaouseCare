<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    // Hanya tambah kolum jika ia BELUM wujud dalam database
    if (!Schema::hasColumn('bookings', 'special_request')) {
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('special_request')->nullable()->after('contact_number');
        });
    }
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        // Buang kolum jika migration di-rollback
        $table->dropColumn('special_request');
    });
}
};
