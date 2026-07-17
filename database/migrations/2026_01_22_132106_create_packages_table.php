<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->enum('package_name', ['A', 'B', 'C', 'D']);
            $table->string('package_title'); // contoh: "Basic", "Standard", "Premium", "Deluxe"
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->string('duration')->nullable(); // contoh: "2 hours", "3 hours"
            $table->text('features')->nullable(); // JSON or text untuk list features
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('packages');
    }
};