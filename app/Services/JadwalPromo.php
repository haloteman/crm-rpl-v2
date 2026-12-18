<?php

namespace App\Services;

use App\Jobs\KirimPromoWa;
use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;

class JadwalPromo
{
    // template yang waktunya sudah tiba
    public static function jatuhTempo()
    {
        return PromoTemplate::whereNotNull('segment')->whereNotNull('scheduled_at')
            ->whereNull('dispatched_at')->where('scheduled_at', '<=', now())->get();
    }

    // mengulang pesan yang gagal setelah penyebabnya diperbaiki (token, device, dan sebagainya)
    public static function ulangiGagal(PromoTemplate $template)
    {
        $gagal = PromoSend::where('template_id', $template->id)->where('status', 'gagal')->get();
        $jeda = max(1, (int) config('services.wa.jeda'));

        foreach ($gagal as $i => $kirim) {
            $kirim->update(['status' => 'antre', 'error' => null, 'queued_at' => now()]);
            KirimPromoWa::dispatch($kirim->id)->delay(now()->addSeconds($i * $jeda + random_int(0, (int) ceil($jeda / 2))));
        }

        return $gagal->count();
    }

    // antrekan pesan ke seluruh pelanggan segmen saat ini, satu per satu dengan jeda. Mengembalikan jumlah pesan
    public static function antrekan(PromoTemplate $template)
    {
        // hanya satu proses yang boleh memulai template ini
        if (! PromoTemplate::whereKey($template->id)->whereNull('dispatched_at')->update(['dispatched_at' => now()])) {
            return 0;
        }

        $sudah = PromoSend::where('template_id', $template->id)->whereIn('status', ['antre', 'terkirim'])->pluck('customer_id');

        $penerima = CustomerRfmScore::with('customer.customerProfile')
            ->where('segment', $template->segment)
            ->whereNotIn('customer_id', $sudah)
            ->get()
            ->filter(fn ($skor) => WaLinkBuilder::nomorValid($skor->customer->customerProfile?->phone))
            ->values();

        $jeda = max(1, (int) config('services.wa.jeda'));

        foreach ($penerima as $i => $skor) {
            $kirim = PromoSend::create([
                'customer_id' => $skor->customer_id,
                'template_id' => $template->id,
                'segment' => $skor->segment,
                'channel' => 'otomatis',
                'status' => 'antre',
                'queued_at' => now(),
            ]);

            // jeda acak supaya tidak terlihat seperti robot dan lebih aman dari pemblokiran
            KirimPromoWa::dispatch($kirim->id)->delay(now()->addSeconds($i * $jeda + random_int(0, (int) ceil($jeda / 2))));
        }

        return $penerima->count();
    }
}
