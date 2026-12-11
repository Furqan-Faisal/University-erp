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
        Schema::create('course_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained()->onDelete('cascade');
            $table->decimal('final_percentage', 5, 2);
            $table->foreignId('grade_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('course_results');
    }
};
