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
        $table->string('customer_name');
        $table->string('tracking_number')->unique(); // For "Track Laundry Status"
        $table->decimal('weight_kg', 8, 2);
        $table->string('status')->default('pending'); // For "Update Order Status"
        $table->string('payment_status')->default('unpaid'); // For "View Payment Status"
        $table->decimal('total_price', 8, 2);
        $table->timestamps();
    });
}
};
