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
        Schema::table('aidia_talks', function (Blueprint $table) {
            // Remove speaker_id foreign key if it exists
            if (Schema::hasColumn('aidia_talks', 'speaker_id')) {
                $table->dropForeign(['speaker_id']);
                $table->dropColumn('speaker_id');
            }
            
            // Add new speaker fields for external speakers
            if (!Schema::hasColumn('aidia_talks', 'speaker_name')) {
                $table->string('speaker_name')->after('description');
            }
            
            if (!Schema::hasColumn('aidia_talks', 'speaker_title')) {
                $table->string('speaker_title')->nullable()->after('speaker_name');
            }
            
            if (!Schema::hasColumn('aidia_talks', 'speaker_company')) {
                $table->string('speaker_company')->nullable()->after('speaker_title');
            }
            
            if (!Schema::hasColumn('aidia_talks', 'speaker_image')) {
                $table->string('speaker_image')->nullable()->after('speaker_company');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aidia_talks', function (Blueprint $table) {
            // Remove the new speaker fields
            $table->dropColumn(['speaker_name', 'speaker_title', 'speaker_company', 'speaker_image']);
            
            // Add back speaker_id (but don't create the foreign key constraint)
            $table->unsignedBigInteger('speaker_id')->nullable()->after('description');
        });
    }
};
