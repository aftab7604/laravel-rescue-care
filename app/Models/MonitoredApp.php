<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MonitoredApp extends Model { protected $guarded=[]; protected $casts=['last_payload'=>'array','last_seen_at'=>'datetime','last_alerted_at'=>'datetime']; public function client(){return $this->belongsTo(Client::class);} public function checks(){return $this->hasMany(HealthCheck::class);} public function issues(){return $this->hasMany(Issue::class);} public function latestCheck(){return $this->hasOne(HealthCheck::class)->latestOfMany();}}
