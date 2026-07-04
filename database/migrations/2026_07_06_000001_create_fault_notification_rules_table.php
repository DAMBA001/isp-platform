<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fault_notification_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->cascadeOnDelete();
            $table->foreignId('mikrotik_device_id')->nullable()->constrained('mikrotik_devices')->cascadeOnDelete();
            $table->string('name');
            $table->boolean('enabled')->default(true)->index();
            $table->string('min_severity')->default('medium')->index();
            $table->json('scopes_json')->nullable();
            $table->json('channels_json')->nullable();
            $table->unsignedInteger('cooldown_minutes')->default(30);
            $table->boolean('notify_resolved')->default(true);
            $table->json('recipients_json')->nullable();
            $table->timestamp('last_triggered_at')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'site_id']);
            $table->index(['mikrotik_device_id', 'enabled']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fault_notification_rules');
    }
};
