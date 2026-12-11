<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // batas skor disimpan dari skor 5 ke skor 2, sisanya skor 1
        Schema::create('rfm_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('evaluation_months');
            $table->json('recency_limits');
            $table->json('frequency_limits');
            $table->json('monetary_limits');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        // contoh awal dari dokumen, menunggu konfirmasi client dan bisa diubah Owner
        DB::table('rfm_settings')->insert([
            'evaluation_months' => 12,
            'recency_limits' => json_encode([30, 60, 120, 240]),
            'frequency_limits' => json_encode([6, 4, 3, 2]),
            'monetary_limits' => json_encode([10000000, 6000000, 3000000, 1000000]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('customer_rfm_scores', function (Blueprint $table) {
            $table->foreignId('customer_id')->primary()->constrained('users');
            $table->date('last_order_at');
            $table->unsignedInteger('frequency');
            $table->decimal('monetary', 14, 2);
            $table->unsignedTinyInteger('r_score');
            $table->unsignedTinyInteger('f_score');
            $table->unsignedTinyInteger('m_score');
            $table->string('segment', 30);
            $table->timestamp('calculated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_rfm_scores');
        Schema::dropIfExists('rfm_settings');
    }
};
