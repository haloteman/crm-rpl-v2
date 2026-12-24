<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;

class Termin
{
    // jarak hari dari penetapan harga ke tenggat => [persen, ditagih saat progres]
    public static function skema($tenggat): array
    {
        $hari = (int) now()->startOfDay()->diffInDays(Carbon::parse($tenggat)->startOfDay(), false);

        if ($hari <= 5) {
            return [[50, 0], [50, 100]];
        }

        if ($hari <= 30) {
            return [[30, 0], [40, 50], [30, 100]];
        }

        return [[25, 0], [25, 35], [25, 70], [25, 100]];
    }

    // lama waktu bayar (hari) sejak WhatsApp tagihan terkirim
    public static function tempo(Order $order): int
    {
        return count($order->termins) == 2 ? 1 : 2;
    }

    // membuat ulang jadwal termin, dipakai saat harga ditetapkan atau diubah (belum ada pembayaran)
    public static function buat(Order $order, $harga): array
    {
        $order->termins()->delete();

        $skema = self::skema($order->expected_deadline);
        $sisa = (float) $harga;
        $hasil = [];

        foreach ($skema as $i => [$persen, $progres]) {
            // termin terakhir menampung selisih pembulatan
            $nominal = $i == count($skema) - 1 ? $sisa : floor($harga * $persen / 100);
            $sisa -= $nominal;

            $hasil[] = $order->termins()->create([
                'urutan' => $i + 1,
                'percent' => $persen,
                'amount' => $nominal,
                'trigger_progress' => $progres,
                'billed_at' => $progres == 0 ? now() : null,
            ]);
        }

        $order->unsetRelation('termins');

        return $hasil;
    }

    // menagih termin yang batas progresnya sudah tercapai
    public static function tagihkan(Order $order, int $progres): void
    {
        $order->termins()->whereNull('billed_at')->where('trigger_progress', '<=', $progres)->update(['billed_at' => now()]);
        $order->unsetRelation('termins');
    }
}
