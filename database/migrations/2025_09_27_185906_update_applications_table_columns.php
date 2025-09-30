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
        Schema::table('applications', function (Blueprint $table) {
            // Update status column to handle longer values
            $table->string('status', 50)->change();
            
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('applications', 'stage')) {
                $table->string('stage', 50)->nullable();
            }
            if (!Schema::hasColumn('applications', 'feedback')) {
                $table->text('feedback')->nullable();
            }
            if (!Schema::hasColumn('applications', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
            if (!Schema::hasColumn('applications', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable();
            }
            if (!Schema::hasColumn('applications', 'company_id')) {
                $table->unsignedBigInteger('company_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Revert status column
            $table->string('status', 20)->change();
            
            // Remove added columns
            $table->dropColumn(['stage', 'feedback', 'reviewed_at', 'reviewed_by', 'company_id']);
        });
    }
};
