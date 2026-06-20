<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mikrotik_devices', function (Blueprint $table) {
            $table->boolean('monitoring_enabled')->default(false)->after('last_scan_at')->index();
            $table->unsignedInteger('scan_interval_minutes')->default(60)->after('monitoring_enabled');
            $table->timestamp('last_scheduled_scan_at')->nullable()->after('scan_interval_minutes');
            $table->timestamp('next_scheduled_scan_at')->nullable()->after('last_scheduled_scan_at')->index();
        });
    }

    public function down(): void
    {
        Schema::table('mikrotik_devices', function (Blueprint $table) {
            $table->dropColumn([
                'monitoring_enabled',
                'scan_interval_minutes',
                'last_scheduled_scan_at',
                'next_scheduled_scan_at',
            ]);
        });
    }
};
