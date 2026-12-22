<p><strong>{{ $app->name }}</strong> ({{ $app->client->name }}) needs attention:</p>
<ul>@foreach($problems as $p)<li>{{ $p }}</li>@endforeach</ul>
<p>Open AgencyAppCare to see the full health report and recommended next steps.</p>
