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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('founder_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('logo')->nullable();
            $table->string('website_url')->nullable();
            $table->string('industry');
            $table->date('founded_date')->nullable();
            $table->string('location');
            $table->enum('status', ['active', 'graduated', 'inactive', 'acquired'])->default('active');
            $table->decimal('valuation', 15, 2)->nullable();
            $table->decimal('total_funding', 15, 2)->nullable();
            $table->integer('employee_count')->nullable();
            $table->json('social_links')->nullable();
            $table->json('metrics')->nullable(); // JSON for various business metrics
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
