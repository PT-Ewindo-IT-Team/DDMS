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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_code')->unique();
            $table->string('title');
            $table->string('category');
            $table->string('manual_document_number')->nullable();
            $table->text('description');
            $table->date('date_created')->nullable();
            $table->date('date_expiry')->nullable();
            $table->string('document_type');
            $table->string('access_setting');
            $table->string('department')->nullable();
            $table->string('folder')->nullable();
            $table->string('security_level');
            $table->string('file_path');
            $table->string('original_filename');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
