<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// promo terjadwal dicek setiap menit; di server cukup satu cron: * * * * * php artisan schedule:run
Schedule::command('promo:kirim-terjadwal')->everyMinute()->withoutOverlapping();

// pengingat termin H-1, hari H, pembatalan, dan kirim ulang yang gagal
Schedule::command('termin:ingatkan')->everyMinute()->withoutOverlapping();
