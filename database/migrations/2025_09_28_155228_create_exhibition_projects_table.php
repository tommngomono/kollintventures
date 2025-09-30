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
        Schema::create('exhibition_projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exhibition_id');
            $table->unsignedBigInteger('user_id')->nullable(); // nullable for non-registered users
            
            // Participant Details
            $table->string('participant_name');
            $table->string('participant_email');
            $table->string('participant_phone');
            
            // Student Information
            $table->boolean('is_student')->default(false);
            $table->string('institution_name')->nullable();
            $table->string('course_of_study')->nullable();
            $table->string('year_of_study')->nullable();
            
            // Project Details
            $table->string('project_title');
            $table->text('project_description');
            $table->string('project_category')->nullable();
            $table->string('demo_link')->nullable();
            $table->string('video_demo_link')->nullable();
            $table->json('team_members')->nullable(); // for team projects
            
            // Status and Admin Actions
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->datetime('reviewed_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            
            // Additional Information
            $table->json('additional_info')->nullable();
            $table->timestamps();
            
            $table->foreign('exhibition_id')->references('id')->on('exhibitions')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['exhibition_id', 'status']);
            $table->index('participant_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibition_projects');
    }
};
