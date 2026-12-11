<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = DB::select("SHOW INDEX FROM students WHERE Column_name = 'student_reg_no' AND Non_unique = 0");

        foreach ($indexes as $index) {
            DB::statement("ALTER TABLE students DROP INDEX `{$index->Key_name}`");
        }

        Schema::table('students', function (Blueprint $table) {
            $table->unique(['student_reg_no', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['student_reg_no', 'deleted_at']);
            $table->unique('student_reg_no');
        });
    }
};
