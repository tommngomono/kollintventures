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
            // Make application_id nullable if it exists and is not already nullable
            if (Schema::hasColumn('companies', 'application_id')) {
                $table->unsignedBigInteger('application_id')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Make application_id required again
            if (Schema::hasColumn('companies', 'application_id')) {
                $table->unsignedBigInteger('application_id')->nullable(false)->change();
            }
        });
    }
};
