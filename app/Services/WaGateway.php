<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WaGateway
{
    // mengirim satu pesan, melempar RuntimeException kalau gagal supaya job bisa mencoba lagi
    public static function kirim($nomor, $pesan)
    {
        $driver = config('services.wa.driver');

        if ($driver == 'fonnte') {
            return self::fonnte($nomor, $pesan);
        }

        // mode simulasi untuk pengembangan dan demo
        Log::info('[WA simulasi] ke '.$nomor.': '.$pesan);
    }

    private static function fonnte($nomor, $pesan)
    {
        if (! config('services.wa.token')) {
            throw new RuntimeException('WA_TOKEN belum diisi di file .env');
        }

        $data = ['target' => ltrim(WaLinkBuilder::toInternational($nomor), '+'), 'message' => $pesan, 'countryCode' => '62'];

        $balasan = Http::withHeaders(['Authorization' => config('services.wa.token')])
            ->asForm()->timeout(30)->post('https://api.fonnte.com/send', $data);

        // Fonnte membalas HTTP 200 walau gagal, alasannya ada di isi JSON
        if (! $balasan->successful() || $balasan->json('status') !== true) {
            throw new RuntimeException($balasan->json('reason') ?? 'Gateway WhatsApp menolak pesan (HTTP '.$balasan->status().')');
        }
    }
}
