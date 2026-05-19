<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_results', function (Blueprint $table) {
            $table->id();
            // No foreign key constraints here — if account/site/device deleted,
            // we keep historical scan records for audit purposes
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id');
            // scan_type: free_scan, manual_scan, scheduled_scan, mini_agent_report, full_agent_report
            $table->string('scan_type');
            // scan_status: success, failed, partial, blocked
            $table->string('scan_status');
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            // duration in milliseconds — useful for performance monitoring
            $table->unsignedInteger('duration_ms')->nullable();
            // Full raw JSON from Python scanner stored here for debugging
            $table->json('raw_summary_json')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->index('account_id');
            $table->index('mikrotik_device_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_results');
    }
};
