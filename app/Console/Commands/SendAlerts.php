<?php
namespace App\Console\Commands;
use App\Models\MonitoredApp; use App\Support\AlertService; use Illuminate\Console\Command;
class SendAlerts extends Command {
    protected $signature = 'care:alerts'; protected $description = 'Email health alerts for monitored apps';
    public function handle(): int {
        foreach (MonitoredApp::with(['client','latestCheck'])->get() as $app) {
            $problems = AlertService::sendFor($app);
            $this->info($app->name.': '.(count($problems) ? count($problems).' problem(s)' : 'ok'));
        }
        return self::SUCCESS;
    }
}
