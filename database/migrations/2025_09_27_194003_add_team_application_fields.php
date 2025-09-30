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
        Schema::table('team_applications', function (Blueprint $table) {
            // Add fields for entrepreneur response
            if (!Schema::hasColumn('team_applications', 'response_message')) {
                $table->text('response_message')->nullable()->after('message');
            }
            if (!Schema::hasColumn('team_applications', 'responded_at')) {
                $table->timestamp('responded_at')->nullable()->after('response_message');
            }
            
            // Add fields for admin oversight
            if (!Schema::hasColumn('team_applications', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('responded_at');
            }
            if (!Schema::hasColumn('team_applications', 'admin_reviewed_at')) {
                $table->timestamp('admin_reviewed_at')->nullable()->after('admin_notes');
            }
            if (!Schema::hasColumn('team_applications', 'admin_reviewed_by')) {
                $table->unsignedBigInteger('admin_reviewed_by')->nullable()->after('admin_reviewed_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_applications', function (Blueprint $table) {
            $table->dropColumn([
                'response_message', 
                'responded_at', 
                'admin_notes', 
                'admin_reviewed_at', 
                'admin_reviewed_by'
            ]);
        });
    }
};
