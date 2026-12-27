<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SecurityController extends Controller
{
    public function index(Request $request)
    {
        $sessions = DB::table('sessions')->whereNotNull('user_id')->orderByDesc('last_activity')->limit(100)->get();
        $users = User::whereIn('id', $sessions->pluck('user_id'))->get()->keyBy('id');

        return view('admin.system.security', [
            'checks' => $this->checks($request),
            'sessions' => $sessions,
            'users' => $users,
            'failures' => AuditLog::whereIn('action', ['autentificare.esuata', 'autentificare.blocata', '2fa.esuat', 'confirmare.esuata'])->latest('id')->limit(40)->get(),
        ]);
    }

    public function update(Request $request)
    {
        $d = $request->validate(['idle_minutes' => 'required|integer|min:5|max:240']);
        Setting::put('security.idle_minutes', (int) $d['idle_minutes']);
        AuditLog::record('securitate.setari', null, $d);

        return back()->with('status', 'Setările de securitate au fost salvate.');
    }

    /** $ref este amprenta HMAC a sesiunii: identificatorii reali de sesiune nu apar în pagină sau în URL. */
    public function revoke(Request $request, string $ref)
    {
        $id = DB::table('sessions')->pluck('id')->first(fn ($sid) => hash_equals(hash_hmac('sha256', $sid, config('app.key')), $ref));
        abort_if($id === null, 404);
        abort_if($id === $request->session()->getId(), 422, 'Pentru sesiunea curentă folosiți Ieșire.');
        DB::table('sessions')->where('id', $id)->delete();
        AuditLog::record('securitate.sesiune_revocata', null, ['sesiune' => substr(hash('sha256', $id), 0, 12)]);

        return back()->with('status', 'Sesiunea a fost închisă.');
    }

    private function checks(Request $request): array
    {
        $c = [];
        $c[] = ['HTTPS', $request->isSecure(), $request->isSecure() ? 'Conexiune securizată.' : 'Site-ul nu rulează pe HTTPS. Activați certificatul SSL din cPanel (AutoSSL / Let\'s Encrypt).'];
        $c[] = ['Mod depanare dezactivat', ! config('app.debug'), config('app.debug') ? 'APP_DEBUG=true expune detalii tehnice. Setați APP_DEBUG=false în .env.' : 'OK'];
        $c[] = ['Mediu producție', app()->environment('production'), 'APP_ENV='.app()->environment()];
        $c[] = ['Cookie de sesiune securizat', (bool) config('session.secure') || ! $request->isSecure(), config('session.secure') ? 'Secure + HttpOnly' : 'Setați SESSION_SECURE_COOKIE=true'];
        $c[] = ['Instalator blocat', is_file(base_path('install.lock')) || ! is_file(base_path('install.php')), is_file(base_path('install.php')) ? 'install.php există – este blocat de install.lock; puteți șterge fișierul.' : 'install.php a fost eliminat.'];
        $c[] = ['Administratori cu 2FA', User::where('is_active', true)->get()->every->hasTwoFactor(), 'Toate conturile active trebuie să aibă 2FA; cele fără 2FA nu pot accesa panoul.'];
        $c[] = ['PHP suportat', version_compare(PHP_VERSION, '8.3.0', '>='), 'PHP '.PHP_VERSION];
        $proxies = strtolower(trim((string) config('argento.trusted_proxies', 'local')));
        $c[] = ['Adresa IP a vizitatorilor nu poate fi falsificată', ! in_array($proxies, ['*', '**'], true), in_array($proxies, ['*', '**'], true) ? 'TRUSTED_PROXIES=* acceptă X-Forwarded-For de la oricine: limitele de încercări pot fi ocolite. Folosiți local, cloudflare sau lista exactă.' : 'TRUSTED_PROXIES='.$proxies];
        $c[] = ['Adresa site-ului pe HTTPS (APP_URL)', str_starts_with((string) config('app.url'), 'https://'), 'APP_URL='.config('app.url').' – linkurile din emailuri se construiesc doar din această adresă.'];
        $c[] = ['Regulile de securitate din .htaccess', str_contains((string) @file_get_contents(public_path('.htaccess')), \App\Support\HtaccessGuard::END), 'Se aplică automat la actualizare și din cron.'];
        foreach (['/.env' => 'Fișierul .env', '/storage/logs/' => 'Directorul jurnalelor', '/vendor/composer/installed.json' => 'Fișierul dependențelor',
            '/composer.json' => 'composer.json', '/error_log' => 'Jurnalul de erori PHP', '/.git/config' => 'Depozitul git', '/storage/app/private/backups/' => 'Directorul backup-urilor'] as $path => $label) {
            $state = $this->notPublic($path);
            $c[] = [$label.' inaccesibil din web', $state === true, ($state === null ? 'Serverul nu s-a putut verifica singur (verificați manual): ' : 'Verificare HTTP pentru ').$path];
        }

        return $c;
    }

    /** true = blocat, false = expus, null = serverul nu s-a putut accesa singur (rezultat necunoscut, nu „OK”). */
    private function notPublic(string $path): ?bool
    {
        try {
            $r = Http::timeout(4)->withoutRedirecting()->get(rtrim(config('app.url'), '/').$path);

            return ! $r->successful();
        } catch (\Throwable) {
            return null;
        }
    }
}
