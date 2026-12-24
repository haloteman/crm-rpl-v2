<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderTermin;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Throwable;

class PengingatTermin
{
    // dipanggil langsung saat termin ditagih (harga ditetapkan atau progres tercapai), jam berapa pun
    public static function kirimTagihan(Order $order): void
    {
        $order->load('termins', 'payments', 'project');

        foreach ($order->termins->whereNotNull('billed_at')->whereNull('notified_at') as $termin) {
            $termin->setRelation('order', $order);

            if (! $termin->lunas()) {
                self::kirim($order, $termin, 'tagihan');
            }
        }
    }

    // $jenis: tagihan, h1, atau h0
    public static function kirim(Order $order, OrderTermin $termin, string $jenis): void
    {
        $kolom = ['tagihan' => 'notified_at', 'h1' => 'h1_sent_at', 'h0' => 'h0_sent_at'][$jenis];

        // kunci supaya halaman web dan penjadwal tidak mengirim pesan yang sama dua kali
        Cache::lock('wa-termin-'.$termin->id, 60)->get(function () use ($order, $termin, $jenis, $kolom) {
            if (OrderTermin::whereKey($termin->id)->value($kolom)) {
                return;
            }

            $jatuhTempo = $termin->due_date ?? today()->addDays(Termin::tempo($order));

            try {
                WaGateway::kirim($order->contact_phone, self::pesan($order, $termin, $jenis, $jatuhTempo));
            } catch (Throwable $e) {
                $termin->update(['tried_at' => now(), 'error' => mb_substr($e->getMessage(), 0, 500)]);

                return;
            }

            $termin->update([$kolom => now(), 'due_date' => $jatuhTempo, 'tried_at' => now(), 'error' => null]);
        });
    }

    public static function kirimPembatalan(Order $order, OrderTermin $termin): void
    {
        $pesan = "Halo Kak *{$order->contact_name}* \u{1F64F}\n\n"
            ."Dengan berat hati kami sampaikan bahwa pesanan *{$order->order_code}* ({$order->title}) telah *dibatalkan* "
            ."karena pembayaran termin {$termin->urutan} belum kami terima sampai jatuh tempo.\n\n"
            ."Sesuai peraturan perusahaan, pembayaran yang sudah masuk tidak dapat dikembalikan.\n\n"
            .self::kontak("Bila menurut Kakak ada kekeliruan, silakan hubungi admin kami")
            ."Terima kasih sudah mempercayakan kebutuhan desain kepada kami.\n\n*PT Media Creative*";

        try {
            WaGateway::kirim($order->contact_phone, $pesan);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private static function pesan(Order $order, OrderTermin $termin, string $jenis, $jatuhTempo): string
    {
        $progres = $order->project?->progress_percentage ?? 0;
        $total = $order->termins->count();

        $pembuka = match (true) {
            $jenis === 'h1' => "\u{23F0} *Pengingat ramah*\nBesok adalah batas pembayaran *termin {$termin->urutan}* pesanan Kakak.",
            $jenis === 'h0' => "\u{2757} *Hari ini batas terakhir*\nMohon selesaikan pembayaran *termin {$termin->urutan}* hari ini ya, Kak, supaya pesanannya tetap berjalan.",
            $termin->urutan == 1 => "\u{2728} Terima kasih sudah memesan di *Media Creative*!\nHarga pesanan Kakak sudah kami tetapkan. Supaya tim desainer bisa mulai bekerja, mohon lakukan pembayaran *termin 1*.",
            $termin->urutan == $total => "\u{1F389} Kabar gembira! Pengerjaan pesanan Kakak sudah mencapai *{$progres}%*.\nTinggal *termin terakhir* sebagai pelunasan, lalu hasil akhirnya kami selesaikan untuk Kakak.",
            default => "\u{1F3A8} Kabar baik! Pengerjaan pesanan Kakak sudah mencapai *{$progres}%*.\nSekarang waktunya pembayaran *termin {$termin->urutan}* ya, Kak.",
        };

        return "Halo Kak *{$order->contact_name}* \u{1F44B}\n\n{$pembuka}\n\n"
            ."\u{1F4CB} *Rincian Tagihan*\n"
            ."\u{2022} Pesanan : {$order->order_code} - {$order->title}\n"
            ."\u{2022} Termin : {$termin->urutan} dari {$total} ({$termin->percent}%)\n"
            ."\u{2022} Nominal : *Rp".number_format($termin->sisa(), 0, ',', '.')."*\n"
            ."\u{2022} Jatuh tempo : *".$jatuhTempo->translatedFormat('l, d F Y')."*\n\n"
            .self::kontak('Pembayaran bisa lewat transfer bank atau QRIS. Konfirmasi dan kirim bukti bayar ke admin kami')
            ."Catatan: bila lewat jatuh tempo, pesanan otomatis dibatalkan dan pembayaran yang sudah masuk tidak dikembalikan.\n"
            ."Kalau Kakak sudah membayar, mohon abaikan pesan ini \u{1F60A}\n\n"
            ."Terima kasih,\n*PT Media Creative*";
    }

    private static function kontak(string $ajakan): string
    {
        $nomor = SystemSetting::where('setting_key', 'wa_admin')->value('setting_value');

        return $nomor ? "{$ajakan}: wa.me/{$nomor}\n\n" : "{$ajakan}.\n\n";
    }
}
