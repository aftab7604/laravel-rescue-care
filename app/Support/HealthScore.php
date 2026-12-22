<?php
namespace App\Support;
use App\Models\MonitoredApp;
class HealthScore {
 public static function for(MonitoredApp $app): int {
  $score=100; $check=$app->latestCheck;
  if(!$check || !$check->is_up) $score-=40;
  if($check?->ssl_expires_at && $check->ssl_expires_at->isPast()) $score-=20;
  elseif($check?->ssl_expires_at && $check->ssl_expires_at->diffInDays(now())<30) $score-=10;
  foreach($app->issues->whereNull('resolved_at') as $i){ $score -= $i->severity==='critical'?25:($i->severity==='warning'?10:4); }
  $p=$app->last_payload ?? [];
  if(($p['queue_running'] ?? true)===false) $score-=15;
  if(($p['disk_used_percent'] ?? 0)>=90) $score-=15; elseif(($p['disk_used_percent'] ?? 0)>=80) $score-=7;
  return max(0,min(100,$score));
 }
 public static function label(int $s): string { return $s>=80?'Healthy':($s>=50?'Needs attention':'At risk'); }
}
