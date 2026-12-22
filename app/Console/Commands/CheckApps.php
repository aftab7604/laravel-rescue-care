<?php
namespace App\Console\Commands;
use App\Models\{MonitoredApp,HealthCheck}; use Illuminate\Console\Command; use Illuminate\Support\Facades\Http;
class CheckApps extends Command {
 protected $signature='care:check'; protected $description='Public uptime and SSL checks for monitored apps';
 public function handle(): int {
  foreach(MonitoredApp::all() as $app){
   $start=microtime(true); $up=false; $code=null;
   try{ $r=Http::timeout(10)->get($app->url); $code=$r->status(); $up=$code<500; }catch(\Throwable $e){}
   $ssl=null; $host=parse_url($app->url,PHP_URL_HOST);
   if($host && str_starts_with($app->url,'https://')){ $ctx=stream_context_create(['ssl'=>['capture_peer_cert'=>true]]); $s=@stream_socket_client("ssl://$host:443",$e,$m,5,STREAM_CLIENT_CONNECT,$ctx); if($s){$p=stream_context_get_params($s);$cert=openssl_x509_parse($p['options']['ssl']['peer_certificate']??null); if(!empty($cert['validTo_time_t'])) $ssl=date('Y-m-d',$cert['validTo_time_t']); fclose($s);} }
   HealthCheck::create(['monitored_app_id'=>$app->id,'is_up'=>$up,'status_code'=>$code,'response_ms'=>(int)((microtime(true)-$start)*1000),'ssl_expires_at'=>$ssl]);
   $this->info("$app->name: ".($up?'up':'down'));
  }
  return self::SUCCESS;
 }
}
