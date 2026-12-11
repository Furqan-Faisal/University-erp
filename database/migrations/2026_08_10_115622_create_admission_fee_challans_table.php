<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_fee_challans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_application_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['processing', 'confirmation']);
            $table->string('challan_no', 30)->unique();
            $table->foreignId('semester_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('admission_fee_amount', 10, 2)->default(0);
            $table->decimal('semester_fee_amount', 10, 2)->default(0);
            $table->decimal('amount', 10, 2);
            $table->date('due_date')->nullable();
            $table->enum('status', ['unpaid', 'paid', 'overdue'])->default('unpaid');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_fee_challans');
    }
};
