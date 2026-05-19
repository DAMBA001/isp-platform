<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fault_detections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id');
            $table->unsignedBigInteger('scan_result_id');
            $table->unsignedBigInteger('chain_id')->nullable();
            // fault_type: gateway_offline, single_ap_missing, chain_break,
            //             all_aps_missing, flapping, unknown
            $table->string('fault_type');
            // severity: info, warning, critical
            $table->string('severity');
            // The last AP that WAS online before the break
            $table->unsignedBigInteger('last_working_ap_id')->nullable();
            // The first AP that was NOT seen in the scan
            $table->unsignedBigInteger('first_missing_ap_id')->nullable();
            // JSON array of access_point ids that are downstream and affected
            $table->json('affected_ap_ids_json')->nullable();
            // What the technician should check first — plain language
            $table->text('suggested_action')->nullable();
            // confidence_score: 0-100 how certain RouterWatch is about this fault
            $table->unsignedTinyInteger('confidence_score')->default(0);
            // status: open, resolved, false_alarm
            $table->string('status')->default('open');
            $table->timestamps();
            $table->index('scan_result_id');
            $table->index(['account_id', 'status']);
            $table->index('fault_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fault_detections');
    }
};
