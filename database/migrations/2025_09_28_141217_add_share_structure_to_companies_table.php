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
            $table->bigInteger('total_shares')->default(10000)->after('investment_percentage');
            $table->decimal('share_price', 10, 2)->default(50.00)->after('total_shares');
            $table->bigInteger('available_shares')->default(4900)->after('share_price'); // 49% of total_shares
            $table->bigInteger('sold_shares')->default(0)->after('available_shares');
            $table->decimal('current_valuation', 15, 2)->nullable()->after('sold_shares');
            $table->timestamp('last_valuation_update')->nullable()->after('current_valuation');
            $table->unsignedBigInteger('last_valuation_by')->nullable()->after('last_valuation_update');
            
            $table->foreign('last_valuation_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['last_valuation_by']);
            $table->dropColumn([
                'total_shares',
                'share_price',
                'available_shares',
                'sold_shares',
                'current_valuation',
                'last_valuation_update',
                'last_valuation_by'
            ]);
        });
    }
};
