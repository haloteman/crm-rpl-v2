<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // expected_deadline berisi usulan customer sampai Owner mencatat tenggat hasil kesepakatan
            $table->date('requested_deadline')->nullable()->after('expected_deadline');
            $table->timestamp('deadline_agreed_at')->nullable()->after('requested_deadline');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['requested_deadline', 'deadline_agreed_at']);
        });
    }
};
