<?php
namespace AgencyAppCare\Connector;
use Illuminate\Support\ServiceProvider;
class ConnectorServiceProvider extends ServiceProvider {
    public function register(): void { $this->mergeConfigFrom(__DIR__.'/../config/agencyappcare.php','agencyappcare'); }
    public function boot(): void {
        if ($this->app->runningInConsole()) {
            $this->commands([ReportHealthCommand::class]);
            $this->publishes([__DIR__.'/../config/agencyappcare.php' => config_path('agencyappcare.php')],'agencyappcare-config');
        }
    }
}
