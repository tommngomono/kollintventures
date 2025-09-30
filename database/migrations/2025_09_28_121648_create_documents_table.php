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
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('original_filename');
            $table->string('file_path');
            $table->string('file_type'); // financial, legal, business
            $table->bigInteger('file_size');
            $table->string('mime_type');
            
            // Document workflow fields
            $table->boolean('requires_action')->default(false);
            $table->foreignId('specific_investor_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'signed_by_entrepreneur', 'signed_by_investor', 'signed_by_admin', 'completed'])->default('pending');
            
            // Signature tracking
            $table->timestamp('entrepreneur_signed_at')->nullable();
            $table->timestamp('investor_signed_at')->nullable();
            $table->timestamp('admin_signed_at')->nullable();
            
            // Signed document paths
            $table->string('entrepreneur_signed_path')->nullable();
            $table->string('investor_signed_path')->nullable();
            $table->string('admin_signed_path')->nullable();
            
            // Final signed document
            $table->string('final_signed_path')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['company_id', 'file_type']);
            $table->index(['requires_action', 'status']);
            $table->index('specific_investor_id');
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
