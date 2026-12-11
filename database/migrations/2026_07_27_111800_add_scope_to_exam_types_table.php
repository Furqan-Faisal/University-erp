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
        $table->foreignId('subject_offering_id')->nullable()->after('name')
            ->constrained()->onDelete('cascade');
        $table->boolean('is_global')->default(true)->after('subject_offering_id');
    });
}

public function down(): void
{
    Schema::table('exam_types', function (Blueprint $table) {
        $table->dropForeign(['subject_offering_id']);
        $table->dropColumn(['subject_offering_id', 'is_global']);
    });
}
};
