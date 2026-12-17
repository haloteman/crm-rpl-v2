<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // fitur kas operasional dihapus, kolom persentasenya ikut dibuang
    public function up(): void
    {
        Schema::table('profit_share_schemes', function (Blueprint $table) {
            $table->dropColumn('operating_cash_percent');
        });
    }

    public function down(): void
    {
        Schema::table('profit_share_schemes', function (Blueprint $table) {
            $table->decimal('operating_cash_percent', 5, 2)->nullable();
        });
    }
};
