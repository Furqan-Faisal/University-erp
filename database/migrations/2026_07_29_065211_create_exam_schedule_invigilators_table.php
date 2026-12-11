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
        Schema::create('exam_schedule_invigilators', function (Blueprint $table) {
    $table->id();
    $table->foreignId('exam_schedule_id')->constrained()->onDelete('cascade');
    $table->foreignId('employee_id')->constrained()->onDelete('cascade');
    $table->timestamps();

    $table->unique(['exam_schedule_id', 'employee_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_schedule_invigilators');
    }
};
