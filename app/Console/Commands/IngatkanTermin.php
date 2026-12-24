<?php

namespace App\Console\Commands;

use App\Models\ClosureReason;
use App\Models\Order;
use App\Models\OrderClosure;
use App\Models\OrderTermin;
use App\Services\PembatalanPesanan;
use App\Services\PengingatTermin;
use Illuminate\Console\Command;
use Throwable;

class IngatkanTermin extends Command
{
    protected $signature = 'termin:ingatkan';

    protected $description = 'Mengirim tagihan dan pengingat termin lewat WhatsApp, membatalkan pesanan yang lewat jatuh tempo';

    public function handle(): int
    {
        $pesanan = Order::with('termins', 'payments', 'status', 'project.status', 'customer')
            ->whereHas('termins', fn ($q) => $q->whereNotNull('billed_at'))
            ->whereRelation('status', 'is_final', false)
            ->get();

        foreach ($pesanan as $order) {
            // satu pesanan yang bermasalah tidak boleh menghentikan yang lain
            try {
                $this->proses($order);
            } catch (Throwable $e) {
                report($e);
                $this->error($order->order_code.': '.$e->getMessage());
            }
        }

        return self::SUCCESS;
    }

    private function proses(Order $order): void
    {
        $belum = $order->termins->whereNotNull('billed_at')
            ->each(fn ($t) => $t->setRelation('order', $order))
            ->reject(fn ($t) => $t->lunas());

        $terlambat = $belum->first(fn ($t) => $t->due_date && $t->due_date->lt(today()));

        if ($terlambat && $this->jamSopan()) {
            $this->batalkan($order, $terlambat);

            return;
        }

        if ($terlambat) {
            return;
        }

        foreach ($belum as $termin) {
            $this->ingatkan($order, $termin);
        }
    }

    private function ingatkan(Order $order, OrderTermin $termin): void
    {
        // gagal kirim dicoba lagi satu jam kemudian
        if ($termin->error && $termin->tried_at?->gt(now()->subHour())) {
            return;
        }

        // tagihan yang tadi gagal terkirim langsung dicoba lagi, jam berapa pun
        if (! $termin->notified_at) {
            PengingatTermin::kirim($order, $termin, 'tagihan');
        } elseif (! $this->jamSopan()) {
            return;
        } elseif ($termin->due_date->isToday()) {
            PengingatTermin::kirim($order, $termin, 'h0');
        } elseif ($termin->due_date->isTomorrow() && ! $termin->notified_at->isToday()) {
            PengingatTermin::kirim($order, $termin, 'h1');
        }
    }

    // pengingat ulang dan pembatalan hanya pukul 08.00-20.00
    private function jamSopan(): bool
    {
        return now()->hour >= 8 && now()->hour < 20;
    }

    private function batalkan(Order $order, OrderTermin $termin): void
    {
        $alasan = ClosureReason::where('code', 'tidak_bayar_termin')->value('id');
        $catatan = 'Otomatis: termin '.$termin->urutan.' tidak dibayar sampai '.$termin->due_date->translatedFormat('d F Y').'.';

        PembatalanPesanan::jalankan($order, OrderClosure::BATAL, 'dibatalkan', $alasan, $catatan);

        PengingatTermin::kirimPembatalan($order, $termin);

        $this->info($order->order_code.' dibatalkan');
    }
}
