<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop whatever unique index currently exists on employee_code,
        // regardless of its exact name, then add the composite one.
        $indexes = DB::select("SHOW INDEX FROM employees WHERE Column_name = 'employee_code' AND Non_unique = 0");

        foreach ($indexes as $index) {
            DB::statement("ALTER TABLE employees DROP INDEX `{$index->Key_name}`");
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->unique(['employee_code', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['employee_code', 'deleted_at']);
            $table->unique('employee_code');
        });
    }
};
