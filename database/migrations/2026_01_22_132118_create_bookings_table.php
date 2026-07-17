<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pengguna')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
            
            // Booking details
            $table->date('booking_date');
            $table->time('booking_time');
            $table->text('address');
            $table->string('contact_number');
            $table->text('special_request')->nullable();
            
            // Pricing
            $table->decimal('total_price', 10, 2);
            
            // Status tracking
            $table->enum('status', [
                'pending',
                'approved', 
                'rejected',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('pending');
            
            $table->text('admin_notes')->nullable(); // Notes from admin
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};