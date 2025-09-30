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
            // Revenue tracking fields
            if (!Schema::hasColumn('companies', 'monthly_revenue')) {
                $table->decimal('monthly_revenue', 15, 2)->nullable()->after('funding_raised');
            }
            if (!Schema::hasColumn('companies', 'annual_revenue')) {
                $table->decimal('annual_revenue', 15, 2)->nullable()->after('monthly_revenue');
            }
            if (!Schema::hasColumn('companies', 'revenue_growth_rate')) {
                $table->decimal('revenue_growth_rate', 5, 2)->nullable()->after('annual_revenue');
            }
            
            // Document storage
            if (!Schema::hasColumn('companies', 'financial_documents')) {
                $table->json('financial_documents')->nullable()->after('revenue_growth_rate');
            }
            if (!Schema::hasColumn('companies', 'legal_documents')) {
                $table->json('legal_documents')->nullable()->after('financial_documents');
            }
            if (!Schema::hasColumn('companies', 'business_documents')) {
                $table->json('business_documents')->nullable()->after('legal_documents');
            }
            
            // Last updated tracking
            if (!Schema::hasColumn('companies', 'documents_updated_at')) {
                $table->timestamp('documents_updated_at')->nullable()->after('business_documents');
            }
            if (!Schema::hasColumn('companies', 'revenue_updated_at')) {
                $table->timestamp('revenue_updated_at')->nullable()->after('documents_updated_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'monthly_revenue',
                'annual_revenue', 
                'revenue_growth_rate',
                'financial_documents',
                'legal_documents',
                'business_documents',
                'documents_updated_at',
                'revenue_updated_at'
            ]);
        });
    }
};
