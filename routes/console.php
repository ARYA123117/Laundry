<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Perlu cron server: * * * * * cd /var/www/cleancampus && php artisan schedule:run >> /dev/null 2>&1
\Illuminate\Support\Facades\Schedule::command('pesanan:kadaluarsa')->hourly();
