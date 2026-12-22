<?php
namespace App\Support;
use App\Mail\HealthAlert; use App\Models\MonitoredApp; use Illuminate\Support\Facades\Mail;
class AlertService {
    public static function problemsFor(MonitoredApp $app): array {
        $problems = []; $check = $app->latestCheck; $p = $app->last_payload ?? [];
        if ($check && !$check->is_up) $problems[] = 'Website is down.';
        if ($check?->ssl_expires_at) {
            if ($check->ssl_expires_at->isPast()) $problems[] = 'SSL certificate has expired.';
            elseif ($check->ssl_expires_at->diffInDays(now()) < 14) $problems[] = 'SSL certificate expires within 14 days.';
        }
        if (($p['queue_running'] ?? true) === false) $problems[] = 'Queue workers appear stopped.';
        if (($p['disk_used_percent'] ?? 0) >= 90) $problems[] = 'Disk is '.$p['disk_used_percent'].'% full.';
        if (($p['db_ok'] ?? true) === false) $problems[] = 'Database connection is failing.';
        $phpEnd = SupportDates::phpEnd($app->php_version);
        if ($phpEnd && now()->gt($phpEnd)) $problems[] = "PHP {$app->php_version} no longer receives security fixes (ended $phpEnd).";
        $fwEnd = $app->framework === 'laravel' ? SupportDates::laravelEnd($app->framework_version) : null;
        if ($fwEnd && now()->gt($fwEnd)) $problems[] = "Laravel {$app->framework_version} no longer receives security fixes (ended $fwEnd).";
        return $problems;
    }
    public static function sendFor(MonitoredApp $app): array {
        $problems = self::problemsFor($app);
        if ($problems && $app->client->contact_email) Mail::to($app->client->contact_email)->send(new HealthAlert($app, $problems));
        return $problems;
    }
}
