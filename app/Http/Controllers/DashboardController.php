<?php
namespace App\Http\Controllers;
use App\Models\MonitoredApp; use App\Support\HealthScore; use Barryvdh\DomPDF\Facade\Pdf; use Illuminate\Support\Str;
class DashboardController extends Controller {
 public function index(){ $query=MonitoredApp::with(['client','latestCheck','issues']); if(auth()->check()) $query->whereHas('client',fn($q)=>$q->where('user_id',auth()->id())); $apps=$query->get()->map(function($a){$a->score=HealthScore::for($a);$a->label=HealthScore::label($a->score);return $a;}); return view('dashboard',compact('apps')); }
 public function report(MonitoredApp $app){ $app->load(['client','latestCheck','issues','checks']); $score=HealthScore::for($app); return view('report',compact('app','score')); }
 public function reportPdf(MonitoredApp $app){ $app->load(['client','latestCheck','issues','checks']); $score=HealthScore::for($app); $filename='care-report-'.Str::slug($app->name).'-'.now()->format('Y-m').'.pdf'; return Pdf::loadView('report',compact('app','score'))->download($filename); }
}
