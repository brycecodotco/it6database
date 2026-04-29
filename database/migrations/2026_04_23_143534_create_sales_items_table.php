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
        Schema::create('sales_items', function (Blueprint $table) {
            $table->integer('Item_ID', true); 
            $table->integer('Sales_ID');
            $table->string('SKU_ID', 20);
            $table->integer('Quantity');
            $table->decimal('Subtotal', 10, 2);

            $table->foreign('Sales_ID')->references('Sales_ID')->on('Sales');
            $table->foreign('SKU_ID')->references('SKU_ID')->on('Products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_items');
    }
};
