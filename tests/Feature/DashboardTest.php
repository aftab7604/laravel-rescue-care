<?php
namespace Tests\Feature;
use Database\Seeders\DemoSeeder; use Illuminate\Foundation\Testing\RefreshDatabase; use Tests\TestCase;
class DashboardTest extends TestCase{use RefreshDatabase; public function test_dashboard_shows_demo_apps():void{$this->seed(DemoSeeder::class);$this->get('/')->assertOk()->assertSee('Laravel Rescue + Care')->assertSee('Bright Dental Booking');}
 public function test_connector_accepts_health_payload():void{$this->seed(DemoSeeder::class);$app=\App\Models\MonitoredApp::first();$this->postJson('/api/connector',['token'=>$app->connector_token,'php_version'=>'8.2','queue_running'=>true,'disk_used_percent'=>50])->assertOk()->assertJson(['ok'=>true]);$this->assertSame('8.2',$app->fresh()->php_version);}}
