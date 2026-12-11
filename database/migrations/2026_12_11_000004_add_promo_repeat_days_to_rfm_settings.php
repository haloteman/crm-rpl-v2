<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // batas hari untuk peringatan promo yang sama dikirim ulang ke pelanggan
    public function up(): void
    {
        Schema::table('rfm_settings', function (Blueprint $table) {
            $table->unsignedSmallInteger('promo_repeat_days')->default(30)->after('monetary_limits');
        });
    }

    public function down(): void
    {
        Schema::table('rfm_settings', function (Blueprint $table) {
            $table->dropColumn('promo_repeat_days');
        });
    }
};
