<!doctype html><html><head><meta charset="utf-8"><title>Care Report — {{ $app->name }}</title><style>body{font-family:system-ui;color:#14202e;margin:40px;max-width:760px}h1{margin-bottom:0}.score{font-size:56px;font-weight:700}table{width:100%;border-collapse:collapse;margin:16px 0}td,th{border-bottom:1px solid #dde5ee;padding:8px;text-align:left}.muted{color:#5b6b7c}@media print{a{display:none}}</style></head><body>
<p class="muted">Monthly Website Care Report</p><p><a href="{{ route('report.pdf', $app) }}">Download PDF</a></p><h1>{{ $app->name }}</h1><p class="muted">Prepared for {{ $app->client->name }} · {{ now()->format('F Y') }}</p>
<div class="score">{{ $score }}/100</div><p>Overall health score</p>
<table><tr><th>Item</th><th>Status</th></tr>
<tr><td>Website</td><td>{{ $app->latestCheck?->is_up?'Online':'Offline' }} ({{ $app->latestCheck?->response_ms }}ms)</td></tr>
<tr><td>Framework</td><td>{{ ucfirst($app->framework) }} {{ $app->framework_version }} · PHP {{ $app->php_version }}</td></tr>
<tr><td>SSL certificate</td><td>Expires {{ $app->latestCheck?->ssl_expires_at?->format('d M Y') ?? 'unknown' }}</td></tr>
<tr><td>Queue</td><td>{{ ($app->last_payload['queue_running'] ?? null)===false?'Stopped — needs attention':'Running' }}</td></tr>
<tr><td>Disk usage</td><td>{{ $app->last_payload['disk_used_percent'] ?? '—' }}%</td></tr></table>
<h2>Recommended next steps</h2><ul>@forelse($app->issues->whereNull('resolved_at') as $i)<li><strong>{{ $i->title }}</strong> — {{ $i->detail }} @if($i->estimated_hours)(est. {{ $i->estimated_hours }}h)@endif</li>@empty<li>No open issues this month.</li>@endforelse</ul>
<p class="muted">Demo report with sample data.</p></body></html>
