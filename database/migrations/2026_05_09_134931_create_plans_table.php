<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // slug examples: starter, growth, pro_isp
            $table->string('slug')->unique();
            $table->unsignedInteger('monthly_price')->default(0);
            $table->string('currency')->default('UGX');
            $table->unsignedInteger('max_sites')->default(1);
            $table->unsignedInteger('max_mikrotiks')->default(1);
            $table->unsignedInteger('max_aps')->default(20);
            $table->boolean('supports_continuous_monitoring')->default(false);
            $table->boolean('supports_alerts')->default(false);
            $table->boolean('supports_reports')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
