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
            $table->foreignId('aidia_talk_id')->nullable()->constrained('aidia_talks')->onDelete('cascade')->after('company_id');
            $table->enum('investment_type', ['company', 'talk', 'program'])->default('company')->after('aidia_talk_id');
            $table->string('program_type')->nullable()->after('investment_type'); // exhibition, accelerator, etc.
            $table->text('payment_reference')->nullable()->after('program_type');
            $table->json('payment_details')->nullable()->after('payment_reference');
            $table->boolean('receipt_sent')->default(false)->after('payment_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('investments', function (Blueprint $table) {
            $table->dropForeign(['aidia_talk_id']);
            $table->dropColumn([
                'aidia_talk_id',
                'investment_type',
                'program_type',
                'payment_reference',
                'payment_details',
                'receipt_sent'
            ]);
        });
    }
};
