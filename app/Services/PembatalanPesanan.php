<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class PembatalanPesanan
{
    // menutup pesanan beserta proyeknya. Pembayaran yang sudah masuk tetap valid (hangus, ikut bagi hasil)
    public static function jalankan(Order $order, string $jenis, string $status, ?int $alasanId, string $catatan, ?int $olehId = null): void
    {
        DB::transaction(function () use ($order, $jenis, $status, $alasanId, $catatan, $olehId) {
            $order->closure()->create([
                'closure_type' => $jenis,
                'reason_id' => $alasanId,
                'reason_note' => $catatan,
                'closed_by' => $olehId,
                'closed_at' => now(),
            ]);

            $order->ubahStatus($status);

            if ($order->project && ! $order->project->status->is_final) {
                $order->project->ubahStatus('dibatalkan');
            }
        });
    }
}
