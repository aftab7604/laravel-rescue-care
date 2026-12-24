<?php
namespace Tests\Feature;
use App\Mail\HealthAlert;
use App\Models\MonitoredApp;
use App\Support\AlertService;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ScheduledChecksPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_care_commands_are_scheduled(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('care:check')
            ->expectsOutputToContain('care:alerts')
            ->expectsOutputToContain('care:advisories')
            ->assertExitCode(0);
    }

    public function test_same_problems_do_not_alert_twice_within_a_week(): void
    {
        Mail::fake();
        $this->seed(DemoSeeder::class);
        $app = MonitoredApp::where('name', 'Harbour Legal Portal')->with(['client', 'latestCheck'])->first();
        $app->client->update(['contact_email' => 'agency@example.com']);

        AlertService::sendFor($app->fresh(['client', 'latestCheck']));
        AlertService::sendFor($app->fresh(['client', 'latestCheck']));

        Mail::assertSentCount(1);
        $this->assertNotNull($app->fresh()->last_alerted_at);
    }

    public function test_report_pdf_downloads(): void
    {
        $this->seed(DemoSeeder::class);
        $app = MonitoredApp::first();

        $response = $this->get(route('report.pdf', $app));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
