<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chain_nodes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('site_id');
            $table->foreignId('chain_id')
                ->constrained('chains')
                ->cascadeOnDelete();
            $table->foreignId('access_point_id')
                ->constrained('access_points')
                ->cascadeOnDelete();
            // position: 1 = closest to MikroTik, higher = further away
            $table->unsignedSmallInteger('position');
            // parent_node_id: for branch support — AP branching off another AP's port
            $table->unsignedBigInteger('parent_node_id')->nullable();
            $table->timestamps();
            $table->index('chain_id');
            $table->index('access_point_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chain_nodes');
    }
};
