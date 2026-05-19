<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detected_devices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id');
            $table->unsignedBigInteger('scan_result_id');
            // mac_address normalized to uppercase with colons: AA:BB:CC:11:22:33
            $table->string('mac_address', 17);
            // vendor from OUI lookup, e.g. "TP-Link", "Tenda", "Apple"
            $table->string('vendor')->nullable();
            // Which tables this MAC appeared in during the scan
            $table->boolean('source_bridge')->default(false);
            $table->boolean('source_dhcp')->default(false);
            $table->boolean('source_arp')->default(false);
            $table->string('dhcp_ip')->nullable();
            $table->string('dhcp_hostname')->nullable();
            $table->string('arp_ip')->nullable();
            // 0-100 score: 80+ = likely_ap, 50-79 = possible_ap, below 50 = client_unknown
            $table->unsignedTinyInteger('confidence_score')->default(0);
            // device_category values: likely_ap, possible_ap, client_unknown, gateway, ignored
            $table->string('device_category');
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->boolean('ignored')->default(false);
            $table->timestamps();
            // A MAC can only appear once per scan
            $table->unique(['scan_result_id', 'mac_address']);
            $table->index('scan_result_id');
            $table->index('device_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detected_devices');
    }
};
