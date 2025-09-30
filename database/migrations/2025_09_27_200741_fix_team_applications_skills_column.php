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
            // Change skills_offered to JSON to properly store array data
            if (Schema::hasColumn('team_applications', 'skills_offered')) {
                $table->json('skills_offered')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_applications', function (Blueprint $table) {
            // Revert back to text
            if (Schema::hasColumn('team_applications', 'skills_offered')) {
                $table->text('skills_offered')->change();
            }
        });
    }
};
