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
        Schema::table('applications', function (Blueprint $table) {
            // Indexes for performance optimization
            $table->index(['user_id'], 'applications_user_id_index');
            $table->index(['grant_id'], 'applications_grant_id_index');
            $table->index(['status'], 'applications_status_index');
            $table->index(['submitted_at'], 'applications_submitted_at_index');
            $table->index(['status', 'submitted_at'], 'applications_status_submitted_index');
            $table->index(['progress'], 'applications_progress_index');
            
            // Composite indexes for common queries
            $table->index(['user_id', 'status'], 'applications_user_status_index');
            $table->index(['grant_id', 'status'], 'applications_grant_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropIndex('applications_user_id_index');
            $table->dropIndex('applications_grant_id_index');
            $table->dropIndex('applications_status_index');
            $table->dropIndex('applications_submitted_at_index');
            $table->dropIndex('applications_status_submitted_index');
            $table->dropIndex('applications_progress_index');
            $table->dropIndex('applications_user_status_index');
            $table->dropIndex('applications_grant_status_index');
        });
    }
};
