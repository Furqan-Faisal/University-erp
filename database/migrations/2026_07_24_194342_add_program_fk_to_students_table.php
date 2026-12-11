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
    Schema::table('students', function (Blueprint $table) {
        $table->foreign('program_id')->references('id')->on('programs')->onDelete('restrict');
        $table->foreign('current_semester_id')->references('id')->on('semesters')->onDelete('set null');
    });
}

public function down(): void
{
    Schema::table('students', function (Blueprint $table) {
        $table->dropForeign(['program_id']);
        $table->dropForeign(['current_semester_id']);
    });
}
};
