<?php
namespace Tests\Feature;
use App\Models\User; use Illuminate\Foundation\Testing\RefreshDatabase; use Tests\TestCase;
class AuthTest extends TestCase {
 use RefreshDatabase;
 public function test_agency_can_register_and_add_app(): void {
  $this->post('/register',['name'=>'Aftab','agency_name'=>'Test Agency','email'=>'a@example.com','password'=>'password123','password_confirmation'=>'password123'])->assertRedirect('/');
  $this->post('/apps',['client_name'=>'Client One','name'=>'Client App','url'=>'https://example.com','framework'=>'laravel'])->assertRedirect('/');
  $this->assertDatabaseHas('monitored_apps',['name'=>'Client App']);
  $this->assertDatabaseHas('clients',['name'=>'Client One','user_id'=>User::first()->id]);
 }
 public function test_guest_cannot_add_app(): void { $this->get('/apps/create')->assertRedirect('/login'); }
}
