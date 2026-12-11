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
    Schema::table('attendance', function (Blueprint $table) {
        $table->index('date'); // attendance reports date-range se query hote hain
    });

    Schema::table('fee_challans', function (Blueprint $table) {
        $table->index('status'); // "unpaid"/"overdue" filter frequently use hota hai
    });

    Schema::table('applications', function (Blueprint $table) {
        $table->index('status');
        $table->index('assigned_to'); // resolution-controller isi se filter karta hai
    });

    Schema::table('leave_applications', function (Blueprint $table) {
        $table->index('status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
