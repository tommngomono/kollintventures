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
        Schema::table('companies', function (Blueprint $table) {
            $table->enum('stage', ['ideation', 'implementation', 'scaling', 'funded'])->default('ideation')->after('status');
            $table->boolean('is_exhibition_project')->default(false)->after('stage');
            $table->year('exhibition_year')->nullable()->after('is_exhibition_project');
            $table->decimal('funding_goal', 12, 2)->nullable()->after('exhibition_year');
            $table->decimal('funding_raised', 12, 2)->default(0)->after('funding_goal');
            $table->text('pitch_deck_url')->nullable()->after('funding_raised');
            $table->text('demo_video_url')->nullable()->after('pitch_deck_url');
            $table->json('team_members')->nullable()->after('demo_video_url');
            $table->timestamp('exhibition_date')->nullable()->after('team_members');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'stage',
                'is_exhibition_project',
                'exhibition_year',
                'funding_goal',
                'funding_raised',
                'pitch_deck_url',
                'demo_video_url',
                'team_members',
                'exhibition_date'
            ]);
        });
    }
};
