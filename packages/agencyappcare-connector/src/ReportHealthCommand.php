<?php
namespace AgencyAppCare\Connector;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB,Http,Schema};
class ReportHealthCommand extends Command {
    protected $signature = 'agencyappcare:report';
    protected $description = 'Send this app\'s health report to AgencyAppCare (read-only)';
    public function handle(): int {
        $endpoint = config('agencyappcare.endpoint'); $token = config('agencyappcare.token');
        if (!$endpoint || !$token) { $this->error('Set AGENCYAPPCARE_ENDPOINT and AGENCYAPPCARE_TOKEN first.'); return self::FAILURE; }
        $failed = null;
        try { if (Schema::hasTable('failed_jobs')) $failed = DB::table('failed_jobs')->count(); } catch (\Throwable $e) {}
        $dbOk = true; try { DB::connection()->getPdo(); } catch (\Throwable $e) { $dbOk = false; }
        $diskTotal = @disk_total_space(base_path()); $diskFree = @disk_free_space(base_path());
        $payload = [
            'token' => $token,
            'php_version' => PHP_VERSION,
            'framework_version' => app()->version(),
            'queue_running' => $this->queueRunning(),
            'failed_jobs' => $failed,
            'scheduler_last_run' => $this->schedulerLastRun(),
            'disk_used_percent' => ($diskTotal && $diskFree !== false) ? round((1 - $diskFree/$diskTotal)*100,1) : null,
            'db_ok' => $dbOk,
            'packages' => $this->installedPackages(),
        ];
        $response = Http::timeout(10)->post(rtrim($endpoint,'/').'/api/connector', $payload);
        if ($response->successful()) { $this->info('Health report sent.'); return self::SUCCESS; }
        $this->error('AgencyAppCare rejected the report: '.$response->status());
        return self::FAILURE;
    }
    private function installedPackages(): array {
        $lock = base_path('composer.lock');
        if (!file_exists($lock)) return [];
        $data = json_decode(file_get_contents($lock), true);
        $packages = [];
        foreach (($data['packages'] ?? []) as $package) {
            if (!empty($package['name'])) $packages[$package['name']] = $package['version'] ?? null;
        }
        return $packages;
    }
    private function queueRunning(): ?bool {
        // Best-effort: a recently processed job or empty queue both look fine;
        // a growing backlog with old jobs means workers are likely stopped.
        try {
            if (!Schema::hasTable('jobs')) return null;
            $oldest = DB::table('jobs')->min('available_at');
            if (!$oldest) return true;
            return $oldest > time() - 900;
        } catch (\Throwable $e) { return null; }
    }
    private function schedulerLastRun(): ?string {
        $file = storage_path('framework/schedule-'.md5(config('app.key','')).'.lock');
        return file_exists($file) ? date('c', filemtime($file)) : null;
    }
}
