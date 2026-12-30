<nav class="btn-row" aria-label="Prospectare" style="margin-bottom:1.25rem">
@foreach ([['admin.prospects.index', 'Firme identificate'], ['admin.prospects.searches', 'Căutări'], ['admin.campaigns.index', 'Campanii'], ['admin.prospects.suppressions', 'Listă de excludere'], ['admin.prospects.rules', 'Reguli de contact']] as [$r, $l])
    <a class="btn btn--sm {{ request()->routeIs($r) ? 'btn--dark' : 'btn--line' }}" href="{{ route($r) }}" @if (request()->routeIs($r)) aria-current="page" @endif>{{ $l }}</a>
@endforeach
@if (auth()->user()->can_('users'))
    <a class="btn btn--sm btn--line" href="{{ route('admin.settings.edit', 'prospecting') }}">Setări prospectare</a>
@endif
</nav>
@unless (\App\Services\Prospecting\Outreach::realSending())
@php
    $conds = [
        ['Site-ul rulează în producție (APP_ENV=production în .env)', app()->environment('production')],
        ['OUTREACH_REAL_SENDING=true în fișierul .env de pe server (cPanel → File Manager, folderul aplicației)', (bool) config('argento.prospecting.real_sending')],
        ['Bifa „Permite trimiterea reală a campaniilor aprobate” din Setări prospectare', (bool) setting('prospecting.real_sending_enabled')],
    ];
@endphp
<div class="alert alert--warn">Trimiterea reală este <strong>dezactivată</strong>. Campaniile rulează în simulare: fiecare verificare se face, dar niciun mesaj nu pleacă. Pentru activare trebuie îndeplinite toate trei condițiile:
    <ul style="margin:.5rem 0 0 1.1rem">
        @foreach ($conds as [$text, $ok])<li>{{ $ok ? '✔' : '✘' }} {{ $text }}{{ $ok ? '' : ' – lipsește' }}</li>@endforeach
    </ul>
    @if (auth()->user()->can_('users'))<p style="margin:.5rem 0 0"><a href="{{ route('admin.settings.edit', 'prospecting') }}">Deschide Setări prospectare</a>. După ce modificați .env, schimbarea se aplică singură în cel mult un minut.</p>@endif
</div>
@endunless
