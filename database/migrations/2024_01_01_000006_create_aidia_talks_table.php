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
        Schema::create('aidia_talks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('speaker_id')->constrained('users')->onDelete('cascade');
            $table->datetime('scheduled_at');
            $table->integer('duration_minutes')->default(60);
            $table->string('venue')->nullable();
            $table->string('meeting_link')->nullable();
            $table->enum('type', ['in_person', 'virtual', 'hybrid'])->default('hybrid');
            $table->string('cover_image')->nullable();
            $table->text('speaker_bio')->nullable();
            $table->json('topics')->nullable(); // JSON array of topics covered
            $table->string('target_audience')->nullable();
            $table->integer('max_attendees')->nullable();
            $table->enum('status', ['draft', 'published', 'completed', 'cancelled'])->default('draft');
            $table->string('recording_url')->nullable();
            $table->json('resources')->nullable(); // JSON array of additional resources
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('talk_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('talk_id')->constrained('aidia_talks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['registered', 'attended', 'no_show'])->default('registered');
            $table->text('questions')->nullable();
            $table->timestamps();
            
            $table->unique(['talk_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talk_registrations');
        Schema::dropIfExists('aidia_talks');
    }
};
