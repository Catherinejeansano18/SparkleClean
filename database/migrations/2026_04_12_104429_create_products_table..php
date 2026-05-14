<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('sku')->unique();
        $table->text('description')->nullable();
        $table->integer('quantity')->default(0);
        $table->decimal('price', 10, 2);
        $table->string('category');
        $table->timestamps(); // Adds created_at and updated_at
        Product::create([
    'name' => 'Cleaning Spray',
    'sku' => 'SC-001',
    'quantity' => 50,
    'price' => 12.99,
    'category' => 'Supplies'

]);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
