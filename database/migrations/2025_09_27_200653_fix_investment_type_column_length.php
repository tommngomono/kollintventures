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
            // Increase the length of the type column to accommodate longer values
            if (Schema::hasColumn('investments', 'type')) {
                $table->string('type', 50)->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('investments', function (Blueprint $table) {
            // Revert back to shorter length
            if (Schema::hasColumn('investments', 'type')) {
                $table->string('type', 20)->change();
            }
        });
    }
};
