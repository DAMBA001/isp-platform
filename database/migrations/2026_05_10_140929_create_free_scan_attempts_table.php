<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('free_scan_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnDelete();
            $table->foreignId('site_id')
                ->nullable()
                ->constrained('sites')
                ->nullOnDelete();
            $table->foreignId('mikrotik_device_id')
                ->nullable()
                ->constrained('mikrotik_devices')
                ->nullOnDelete();
            $table->foreignId('mikrotik_fingerprint_id')
                ->nullable()
                ->constrained('mikrotik_fingerprints')
                ->nullOnDelete();
            $table->string('gateway_mac')->nullable()->index();
            $table->string('fingerprint_hash')->nullable()->index();
            // allowed = true means the scan ran; false means it was blocked
            $table->boolean('allowed')->default(false)->index();
            // block_reason values: free_scan_already_used, fingerprint_soft_match,
            //                      subscription_required, connection_failed
            $table->string('block_reason')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('scan_summary_json')->nullable();
            $table->timestamps();
            $table->index(['account_id', 'allowed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('free_scan_attempts');
    }
};
