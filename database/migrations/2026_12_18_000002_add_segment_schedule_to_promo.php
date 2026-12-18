<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // dicek dulu supaya aman dijalankan di database yang kolomnya sudah ada
        if (! Schema::hasColumn('promo_templates', 'segment')) {
            Schema::table('promo_templates', function (Blueprint $table) {
                // template lama belum punya segmen, Admin diminta mengisinya saat mengubah
                $table->string('segment', 30)->nullable();
                $table->string('event_name', 100)->nullable();
                $table->dateTime('scheduled_at')->nullable();
                $table->dateTime('dispatched_at')->nullable();
            });
        }

        if (! Schema::hasColumn('promo_sends', 'status')) {
            Schema::table('promo_sends', function (Blueprint $table) {
                // pengiriman otomatis tidak punya pengirim manusia dan baru punya waktu kirim setelah terkirim
                $table->foreignId('sent_by')->nullable()->change();
                $table->timestamp('sent_at')->nullable()->change();
                $table->string('channel', 20)->default('manual');
                $table->string('status', 20)->default('terkirim');
                $table->timestamp('queued_at')->nullable();
                $table->text('error')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('promo_sends', 'status')) {
            Schema::table('promo_sends', fn (Blueprint $table) => $table->dropColumn(['channel', 'status', 'queued_at', 'error']));
        }

        if (Schema::hasColumn('promo_templates', 'segment')) {
            Schema::table('promo_templates', fn (Blueprint $table) => $table->dropColumn(['segment', 'event_name', 'scheduled_at', 'dispatched_at']));
        }
    }
};
