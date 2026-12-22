<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Issue extends Model { protected $guarded=[]; protected $casts=['resolved_at'=>'datetime']; public function app(){return $this->belongsTo(MonitoredApp::class);}}
