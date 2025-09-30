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
            // Make sure all potentially required fields are nullable or have defaults
            if (!Schema::hasColumn('companies', 'slug')) {
                $table->string('slug')->nullable()->after('name');
            }
            if (!Schema::hasColumn('companies', 'logo')) {
                $table->string('logo')->nullable()->after('description');
            }
            if (!Schema::hasColumn('companies', 'founded_date')) {
                $table->date('founded_date')->nullable()->after('industry');
            }
            
            // Make existing fields nullable if they aren't already
            if (Schema::hasColumn('companies', 'founded_date')) {
                $table->date('founded_date')->nullable()->change();
            }
            if (Schema::hasColumn('companies', 'exhibition_year')) {
                $table->integer('exhibition_year')->nullable()->change();
            }
            if (Schema::hasColumn('companies', 'exhibition_date')) {
                $table->datetime('exhibition_date')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Remove added columns
            $table->dropColumn(['slug', 'logo', 'founded_date']);
        });
    }
};
