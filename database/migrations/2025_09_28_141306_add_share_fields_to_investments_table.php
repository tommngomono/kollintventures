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
        Schema::table('investments', function (Blueprint $table) {
            $table->bigInteger('shares_purchased')->default(0)->after('equity_percentage');
            $table->decimal('price_per_share', 10, 2)->nullable()->after('shares_purchased');
            $table->decimal('company_valuation_at_investment', 15, 2)->nullable()->after('price_per_share');
            $table->text('investment_notes')->nullable()->after('terms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('investments', function (Blueprint $table) {
            $table->dropColumn([
                'shares_purchased',
                'price_per_share',
                'company_valuation_at_investment',
                'investment_notes'
            ]);
        });
    }
};
