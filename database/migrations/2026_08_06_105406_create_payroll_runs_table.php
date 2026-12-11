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
    Schema::create('payroll_runs', function (Blueprint $table) {
        $table->id();
        $table->unsignedTinyInteger('month'); // 1-12
        $table->unsignedSmallInteger('year');
        $table->decimal('total_amount', 12, 2)->default(0);
        $table->unsignedInteger('employees_count')->default(0);
        $table->foreignId('processed_by')->constrained('users')->onDelete('restrict');
        $table->timestamps();

        $table->unique(['month', 'year']);
    });
}

public function down(): void
{
    Schema::dropIfExists('payroll_runs');
}
};
