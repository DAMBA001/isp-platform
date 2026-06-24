<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detected_devices', function (Blueprint $table) {
            $table->json('detection_reasons')->nullable()->after('device_category');
            $table->json('detection_warnings')->nullable()->after('detection_reasons');
        });
    }

    public function down(): void
    {
        Schema::table('detected_devices', function (Blueprint $table) {
            $table->dropColumn(['detection_reasons', 'detection_warnings']);
        });
    }
};
