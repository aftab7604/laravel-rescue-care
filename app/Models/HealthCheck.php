<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HealthCheck extends Model { protected $guarded=[]; protected $casts=['is_up'=>'boolean','ssl_expires_at'=>'date']; public function app(){return $this->belongsTo(MonitoredApp::class);}}
