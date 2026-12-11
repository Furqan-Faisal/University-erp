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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('student_reg_no', 30);
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->unsignedBigInteger('program_id')->nullable(); // FK Phase 2 mein add hogi
            $table->unsignedBigInteger('current_semester_id')->nullable(); // FK Phase 2 mein
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_phone', 20)->nullable();
            $table->string('guardian_relation', 50)->nullable();
            $table->enum('status', ['active', 'suspended', 'graduated', 'dropped'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        
            $table->unique('student_reg_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
