<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_application_id')->constrained()->onDelete('cascade');

            $table->enum('document_type', ['cnic', 'photo', 'transcript', 'domicile', 'other']);
            $table->string('file_path', 255);
            $table->string('original_filename', 150)->nullable();

            $table->timestamps();

            $table->index('admission_application_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_documents');
    }
};
