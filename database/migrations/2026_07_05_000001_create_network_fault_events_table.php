<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('network_fault_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('mikrotik_device_id')->nullable()->constrained('mikrotik_devices')->nullOnDelete();
            $table->foreignId('scan_result_id')->nullable()->constrained('scan_results')->nullOnDelete();
            $table->foreignId('mikrotik_push_snapshot_id')->nullable()->constrained('mikrotik_push_snapshots')->nullOnDelete();
            $table->foreignId('mikrotik_pull_monitoring_run_id')->nullable()->constrained('mikrotik_pull_monitoring_runs')->nullOnDelete();
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('status')->default('open')->index();
            $table->string('severity')->default('info')->index();
            $table->string('fault_type')->nullable()->index();
            $table->string('suspected_scope')->nullable()->index();
            $table->string('suspected_interface')->nullable()->index();
            $table->string('suspected_device_mac', 17)->nullable()->index();
            $table->string('suspected_device_hostname')->nullable();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->text('recommendation')->nullable();
            $table->json('evidence_json')->nullable();
            $table->unsignedInteger('affected_observation_count')->default(0);
            $table->unsignedInteger('affected_high_confidence_count')->default(0);
            $table->unsignedInteger('affected_medium_confidence_count')->default(0);
            $table->timestamp('first_detected_at')->nullable();
            $table->timestamp('last_detected_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'site_id', 'status']);
            $table->index(['mikrotik_device_id', 'status']);
            $table->index(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('network_fault_events');
    }
};
