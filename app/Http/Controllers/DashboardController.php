<?php
namespace App\Http\Controllers;
use App\Models\MonitoredApp; use App\Support\HealthScore;
class DashboardController extends Controller {
 public function index(){ $apps=MonitoredApp::with(['client','latestCheck','issues'])->get()->map(function($a){$a->score=HealthScore::for($a);$a->label=HealthScore::label($a->score);return $a;}); return view('dashboard',compact('apps')); }
 public function report(MonitoredApp $app){ $app->load(['client','latestCheck','issues','checks']); $score=HealthScore::for($app); return view('report',compact('app','score')); }
}
