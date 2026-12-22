<?php
namespace Tests\Feature;
use App\Mail\HealthAlert; use App\Models\MonitoredApp; use App\Support\AlertService;
use Database\Seeders\DemoSeeder; use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail; use Tests\TestCase;
class AlertTest extends TestCase {
    use RefreshDatabase;
    public function test_legacy_app_reports_problems(): void {
        $this->seed(DemoSeeder::class);
        $app = MonitoredApp::where('name','Harbour Legal Portal')->with(['client','latestCheck'])->first();
        $problems = AlertService::problemsFor($app);
        $this->assertNotEmpty($problems);
        $this->assertTrue(collect($problems)->contains(fn($p) => str_contains($p,'PHP 7.4')));
    }
    public function test_alert_email_is_sent(): void {
        Mail::fake(); $this->seed(DemoSeeder::class);
        $app = MonitoredApp::where('name','Harbour Legal Portal')->with(['client','latestCheck'])->first();
        $app->client->update(['contact_email'=>'agency@example.com']);
        AlertService::sendFor($app->fresh(['client','latestCheck']));
        Mail::assertSent(HealthAlert::class);
    }
}
