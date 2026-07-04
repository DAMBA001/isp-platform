<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fault_alert_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('mikrotik_device_id')->nullable()->constrained('mikrotik_devices')->nullOnDelete();
            $table->foreignId('network_fault_event_id')->constrained('network_fault_events')->cascadeOnDelete();
            $table->foreignId('fault_notification_rule_id')->nullable()->constrained('fault_notification_rules')->nullOnDelete();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->string('delivery_type')->default('fault_open')->index();
            $table->string('status')->default('pending')->index();
            $table->string('channel')->index();
            $table->string('severity')->index();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('recipient')->nullable();
            $table->string('suppression_reason')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->json('metadata_json')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'site_id', 'status']);
            $table->index(['network_fault_event_id', 'channel', 'status'], 'fault_alert_event_channel_status_index');
            $table->index(['fault_notification_rule_id', 'channel', 'sent_at'], 'fault_alert_rule_channel_sent_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fault_alert_deliveries');
    }
};
