<?php
namespace App\Http\Controllers;
use App\Models\MonitoredApp; use App\Support\HealthScore;
class DashboardController extends Controller {
 public function index(){ $query=MonitoredApp::with(['client','latestCheck','issues']); if(auth()->check()) $query->whereHas('client',fn($q)=>$q->where('user_id',auth()->id())); $apps=$query->get()->map(function($a){$a->score=HealthScore::for($a);$a->label=HealthScore::label($a->score);return $a;}); return view('dashboard',compact('apps')); }
 public function report(MonitoredApp $app){ $app->load(['client','latestCheck','issues','checks']); $score=HealthScore::for($app); return view('report',compact('app','score')); }
}
