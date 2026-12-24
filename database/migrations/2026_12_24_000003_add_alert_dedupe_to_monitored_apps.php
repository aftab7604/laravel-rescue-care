<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('monitored_apps', function (Blueprint $t) {
   $t->timestamp('last_alerted_at')->nullable();
   $t->string('last_alert_signature', 64)->nullable();
  });
 }
 public function down(): void {
  Schema::table('monitored_apps', fn (Blueprint $t) => $t->dropColumn(['last_alerted_at', 'last_alert_signature']));
 }
};
