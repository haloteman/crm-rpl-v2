<?php

namespace App\Console\Commands;

use App\Services\JadwalPromo;
use App\Services\SegmentasiRfm;
use Illuminate\Console\Command;

class KirimPromoTerjadwal extends Command
{
    protected $signature = 'promo:kirim-terjadwal';

    protected $description = 'Mengantrekan promo WhatsApp yang jadwalnya sudah tiba';

    public function handle(): int
    {
        $templates = JadwalPromo::jatuhTempo();

        if ($templates->isEmpty()) {
            return self::SUCCESS;
        }

        // segmen dihitung ulang supaya pelanggan yang dituju sesuai kondisi hari ini
        SegmentasiRfm::hitungSemua();

        foreach ($templates as $template) {
            $this->info($template->title.': '.JadwalPromo::antrekan($template).' pesan diantrekan');
        }

        return self::SUCCESS;
    }
}
