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
        Schema::table('exam_types', function (Blueprint $table) {
            $table->dropColumn('weightage');
        });
    }
    
    public function down(): void
    {
        Schema::table('exam_types', function (Blueprint $table) {
            $table->decimal('weightage', 5, 2)->default(0)->after('name');
        });
    }
};
