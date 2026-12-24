<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// AgencyAppCare scheduled care routine. Requires the server cron entry:
// * * * * * php /path/to/artisan schedule:run
Schedule::command('care:check')->dailyAt('06:00')->withoutOverlapping();
Schedule::command('care:alerts')->dailyAt('06:15')->withoutOverlapping();
Schedule::command('care:advisories')->weeklyOn(1, '06:30')->withoutOverlapping();
