<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mikrotik_devices', function (Blueprint $table) {
            $table->text('push_token_hash')->nullable()->after('next_scheduled_scan_at');
            $table->timestamp('push_token_last_rotated_at')->nullable()->after('push_token_hash');
            $table->timestamp('last_push_seen_at')->nullable()->after('push_token_last_rotated_at');
            $table->string('last_push_ip')->nullable()->after('last_push_seen_at');
            $table->boolean('push_enabled')->default(false)->after('last_push_ip')->index();
        });
    }

    public function down(): void
    {
        Schema::table('mikrotik_devices', function (Blueprint $table) {
            $table->dropColumn([
                'push_token_hash',
                'push_token_last_rotated_at',
                'last_push_seen_at',
                'last_push_ip',
                'push_enabled',
            ]);
        });
    }
};
