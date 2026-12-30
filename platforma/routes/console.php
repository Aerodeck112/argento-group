<?php

use App\Models\AuditLog;
use App\Models\User;
use App\Services\Ai\Assistant;
use App\Services\BackupService;
use App\Services\Mail\Outbox;
use App\Services\Updates\Installer;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;

Artisan::command('argento:mail', function () {
    [$sent, $failed] = app(Outbox::class)->process(50);
    $this->info("Emailuri trimise: $sent, eșuate: $failed");
})->purpose('Trimite emailurile din coadă (cu reîncercare)');

Artisan::command('argento:prune', function () {
    $ai = Assistant::prune();
    $tmp = 0;
    foreach (glob(storage_path('app/private/tmp/*'), GLOB_ONLYDIR) ?: [] as $dir) {
        if (filemtime($dir) < time() - 86400) {
            array_map('unlink', glob($dir.'/*') ?: []);
            @rmdir($dir);
            $tmp++;
        }
    }
    foreach (glob(Installer::workDir().'/pending-*.zip') ?: [] as $f) {
        if (filemtime($f) < time() - 86400) {
            @unlink($f);
        }
    }
    \App\Models\AuditLog::where('created_at', '<', now()->subDays((int) setting('security.audit_days', 365)))->delete();
    $this->info("Conversații AI șterse: $ai, directoare temporare: $tmp");
})->purpose('Aplică retenția (AI, fișiere temporare, jurnal)');

Artisan::command('argento:backup {--type=complet}', function (BackupService $svc) {
    $b = $svc->create($this->option('type'), null, 'Backup din linia de comandă / cron');
    $svc->prune((int) setting('backups.keep', 10));
    $this->info('Backup creat și verificat: '.$b->filename);
})->purpose('Creează un backup verificat');

Artisan::command('argento:restore {file}', function (BackupService $svc) {
    $b = \App\Models\Backup::where('filename', basename($this->argument('file')))->first();
    if (! $b) {
        $path = BackupService::dir().'/'.basename($this->argument('file'));
        if (! is_file($path)) {
            $this->error('Fișierul nu există în '.BackupService::dir());

            return 1;
        }
        $b = \App\Models\Backup::create(['filename' => basename($path), 'type' => 'incarcat', 'status' => 'ok', 'size' => filesize($path), 'sha256' => hash_file('sha256', $path)]);
    }
    if (! $this->confirm('Restaurez '.$b->filename.'? Datele curente vor fi înlocuite (se face întâi un backup de siguranță).')) {
        return 0;
    }
    $safety = $svc->restore($b);
    $this->info('Restaurare finalizată. Backup de siguranță: '.$safety->filename);
})->purpose('Restaurează un backup (bază de date + fișiere)');

Artisan::command('argento:update {package}', function (Installer $installer) {
    $rec = $installer->install($this->argument('package'), null);
    AuditLog::record('actualizare.instalata_cli', $rec, ['din' => $rec->version_from, 'in' => $rec->version_to]);
    $this->info('Instalat: '.$rec->version_from.' → '.$rec->version_to);
})->purpose('Instalează un pachet de actualizare semnat (alternativă la panou)');

Artisan::command('argento:admin {email} {--name=Administrator}', function () {
    $email = Str::lower($this->argument('email'));
    $password = Str::password(20, true, true, false);
    $user = User::firstOrNew(['email' => $email]);
    $user->forceFill(['name' => $user->name ?? $this->option('name'), 'role' => 'admin', 'is_active' => true, 'password' => Hash::make($password),
        'two_factor_secret' => null, 'two_factor_confirmed_at' => null, 'two_factor_recovery_codes' => null])->save();
    \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();
    AuditLog::record('utilizator.admin_cli', $user, ['email' => $email]);
    $this->warn('Parolă temporară (afișată o singură dată): '.$password);
    $this->info('La autentificare se configurează din nou 2FA.');
})->purpose('Recuperare acces: creează/resetează un administrator (parolă nouă, 2FA resetat)');

Artisan::command('argento:prospect', function (\App\Services\Prospecting\Engine $engine) {
    $n = $engine->process();
    $this->info("Site-uri analizate: $n");
})->purpose('Avansează căutările de firme în loturi scurte (robots.txt, pauze între cereri)');

Artisan::command('argento:outreach', function (\App\Services\Prospecting\Outreach $outreach) {
    $n = $outreach->process(20);
    $this->info("Trimise: {$n['trimis']}, simulate: {$n['simulat']}, excluse la verificare: {$n['exclus']}");
})->purpose('Procesează mesajele de campanie programate (cu verificarea eligibilității chiar înainte de trimitere)');

Artisan::command('argento:updates', function (Installer $installer) {
    if ($done = $installer->finishManualUpdate()) {
        $this->info("Actualizare manuală {$done->version_from} → {$done->version_to}: {$done->status}");
    }
    if ($n = $installer->sweep()) {
        $this->warn("Încercări întrerupte închise: {$n}");
    }
    if ($rec = $installer->runQueued()) {
        $this->info("Actualizarea {$rec->version_from} → {$rec->version_to}: {$rec->status}");
    }
    // Regulile de securitate din .htaccess (inclusiv HTTPS, după ce APP_URL devine https); scrie doar dacă s-a schimbat ceva.
    if (app()->isProduction()) {
        foreach (\App\Support\HtaccessGuard::apply() as $file => $state) {
            if ($state === 'actualizat') {
                $this->info('Reguli de securitate actualizate în '.str_replace(base_path().'/', '', $file));
            }
        }
    }
    // versiunea nouă de la sursa online (cel mult o cerere la 6 ore; rezultatul e ținut în cache)
    if (\App\Services\Updates\Feed::enabled() && ! cache()->has('updates:feed')) {
        try {
            if ($rel = app(\App\Services\Updates\Feed::class)->latest()) {
                if (version_compare($rel['version'], config('argento.version'), '>')) {
                    $this->info('Versiune nouă disponibilă: '.$rel['version'].' (Administrare → Actualizări).');
                }
            }
        } catch (\Throwable $e) {
            cache()->put('updates:feed', ['version' => '', 'checked_at' => time()], now()->addHour());
        }
    }
    // după o actualizare finalizată din panou (pagină web), cache-urile se regenerează aici;
    // la fel după o modificare a .env din cPanel (altfel configurația din cache ar ignora-o)
    $cfg = base_path('bootstrap/cache/config.php');
    $env = base_path('.env');
    if (app()->isProduction() && (! is_file($cfg) || (is_file($env) && filemtime($env) > filemtime($cfg)))) {
        $this->call('optimize');
        $this->info('Configurația a fost reîncărcată.');
    }
})->purpose('Instalează actualizarea programată din panou și închide încercările oprite de server');

Schedule::command('argento:mail')->everyMinute()->withoutOverlapping();
Schedule::command('argento:prospect')->everyMinute()->withoutOverlapping(15);
Schedule::command('argento:outreach')->everyFiveMinutes()->withoutOverlapping(10);
Schedule::command('argento:prune')->dailyAt('03:10');
Schedule::command('argento:backup')->dailyAt('02:40')->withoutOverlapping();
// Actualizările confirmate în panou rulează de aici, fără limita de timp a paginii web.
Schedule::command('argento:updates')->everyMinute()->withoutOverlapping(120);
// Semnalul orar către panoul VITIM AI; nu face nimic fără cod de conectare.
Schedule::call(fn () => \App\Support\Vitim::heartbeat())->hourly()->name('vitim-semnal')->withoutOverlapping(5);
