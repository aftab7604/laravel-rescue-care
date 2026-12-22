<?php
namespace App\Http\Controllers;
use App\Models\MonitoredApp; use Illuminate\Http\Request;
class ConnectorController extends Controller {
 public function store(Request $request){
  $data=$request->validate(['token'=>'required|string','php_version'=>'nullable|string','framework_version'=>'nullable|string','queue_running'=>'nullable|boolean','failed_jobs'=>'nullable|integer','scheduler_last_run'=>'nullable|string','disk_used_percent'=>'nullable|numeric','db_ok'=>'nullable|boolean','last_backup_at'=>'nullable|string','packages'=>'nullable|array']);
  $app=MonitoredApp::where('connector_token',$data['token'])->firstOrFail();
  $app->update(['php_version'=>$data['php_version']??$app->php_version,'framework_version'=>$data['framework_version']??$app->framework_version,'last_seen_at'=>now(),'last_payload'=>collect($data)->except('token')->all()]);
  return response()->json(['ok'=>true]);
 }
}
