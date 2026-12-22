<?php
namespace App\Mail;
use App\Models\MonitoredApp;
use Illuminate\Bus\Queueable; use Illuminate\Mail\Mailable; use Illuminate\Mail\Mailables\{Content,Envelope};
class HealthAlert extends Mailable {
    use Queueable;
    public function __construct(public MonitoredApp $app, public array $problems) {}
    public function envelope(): Envelope { return new Envelope(subject: "AgencyAppCare alert: {$this->app->name} needs attention"); }
    public function content(): Content { return new Content(view: 'emails.health-alert'); }
}
