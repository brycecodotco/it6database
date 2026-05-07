<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id('user_id'); 
            $table->unsignedBigInteger('emp_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('name', 255);
            $table->string('username', 255)->unique();
            $table->string('password', 255);
            $table->enum('role', ['owner', 'manager', 'employee'])->nullable()->default('employee');
            $table->string('remember_token', 100)->nullable();

            // Foreign Key Constraints 
            $table->foreign('emp_id')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
