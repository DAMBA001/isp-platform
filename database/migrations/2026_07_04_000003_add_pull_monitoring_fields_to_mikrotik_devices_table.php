<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mikrotik_devices', function (Blueprint $table) {
            $table->boolean('pull_monitoring_enabled')->default(false)->after('push_enabled')->index();
            $table->unsignedInteger('pull_monitoring_interval_minutes')->nullable()->after('pull_monitoring_enabled');
            $table->timestamp('pull_monitoring_last_run_at')->nullable()->after('pull_monitoring_interval_minutes');
            $table->timestamp('pull_monitoring_next_run_at')->nullable()->after('pull_monitoring_last_run_at')->index();
            $table->string('pull_monitoring_last_status')->nullable()->after('pull_monitoring_next_run_at');
            $table->text('pull_monitoring_last_error')->nullable()->after('pull_monitoring_last_status');
            $table->unsignedInteger('pull_monitoring_consecutive_failures')->default(0)->after('pull_monitoring_last_error');
        });
    }

    public function down(): void
    {
        Schema::table('mikrotik_devices', function (Blueprint $table) {
            $table->dropColumn([
                'pull_monitoring_enabled',
                'pull_monitoring_interval_minutes',
                'pull_monitoring_last_run_at',
                'pull_monitoring_next_run_at',
                'pull_monitoring_last_status',
                'pull_monitoring_last_error',
                'pull_monitoring_consecutive_failures',
            ]);
        });
    }
};
