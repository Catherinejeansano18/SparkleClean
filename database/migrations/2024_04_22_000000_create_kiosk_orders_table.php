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
        Schema::create('kiosk_orders', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id')->unique();
            $table->string('customer_name');
            $table->string('phone', 20);
            $table->enum('service_type', ['Wash', 'Dry', 'Wash & Dry']);
            $table->json('addons')->nullable(); // Stores quantity for Fabcon, Detergent, Bleach
$table->string('status')->default('Pending Approval');
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->decimal('actual_weight', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kiosk_orders');
    }
};
