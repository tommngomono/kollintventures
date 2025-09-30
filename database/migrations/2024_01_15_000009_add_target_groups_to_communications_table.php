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
        Schema::table('communications', function (Blueprint $table) {
            $table->json('target_groups')->nullable()->after('recipient_id'); // entrepreneurs, investors, speakers, all
            $table->boolean('is_broadcast')->default(false)->after('target_groups');
            $table->integer('recipients_count')->default(0)->after('is_broadcast');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('communications', function (Blueprint $table) {
            $table->dropColumn(['target_groups', 'is_broadcast', 'recipients_count']);
        });
    }
};
