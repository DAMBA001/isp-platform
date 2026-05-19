<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->foreignId('site_id')
                ->constrained('sites')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('mikrotik_device_id');
            // name examples: "Chain A - Main Road", "Chain B - Market Side"
            $table->string('name');
            $table->text('description')->nullable();
            // sort_order for displaying chains in a consistent order
            $table->unsignedSmallInteger('sort_order')->default(0);
            // status values: active, inactive
            $table->string('status')->default('active');
            $table->timestamps();
            $table->index(['account_id', 'site_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chains');
    }
};
