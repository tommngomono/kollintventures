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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('company_name');
            $table->text('idea_description');
            $table->text('problem_solving');
            $table->text('target_market');
            $table->text('business_model')->nullable();
            $table->string('stage')->default('idea'); // idea, prototype, mvp, revenue
            $table->decimal('funding_needed', 15, 2)->nullable();
            $table->text('funding_usage')->nullable();
            $table->json('team_members')->nullable(); // JSON array of team member details
            $table->string('industry');
            $table->text('competitive_advantage')->nullable();
            $table->text('traction')->nullable();
            $table->string('website_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->json('documents')->nullable(); // JSON array of uploaded document paths
            $table->enum('status', ['draft', 'submitted', 'under_review', 'accepted', 'rejected', 'waitlisted'])->default('draft');
            $table->text('admin_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
