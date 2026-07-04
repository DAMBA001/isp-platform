<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mikrotik_pull_monitoring_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('mikrotik_device_id')->constrained('mikrotik_devices')->cascadeOnDelete();
            $table->foreignId('scan_result_id')->nullable()->constrained('scan_results')->nullOnDelete();
            $table->string('status')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->string('error_code')->nullable();
            $table->text('error_message')->nullable();
            $table->string('scanner_mode')->nullable();
            $table->unsignedInteger('detected_device_count')->nullable();
            $table->unsignedInteger('ap_candidate_count')->nullable();
            $table->string('gateway_health_status')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'site_id']);
            $table->index(['mikrotik_device_id', 'started_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_pull_monitoring_runs');
    }
};
