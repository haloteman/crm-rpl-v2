<?php

namespace App\Jobs;

use App\Models\PromoSend;
use App\Services\WaGateway;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class KirimPromoWa implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public function __construct(public int $promoSendId) {}

    public function backoff()
    {
        return [60, 300];
    }

    public function handle(): void
    {
        $kirim = PromoSend::with('customer.customerProfile', 'template')->find($this->promoSendId);

        // sudah diproses atau dibatalkan
        if (! $kirim || $kirim->status != 'antre') {
            return;
        }

        WaGateway::kirim(
            $kirim->customer->customerProfile?->phone,
            $kirim->template->teksUntuk($kirim->customer->name)
        );

        $kirim->update(['status' => 'terkirim', 'sent_at' => now(), 'error' => null]);
    }

    // dipanggil setelah percobaan terakhir juga gagal
    public function failed(Throwable $e): void
    {
        PromoSend::whereKey($this->promoSendId)->where('status', 'antre')->update(['status' => 'gagal', 'error' => mb_substr($e->getMessage(), 0, 500)]);
    }
}
