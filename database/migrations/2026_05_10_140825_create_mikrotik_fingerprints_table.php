<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mikrotik_fingerprints', function (Blueprint $table) {
            $table->id();
            // gateway_mac is the primary fingerprint — must be unique globally
            $table->string('gateway_mac')->unique();
            $table->string('fingerprint_hash')->nullable()->index();
            $table->string('router_identity')->nullable();
            $table->string('board_name')->nullable();
            $table->string('routeros_version')->nullable();
            // JSON arrays of MAC addresses for secondary matching
            $table->json('interface_macs_json')->nullable();
            $table->json('ap_mac_snapshot_json')->nullable();
            // Track which account first used this MikroTik
            $table->foreignId('first_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();
            $table->foreignId('first_site_id')
                ->nullable()
                ->constrained('sites')
                ->nullOnDelete();
            $table->foreignId('first_mikrotik_device_id')
                ->nullable()
                ->constrained('mikrotik_devices')
                ->nullOnDelete();
            // THE KEY ANTI-ABUSE FLAG
            $table->boolean('free_scan_used')->default(false);
            $table->timestamp('free_scan_used_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            // status values: active, flagged, blocked
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->index(['free_scan_used', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_fingerprints');
    }
};
