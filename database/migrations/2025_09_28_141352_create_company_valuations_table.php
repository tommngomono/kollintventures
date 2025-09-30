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
        Schema::create('company_valuations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->decimal('valuation_amount', 15, 2);
            $table->decimal('share_price', 10, 2);
            $table->bigInteger('total_shares');
            $table->bigInteger('available_shares');
            $table->text('valuation_notes')->nullable();
            $table->string('supporting_document_path')->nullable();
            $table->string('supporting_document_name')->nullable();
            $table->enum('valuation_type', ['initial', 'update', 'funding_round'])->default('update');
            $table->unsignedBigInteger('valued_by'); // Admin who set the valuation
            $table->timestamp('effective_date');
            $table->timestamps();
            
            $table->foreign('valued_by')->references('id')->on('users')->onDelete('cascade');
            $table->index(['company_id', 'effective_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_valuations');
    }
};
