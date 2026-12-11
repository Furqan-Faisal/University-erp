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
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        $table->enum('category', ['salaries', 'utilities', 'maintenance', 'supplies', 'other']);
        $table->string('title', 150);
        $table->decimal('amount', 12, 2);
        $table->date('expense_date');
        $table->text('notes')->nullable();
        $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete(); // only for salary expenses
        $table->foreignId('payroll_run_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('recorded_by')->constrained('users')->onDelete('restrict');
        $table->timestamps();

        $table->index('category');
        $table->index('expense_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('expenses');
}
};
