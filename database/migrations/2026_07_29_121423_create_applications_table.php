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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->enum('category', [
            'fee_issue', 'academic_issue', 'complaint_teacher',
            'complaint_hod', 'complaint_dean', 'complaint_staff', 'general',
        ]);
        $table->foreignId('against_user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('subject', 150);
        $table->text('description');
        $table->enum('status', ['pending', 'in_progress', 'resolved', 'rejected'])->default('pending');
        $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
        $table->text('resolution_remarks')->nullable();
        $table->timestamp('resolved_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('applications');
}
};
