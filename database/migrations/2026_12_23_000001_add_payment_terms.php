<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_termins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->unsignedTinyInteger('urutan');
            $table->unsignedTinyInteger('percent');
            $table->decimal('amount', 15, 2);
            $table->unsignedTinyInteger('trigger_progress');
            $table->timestamp('billed_at')->nullable();
            $table->timestamp('notified_at')->nullable();
            // kosong selama WhatsApp tagihan belum berhasil terkirim, supaya tidak dibatalkan diam-diam
            $table->date('due_date')->nullable();
            $table->timestamp('h1_sent_at')->nullable();
            $table->timestamp('h0_sent_at')->nullable();
            $table->timestamp('tried_at')->nullable();
            $table->string('error', 500)->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'urutan']);
        });

        // pembatalan otomatis oleh sistem tidak punya pelaku
        Schema::table('order_closures', function (Blueprint $table) {
            $table->unsignedBigInteger('closed_by')->nullable()->change();
        });

        // database yang sudah terisi: sesuaikan master status (database baru diisi oleh seeder)
        if (! DB::table('status_definitions')->exists()) {
            return;
        }

        foreach (['order' => ['dp_diterima', 'dikerjakan', 'revisi'], 'project' => ['menunggu_penugasan', 'dikerjakan', 'revisi']] as $scope => $kode) {
            foreach (DB::table('status_definitions')->where('scope', $scope)->whereIn('code', $kode)->get() as $s) {
                $berikutnya = array_values(array_unique([...json_decode($s->allowed_next ?: '[]', true), 'dibatalkan']));
                DB::table('status_definitions')->where('id', $s->id)->update(['allowed_next' => json_encode($berikutnya)]);
            }
        }

        DB::table('status_definitions')->updateOrInsert(['scope' => 'project', 'code' => 'dibatalkan'], [
            'label' => 'Dibatalkan', 'customer_label' => 'Dibatalkan', 'sort_order' => 5, 'allowed_next' => '[]',
            'is_final' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('status_definitions')->where('scope', 'order')->where('code', 'menunggu_dp')
            ->update(['label' => 'Menunggu Termin 1', 'customer_label' => 'Menunggu Pembayaran Termin 1']);
        DB::table('status_definitions')->where('scope', 'order')->where('code', 'dp_diterima')
            ->update(['label' => 'Termin 1 Diterima', 'customer_label' => 'Termin 1 Diterima']);

        DB::table('closure_reasons')->updateOrInsert(['closure_type' => 'cancelled', 'code' => 'tidak_bayar_termin'], [
            'label' => 'Termin tidak dibayar', 'sort_order' => 6, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('order_termins');
    }
};
