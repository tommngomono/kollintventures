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
        Schema::table('documents', function (Blueprint $table) {
            $table->string('current_version_path')->nullable()->after('final_signed_path');
            $table->unsignedBigInteger('last_uploaded_by')->nullable()->after('current_version_path');
            $table->text('last_upload_description')->nullable()->after('last_uploaded_by');
            $table->text('admin_feedback')->nullable()->after('last_upload_description');
            $table->timestamp('feedback_sent_at')->nullable()->after('admin_feedback');
            
            $table->foreign('last_uploaded_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['last_uploaded_by']);
            $table->dropColumn([
                'current_version_path',
                'last_uploaded_by',
                'last_upload_description',
                'admin_feedback',
                'feedback_sent_at'
            ]);
        });
    }
};
