<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('account_id')
                ->nullable()
                ->after('id')
                ->constrained('accounts')
                ->nullOnDelete();
            $table->string('phone')->nullable()->after('account_id');
            $table->string('role')->default('owner')->after('phone');
            // role values: owner, admin, technician, viewer
            $table->timestamp('last_login_at')->nullable()->after('role');

            // Composite index for fast lookup by account and role
            $table->index(['account_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
            $table->dropIndex(['account_id', 'role']);
            $table->dropColumn(['account_id', 'phone', 'role', 'last_login_at']);
        });
    }
};
