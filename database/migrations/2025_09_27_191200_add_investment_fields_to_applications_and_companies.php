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
        // Add investment fields to applications table
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'investment_percentage')) {
                $table->decimal('investment_percentage', 5, 2)->nullable()->after('funding_usage');
            }
            if (!Schema::hasColumn('applications', 'min_investment')) {
                $table->decimal('min_investment', 15, 2)->nullable()->after('investment_percentage');
            }
        });

        // Add investment fields to companies table
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'investment_percentage')) {
                $table->decimal('investment_percentage', 5, 2)->nullable()->after('funding_goal');
            }
            if (!Schema::hasColumn('companies', 'min_investment')) {
                $table->decimal('min_investment', 15, 2)->nullable()->after('investment_percentage');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['investment_percentage', 'min_investment']);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['investment_percentage', 'min_investment']);
        });
    }
};
