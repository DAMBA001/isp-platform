<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mikrotik_push_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('mikrotik_device_id')->constrained('mikrotik_devices')->cascadeOnDelete();
            $table->json('payload_json');
            $table->string('identity')->nullable();
            $table->string('routeros_version')->nullable();
            $table->string('model')->nullable();
            $table->unsignedTinyInteger('cpu_load')->nullable();
            $table->unsignedBigInteger('free_memory')->nullable();
            $table->unsignedBigInteger('total_memory')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->string('source_ip')->nullable();
            $table->timestamp('received_at')->index();
            $table->timestamp('processed_at')->nullable();
            $table->string('status')->default('received')->index();
            $table->unsignedInteger('observations_touched')->default(0);
            $table->string('error_message')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'site_id']);
            $table->index(['mikrotik_device_id', 'received_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_push_snapshots');
    }
};
