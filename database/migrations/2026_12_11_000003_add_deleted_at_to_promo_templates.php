<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // template yang dihapus tetap disimpan supaya riwayat promo tidak hilang
    public function up(): void
    {
        Schema::table('promo_templates', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('promo_templates', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
