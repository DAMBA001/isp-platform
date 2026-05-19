<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mikrotik_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnDelete();
            $table->foreignId('site_id')
                ->constrained('sites')
                ->cascadeOnDelete();
            $table->string('name');
            // host = IP address or hostname of the MikroTik, e.g. 192.168.88.1
            $table->string('host');
            $table->unsignedSmallInteger('ssh_port')->default(22);
            $table->string('username');
            // IMPORTANT: password must be encrypted using Laravel's encrypt() helper
            // NEVER store plain text passwords here
            $table->text('encrypted_password')->nullable();
            // connection_type values: ssh, routeros_api, mini_agent, full_agent
            $table->string('connection_type')->default('ssh');
            $table->string('routeros_version')->nullable();
            $table->string('board_name')->nullable();
            $table->string('router_identity')->nullable();
            // gateway_mac = the MAC address that uniquely identifies this MikroTik
            $table->string('gateway_mac')->nullable()->index();
            // status values: pending, online, offline, blocked_free_scan_used, subscription_required
            $table->string('status')->default('pending')->index();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('last_scan_at')->nullable();
            $table->timestamps();
            $table->index(['account_id', 'site_id']);
            $table->index(['connection_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_devices');
    }
};
