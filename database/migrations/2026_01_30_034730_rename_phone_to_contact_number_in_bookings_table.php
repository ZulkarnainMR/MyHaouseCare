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
    Schema::table('bookings', function (Blueprint $table) {
        // Semak jika kolum 'phone' ada, baru tukar kepada 'contact_number'
        if (Schema::hasColumn('bookings', 'phone')) {
            $table->renameColumn('phone', 'contact_number');
        }
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        // Terbalikkan proses jika perlu
        if (Schema::hasColumn('bookings', 'contact_number')) {
            $table->renameColumn('contact_number', 'phone');
        }
    });
}
};
