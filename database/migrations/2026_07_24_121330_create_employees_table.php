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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('employee_code', 20);
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('cnic', 20)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('designation', 50)->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('status', ['active', 'on_leave', 'resigned'])->default('active');
            $table->date('joining_date')->nullable();
            $table->softDeletes(); // deleted_at column
            $table->timestamps();
        
            // partial unique — ERD ka FIX
            $table->unique('employee_code');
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
