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
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['seed', 'series_a', 'series_b', 'bridge', 'grant'])->default('seed');
            $table->decimal('equity_percentage', 5, 2)->nullable();
            $table->date('investment_date');
            $table->enum('status', ['committed', 'completed', 'pending', 'cancelled'])->default('pending');
            $table->text('terms')->nullable();
            $table->json('documents')->nullable(); // JSON array of legal documents
            $table->timestamps();
        });

        Schema::create('investor_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['interested', 'meeting_scheduled', 'due_diligence', 'declined'])->default('interested');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['investor_id', 'company_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investor_interests');
        Schema::dropIfExists('investments');
    }
};
