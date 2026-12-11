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
       Schema::create('exam_schedules', function (Blueprint $table) {
    $table->id();
    $table->foreignId('subject_offering_id')->constrained()->onDelete('cascade');
    $table->date('exam_date');
    $table->time('start_time');
    $table->time('end_time');
    $table->string('room', 30)->nullable();
    $table->timestamps();

    // One centralized Final-exam schedule entry per course offering
    $table->unique('subject_offering_id');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_schedules');
    }
};
