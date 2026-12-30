@extends('admin.layout')
@section('title', 'Actualizări')
@section('content')
<div class="page-title"><div><h1>Actualizări</h1><p>Versiunea instalată: <strong>{{ config('argento.version') }}</strong>. Se acceptă doar pachete semnate digital de emitentul de încredere.</p></div></div>
@if ($feed)
<div class="panel {{ $available ? 'panel--warn' : '' }}">
    <h2>Actualizare din panou</h2>
    @if ($available)
        <p><strong>Versiunea {{ $available['version'] }} este disponibilă.</strong> @if ($available['size'])({{ number_format($available['size'] / 1048576, 1) }} MB)@endif</p>
        @if ($available['notes'])<div class="small pre" style="margin:.5rem 0">{{ $available['notes'] }}</div>@endif
        <form method="post" action="{{ route('admin.updates.download') }}" style="display:inline">@csrf<button class="btn" type="submit">Descarcă și verifică {{ $available['version'] }}</button></form>
        <p class="small muted" style="margin-top:.5rem">Pachetul e descărcat și verificat (semnătură, hash-uri, versiuni). Apoi vedeți ce se schimbă și confirmați cu parola și codul 2FA. Înainte de instalare se face backup, iar la o eroare se revine automat.</p>
    @else
        <p class="small">Nu există o versiune mai nouă decât {{ config('argento.version') }}.@if ($checkedAt) Ultima verificare: {{ \Illuminate\Support\Carbon::createFromTimestamp($checkedAt)->setTimezone(config('app.timezone'))->format('d.m.Y H:i') }}.@endif Site-ul verifică singur la câteva ore.</p>
    @endif
    <form method="post" action="{{ route('admin.updates.check') }}" style="margin-top:.5rem">@csrf<button class="btn btn--line btn--sm" type="submit">Caută acum</button></form>
</div>
@endif
<form class="panel" method="post" action="{{ route('admin.updates.upload') }}" enctype="multipart/form-data">@csrf
    <h2>Încarcă pachet de actualizare</h2>
    <p class="small muted">Pachetul este verificat (semnătură Ed25519, hash-uri, versiuni, cerințe, căi) înainte de orice modificare. Limita de încărcare a serverului: {{ $maxUpload }}. Pentru pachete mai mari, încărcați fișierul prin cPanel → File Manager în <code>storage/app/private/updates/incoming/</code> și alegeți-l din listă.</p>
    <div class="filters">
        <div class="field"><label for="package">Fișier .zip</label><input class="input" type="file" id="package" name="package" accept=".zip"></div>
        @if ($incoming)<div class="field"><label for="incoming">sau din dosarul incoming</label><select class="select" id="incoming" name="incoming"><option value="">—</option>@foreach ($incoming as $f)<option>{{ $f }}</option>@endforeach</select></div>@endif
        <button class="btn" type="submit">Verifică pachetul</button>
    </div>
</form>
<div class="panel"><h2>Istoric</h2>
@if ($history->isEmpty())<p class="muted">Nicio actualizare instalată.</p>@else
<div class="table-wrap"><table class="t"><thead><tr><th>Data</th><th>Versiune</th><th>Stare</th><th>De către</th><th>Jurnal</th></tr></thead><tbody>
@foreach ($history as $h)
<tr><td class="small">{{ $h->started_at?->format('d.m.Y H:i') }}</td><td>{{ $h->version_from }} → {{ $h->version_to }}</td>
<td><span class="tag {{ $h->status === 'instalat' ? 'tag--ok' : (in_array($h->status, ['in_curs', 'programat', 'intrerupt', 'respins'], true) ? 'tag--warn' : 'tag--err') }}">{{ ['instalat' => 'instalat', 'esuat_restaurat' => 'eșuat, restaurat', 'esuat_critic' => 'eșuat, necesită intervenție', 'in_curs' => 'în curs', 'programat' => 'programată', 'intrerupt' => 'întreruptă, nimic schimbat', 'respins' => 'respinsă'][$h->status] ?? $h->status }}</span></td>
<td class="small">{{ $h->user?->name }}</td><td><details><summary class="small">Vezi</summary><div class="log">{{ $h->log }}</div>@if ($h->changelog)<div class="small pre" style="margin-top:.5rem">{{ $h->changelog }}</div>@endif</details></td></tr>
@endforeach
</tbody></table></div>@endif
</div>
@if ($history->contains(fn ($h) => in_array($h->status, ['programat', 'in_curs'], true)))<div class="panel panel--warn"><p class="small">O actualizare este programată sau în desfășurare. Rulează prin cron, fără limita de timp a paginii; reîncărcați pagina peste un minut pentru jurnal. O încercare oprită de server se închide singură la următoarea rulare a cron-ului.</p></div>@endif
<div class="panel"><h2>Chei de semnare acceptate</h2><ul class="small">@foreach ($keys as $id => $fp)<li><code>{{ $id }}</code> – amprentă {{ $fp }}</li>@endforeach</ul>
<p class="small">Conector VITIM AI {{ \App\Support\Vitim::VERSION }}: {{ $vitim ? 'conectat' : 'neconfigurat (codul de conectare se pune în .env de echipa VITIM)' }}.</p>
<p class="small muted">Cheile publice fac parte din cod (config/argento.php) și pot fi schimbate doar printr-o actualizare semnată cu o cheie deja acceptată. Procedura de recuperare dacă panoul nu mai pornește: docs/ACTUALIZARI.md.</p></div>
@endsection
