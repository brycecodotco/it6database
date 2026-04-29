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
        Schema::create('sales', function (Blueprint $table) {
            $table->integer('Sales_ID', true); 
            $table->integer('Emp_ID');
            $table->dateTime('TransDate');
            $table->decimal('TotalAmount', 10, 2);

            $table->foreign('Emp_ID')->references('Emp_ID')->on('Employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
