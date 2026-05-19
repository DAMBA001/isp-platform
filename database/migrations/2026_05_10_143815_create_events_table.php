<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id')->nullable();
            // event_type: ap_missing, ap_recovered, chain_break, gateway_offline,
            //             gateway_recovered, high_cpu, high_memory, free_scan_blocked
            $table->string('event_type');
            // severity: info, warning, critical
            $table->string('severity');
            // Short title for the dashboard event list
            $table->string('title');
            // Full description of what happened
            $table->text('message');
            // Optional: link this event to a specific model
            // e.g. related_type = "AccessPoint", related_id = 42
            $table->string('related_type')->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamps();
            $table->index(['account_id', 'event_type']);
            $table->index(['account_id', 'severity']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
