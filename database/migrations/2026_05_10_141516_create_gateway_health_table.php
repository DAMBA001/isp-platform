<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gateway_health', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id');
            $table->unsignedBigInteger('scan_result_id');
            // status values: online, offline, unreachable
            $table->string('status');
            $table->unsignedTinyInteger('cpu_usage_percent')->nullable();
            // memory in bytes from RouterOS /system resource print
            $table->unsignedBigInteger('memory_total')->nullable();
            $table->unsignedBigInteger('memory_free')->nullable();
            $table->unsignedTinyInteger('memory_used_percent')->nullable();
            // uptime as string, e.g. "5d12h30m" — RouterOS format
            $table->string('uptime')->nullable();
            $table->string('routeros_version')->nullable();
            $table->string('board_name')->nullable();
            $table->string('router_identity')->nullable();
            $table->unsignedSmallInteger('dhcp_lease_count')->nullable();
            $table->unsignedSmallInteger('arp_count')->nullable();
            $table->unsignedSmallInteger('interface_count')->nullable();
            $table->timestamps();
            $table->index('scan_result_id');
            $table->index('mikrotik_device_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gateway_health');
    }
};
