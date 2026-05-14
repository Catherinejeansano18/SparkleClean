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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name'); // Name of the person dropping off laundry
            $table->string('service_type')->nullable(); // e.g., Wash & Fold, Dry Clean
            $table->decimal('total_price', 10, 2)->default(0.00); // The cost of the order
            $table->string('status')->default('pending'); // pending, processing, completed
            $table->text('notes')->nullable(); // Any special instructions
            $table->decimal('weight', 8, 2)->nullable(); // Weight of laundry
            $table->unsignedBigInteger('machine_id')->nullable(); // Machine assigned to this order
            $table->string('phone', 20)->nullable(); // Customer phone number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};