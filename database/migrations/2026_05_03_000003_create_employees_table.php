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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('full_name', 255);
            $table->string('position', 100);
            $table->date('hire_date')->nullable();
            $table->enum('employment_status', ['active', 'inactive', 'terminated'])->nullable()->default('active');
            $table->string('sss_number', 20)->nullable()->unique();
            $table->string('tin_number', 20)->nullable()->unique();
            $table->string('philhealth_number', 20)->nullable()->index();
            $table->string('pagibig_number', 20)->nullable()->index();
            $table->string('phone_number', 15)->nullable();
            $table->string('email_address', 255)->nullable();
            $table->text('address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
