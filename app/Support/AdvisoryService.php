<?php
namespace App\Support;
use App\Models\{Issue,MonitoredApp};
use Illuminate\Support\Facades\Http;
class AdvisoryService {
    /** Check an app's reported Composer packages against Packagist security advisories. */
    public static function check(MonitoredApp $app): array {
        $packages = $app->last_payload['packages'] ?? [];
        if (!$packages) return [];
        $names = array_keys($packages);
        $response = Http::timeout(15)->get('https://packagist.org/api/security-advisories/', ['packages' => $names]);
        if (!$response->successful()) return [];
        $found = [];
        foreach (($response->json('advisories') ?? []) as $package => $advisories) {
            foreach ($advisories as $advisory) {
                $title = "Security advisory: $package";
                $detail = trim(($advisory['title'] ?? 'Known vulnerability').' '.($advisory['link'] ?? ''));
                Issue::firstOrCreate(
                    ['monitored_app_id' => $app->id, 'title' => $title, 'resolved_at' => null],
                    ['severity' => 'critical', 'detail' => $detail, 'estimated_hours' => 2]
                );
                $found[] = $title;
            }
        }
        return $found;
    }
}
