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
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->string('notifiable_type');
        $table->unsignedBigInteger('notifiable_id');
        $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('type', 50); // e.g. "result_approved", "leave_approved", "email_sent"
        $table->string('title', 150);
        $table->text('message');
        $table->json('data')->nullable(); // extra info, e.g. related record id or a link
        $table->timestamp('read_at')->nullable();
        $table->timestamps();

        $table->index(['notifiable_type', 'notifiable_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('notifications');
}
};
