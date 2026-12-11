<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_applications', function (Blueprint $table) {
            $table->id();

            // Public-facing tracking identifier — shown to applicant, never the raw id
            $table->string('reference_number', 20)->unique();

            $table->foreignId('program_id')->constrained()->onDelete('restrict');

            // Personal details
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('cnic', 20)->nullable(); // CNIC or B-Form
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('email', 150);
            $table->string('phone', 20);
            $table->text('address')->nullable();

            // Guardian details (commonly required for undergraduate applicants)
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_phone', 20)->nullable();
            $table->string('guardian_relation', 50)->nullable();

            // Prior academic record
            $table->string('previous_qualification', 100)->nullable(); // e.g. "Intermediate (FSc)", "BS Computer Science"
            $table->string('previous_institute', 150)->nullable();
            $table->decimal('previous_percentage', 5, 2)->nullable();  // for %-based results
            $table->decimal('previous_cgpa', 3, 2)->nullable();        // for CGPA-based results

            // Pipeline status
            $table->enum('status', [
                'submitted',
                'under_review',
                'shortlisted',
                'test_scheduled',
                'approved',
                'rejected',
                'enrolled',
            ])->default('submitted');

            $table->boolean('fee_paid')->default(false);

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // Set once the application is approved and converted into a real student
            $table->foreignId('converted_student_id')->nullable()->constrained('students')->onDelete('set null');

            $table->softDeletes();
            $table->timestamps();

            $table->index('status');
            $table->index('program_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_applications');
    }
};
