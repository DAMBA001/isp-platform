<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_points', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('mikrotik_device_id');
            // Human name for the AP — e.g. "TP-Link Kiwanga Market Entrance"
            $table->string('name');
            $table->string('mac_address', 17);
            $table->string('vendor')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            // status values: online, missing, offline, flapping, unknown, replaced
            $table->string('status')->default('unknown');
            // confirmed = user said "yes, this is an AP"
            $table->boolean('confirmed')->default(true);
            $table->boolean('manually_added')->default(false);
            // AP Replacement workflow — points to the new AP that replaced this one
            $table->unsignedBigInteger('replaced_by_ap_id')->nullable();
            // old_mac_address = the previous MAC before replacement
            $table->string('old_mac_address', 17)->nullable();
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
            // Same MAC cannot exist twice in the same site
            $table->unique(['site_id', 'mac_address']);
            $table->index(['account_id', 'site_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_points');
    }
};
