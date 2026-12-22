<?php
namespace App\Console\Commands;
use App\Models\MonitoredApp; use App\Support\AdvisoryService; use Illuminate\Console\Command;
class CheckAdvisories extends Command {
    protected $signature = 'care:advisories';
    protected $description = 'Check reported Composer packages against security advisories';
    public function handle(): int {
        foreach (MonitoredApp::all() as $app) {
            $found = AdvisoryService::check($app);
            $this->info($app->name.': '.count($found).' advisory issue(s)');
        }
        return self::SUCCESS;
    }
}
