<?php
namespace App\Http\Controllers;
use App\Models\{Client,MonitoredApp};
use Illuminate\Http\Request; use Illuminate\Support\Str;
class ClientAppController extends Controller {
 public function create(){ return view('apps.create'); }
 public function store(Request $request){
  $data=$request->validate(['client_name'=>'required|string','client_email'=>'nullable|email','name'=>'required|string','url'=>'required|url','framework'=>'required|in:laravel,codeigniter,wordpress,custom']);
  $client=Client::create(['user_id'=>$request->user()->id,'name'=>$data['client_name'],'contact_email'=>$data['client_email']??null]);
  $app=MonitoredApp::create(['client_id'=>$client->id,'name'=>$data['name'],'url'=>$data['url'],'framework'=>$data['framework'],'connector_token'=>Str::random(48)]);
  return redirect()->route('dashboard')->with('status',"App added. Connector token: {$app->connector_token}");
 }
}
