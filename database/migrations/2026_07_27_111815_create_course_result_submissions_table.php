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
    Schema::create('course_result_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('subject_offering_id')->unique()->constrained()->onDelete('cascade');
        $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
        $table->foreignId('submitted_by')->nullable()->constrained('employees')->nullOnDelete();
        $table->timestamp('submitted_at')->nullable();
        $table->foreignId('approved_by')->nullable()->constrained('employees')->nullOnDelete();
        $table->timestamp('approved_at')->nullable();
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('course_result_submissions');
}
};
