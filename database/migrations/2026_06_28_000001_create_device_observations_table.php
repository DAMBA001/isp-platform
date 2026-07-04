<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_observations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id');
            $table->unsignedBigInteger('scan_result_id')->nullable();
            $table->string('mac_address', 17);
            $table->string('ip_address')->nullable();
            $table->string('hostname')->nullable();
            $table->string('vendor')->nullable();
            $table->string('bridge_interface')->nullable();
            $table->string('device_category')->nullable();
            $table->unsignedTinyInteger('confidence_score')->nullable();
            $table->string('confidence_band')->nullable();
            $table->json('evidence_json')->nullable();
            $table->json('reasons_json')->nullable();
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->unsignedInteger('seen_count')->default(0);
            $table->unsignedInteger('missed_count')->nullable();
            $table->string('source')->default('scan_result');
            $table->timestamps();

            $table->unique(['account_id', 'site_id', 'mikrotik_device_id', 'mac_address'], 'device_observations_gateway_mac_unique');
            $table->index(['scan_result_id', 'mac_address']);
            $table->index(['account_id', 'site_id']);
            $table->index('confidence_band');
            $table->index('device_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_observations');
    }
};
