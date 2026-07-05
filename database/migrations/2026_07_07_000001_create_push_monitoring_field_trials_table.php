<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_monitoring_field_trials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('mikrotik_device_id')->constrained('mikrotik_devices')->cascadeOnDelete();
            $table->string('status')->default('planned')->index();
            $table->string('public_app_url')->nullable();
            $table->string('endpoint_url')->nullable();
            $table->unsignedSmallInteger('planned_interval_minutes')->nullable();
            $table->string('script_mode')->nullable();
            $table->timestamp('preflight_passed_at')->nullable();
            $table->timestamp('heartbeat_verified_at')->nullable();
            $table->timestamp('full_snapshot_verified_at')->nullable();
            $table->timestamp('rolled_back_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('last_snapshot_id')->nullable()->constrained('mikrotik_push_snapshots')->nullOnDelete();
            $table->text('last_error')->nullable();
            $table->text('notes')->nullable();
            $table->json('checklist_json')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'site_id']);
            $table->index(['mikrotik_device_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_monitoring_field_trials');
    }
};
