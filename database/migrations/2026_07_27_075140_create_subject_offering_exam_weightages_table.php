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
        Schema::create('subject_offering_exam_weightages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_offering_id')->constrained()->onDelete('cascade');
            $table->foreignId('exam_type_id')->constrained()->onDelete('cascade');
            $table->decimal('weightage', 5, 2); // e.g. 10.00 means 10%
            $table->timestamps();
        
            // One weightage entry per exam type, per course offering
            $table->unique(['subject_offering_id', 'exam_type_id'], 'offering_examtype_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_offering_exam_weightages');
    }
};
