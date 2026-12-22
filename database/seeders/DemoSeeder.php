<?php
namespace Database\Seeders;
use App\Models\{Client,MonitoredApp,HealthCheck,Issue}; use Illuminate\Database\Seeder; use Illuminate\Support\Str;
class DemoSeeder extends Seeder{public function run():void{
 $data=[['Bright Dental Group','Bright Dental Booking','https://example.com','laravel','10.48','8.1',true,420,'2027-01-15',['queue_running'=>true,'disk_used_percent'=>62,'failed_jobs'=>0],[['warning','Laravel 10 security support has ended','Upgrade to a supported Laravel version is recommended.',12]]],
 ['Harbour Legal','Harbour Legal Portal','https://example.org','codeigniter','3.1.13','7.4',true,980,'2026-12-30',['queue_running'=>false,'disk_used_percent'=>91,'failed_jobs'=>14],[['critical','PHP 7.4 is no longer supported','Security fixes are no longer released for this PHP version.',16],['warning','Disk is 91% full','Old logs and backups should be cleaned or storage increased.',2]]],
 ['Northwind Retail','Northwind Store API','https://example.net','laravel','12.0','8.3',true,210,'2027-06-01',['queue_running'=>true,'disk_used_percent'=>44,'failed_jobs'=>0],[]]];
 foreach($data as [$client,$name,$url,$fw,$fwv,$php,$up,$ms,$ssl,$payload,$issues]){ $c=Client::create(['name'=>$client]); $a=MonitoredApp::create(['client_id'=>$c->id,'name'=>$name,'url'=>$url,'framework'=>$fw,'framework_version'=>$fwv,'php_version'=>$php,'connector_token'=>Str::random(48),'last_seen_at'=>now(),'last_payload'=>$payload]); HealthCheck::create(['monitored_app_id'=>$a->id,'is_up'=>$up,'status_code'=>200,'response_ms'=>$ms,'ssl_expires_at'=>$ssl]); foreach($issues as [$sev,$title,$detail,$hours]) Issue::create(['monitored_app_id'=>$a->id,'severity'=>$sev,'title'=>$title,'detail'=>$detail,'estimated_hours'=>$hours]); }
}}
