<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('clients', function(Blueprint $t){$t->id();$t->string('name');$t->string('contact_email')->nullable();$t->timestamps();});
  Schema::create('monitored_apps', function(Blueprint $t){$t->id();$t->foreignId('client_id')->constrained()->cascadeOnDelete();$t->string('name');$t->string('url');$t->string('framework')->default('laravel');$t->string('framework_version')->nullable();$t->string('php_version')->nullable();$t->string('connector_token',64)->unique();$t->timestamp('last_seen_at')->nullable();$t->json('last_payload')->nullable();$t->timestamps();});
  Schema::create('health_checks', function(Blueprint $t){$t->id();$t->foreignId('monitored_app_id')->constrained()->cascadeOnDelete();$t->boolean('is_up');$t->unsignedInteger('response_ms')->nullable();$t->unsignedSmallInteger('status_code')->nullable();$t->date('ssl_expires_at')->nullable();$t->timestamps();});
  Schema::create('issues', function(Blueprint $t){$t->id();$t->foreignId('monitored_app_id')->constrained()->cascadeOnDelete();$t->string('severity')->default('warning');$t->string('title');$t->text('detail')->nullable();$t->unsignedSmallInteger('estimated_hours')->nullable();$t->timestamp('resolved_at')->nullable();$t->timestamps();});
 }
 public function down(): void { Schema::dropIfExists('issues');Schema::dropIfExists('health_checks');Schema::dropIfExists('monitored_apps');Schema::dropIfExists('clients'); }
};
