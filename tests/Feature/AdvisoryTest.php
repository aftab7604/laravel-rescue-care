<?php
namespace Tests\Feature;
use App\Models\MonitoredApp; use App\Support\AdvisoryService;
use Database\Seeders\DemoSeeder; use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http; use Tests\TestCase;
class AdvisoryTest extends TestCase {
    use RefreshDatabase;
    public function test_advisory_creates_critical_issue(): void {
        Http::fake(['packagist.org/*' => Http::response(['advisories' => [
            'guzzlehttp/guzzle' => [['title' => 'Cookie disclosure', 'link' => 'https://example.com/advisory']],
        ]], 200)]);
        $this->seed(DemoSeeder::class);
        $app = MonitoredApp::first();
        $app->update(['last_payload' => ['packages' => ['guzzlehttp/guzzle' => '7.4.0']]]);
        $found = AdvisoryService::check($app->fresh());
        $this->assertCount(1, $found);
        $this->assertDatabaseHas('issues', ['monitored_app_id' => $app->id, 'severity' => 'critical']);
    }
}
