<?php

namespace Tests\Feature;

use App\Models\MailOutbox;
use App\Models\RfqRoute;
use App\Models\Setting;
use App\Models\User;
use App\Services\BackupService;
use App\Services\Prospecting\HostGuard;
use App\Support\HtaccessGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** Regresii pentru constatările auditului de securitate (decembrie 2026). */
class SecuritateTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function user(string $email, array $over = []): User
    {
        return User::forceCreate(array_merge(['name' => 'Test', 'email' => $email, 'password' => bcrypt('Parola-Test-2026'), 'role' => 'admin', 'is_active' => true,
            'password_changed_at' => now(), 'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()], $over));
    }

    public function test_second_login_in_the_same_browser_does_not_inherit_the_first_accounts_2fa(): void
    {
        $a = $this->user('a@test.ro');
        $b = $this->user('b@test.ro');
        // A a trecut de 2FA; în același browser se autentifică B doar cu parola
        $this->actingAs($a)->withSession(['admin.2fa_passed' => $a->id, 'admin.last_seen' => time(), 'admin.confirmed_at' => time(), 'admin.login_at' => time()])
            ->post(route('admin.login.post'), ['email' => 'b@test.ro', 'password' => 'Parola-Test-2026'])->assertRedirect(route('admin.2fa.challenge'));
        $this->assertSame($b->id, auth()->id());
        $this->assertNull(session('admin.2fa_passed'));
        $this->assertNull(session('admin.confirmed_at'));
        $this->get('/admin')->assertRedirect(route('admin.2fa.challenge'));
    }

    public function test_2fa_flag_must_name_the_logged_in_user(): void
    {
        $a = $this->user('a@test.ro');
        $b = $this->user('b@test.ro');
        $this->actingAs($b)->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time()])->get('/admin')->assertRedirect(route('admin.2fa.challenge'));
        $this->actingAs($b)->withSession(['admin.2fa_passed' => $a->id, 'admin.last_seen' => time()])->get('/admin')->assertRedirect(route('admin.2fa.challenge'));
        $this->actingAs($b)->withSession(['admin.2fa_passed' => $b->id, 'admin.last_seen' => time()])->get('/admin')->assertOk();
    }

    public function test_moving_2fa_to_another_phone_needs_a_recent_confirmation(): void
    {
        $u = $this->user('a@test.ro');
        $s = ['admin.2fa_passed' => $u->id, 'admin.last_seen' => time(), 'admin.login_at' => time()];
        $this->actingAs($u)->withSession($s + ['admin.confirmed_at' => time() - 3600])->get(route('admin.2fa.setup'))->assertRedirect(route('admin.confirm'));
        $this->actingAs($u)->withSession($s + ['admin.confirmed_at' => time() - 3600])->post(route('admin.2fa.setup.post'), ['code' => '000000'])->assertForbidden();
        $this->actingAs($u)->withSession($s + ['admin.confirmed_at' => time()])->get(route('admin.2fa.setup'))->assertOk();
    }

    public function test_temporary_password_must_be_changed_and_sessions_expire_after_12_hours(): void
    {
        $u = $this->user('a@test.ro', ['password_changed_at' => null]);
        $s = ['admin.2fa_passed' => $u->id, 'admin.last_seen' => time(), 'admin.login_at' => time()];
        $this->actingAs($u)->withSession($s)->get('/admin')->assertRedirect(route('admin.account'));
        $this->actingAs($u)->withSession($s)->get(route('admin.account'))->assertOk();
        $u->forceFill(['password_changed_at' => now()])->save();
        $this->actingAs($u)->withSession(['admin.login_at' => time() - 13 * 3600] + $s)->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_2fa_attempt_limit_cannot_be_reset_with_another_email_field(): void
    {
        $u = $this->user('a@test.ro');
        $s = ['admin.last_seen' => time(), 'admin.login_at' => time()];
        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($u)->withSession($s)->post(route('admin.2fa.challenge.post'), ['code' => '000000', 'email' => 'altul'.$i.'@x.ro']);
        }
        $this->actingAs($u)->withSession($s)->post(route('admin.2fa.challenge.post'), ['code' => '000000', 'email' => 'nou@x.ro'])
            ->assertSessionHasErrors();
        $this->assertTrue(\Illuminate\Support\Facades\RateLimiter::tooManyAttempts('admin-2fa:u'.$u->id, 5));
    }

    public function test_forwarded_headers_from_the_internet_are_ignored(): void
    {
        Route::get('/_test/ip', fn (Request $r) => response()->json(['ip' => $r->ip(), 'url' => url('/x'), 'secure' => $r->isSecure()]));
        $r = $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->withHeaders(['X-Forwarded-For' => '1.2.3.4', 'X-Forwarded-Host' => 'evil.example'])->getJson('/_test/ip');
        $this->assertSame('198.51.100.7', $r->json('ip'));
        $this->assertStringNotContainsString('evil.example', $r->json('url'));
    }

    public function test_links_are_built_from_app_url_not_from_the_host_header(): void
    {
        $host = parse_url(config('app.url'), PHP_URL_HOST);
        $html = $this->withHeaders(['Host' => 'evil.example', 'X-Forwarded-Host' => 'evil.example'])->get('/')->getContent();
        $this->assertStringNotContainsString('evil.example', $html);
        $this->assertStringContainsString('//'.$host, $html);
        $this->assertStringNotContainsString('evil.example', $this->withHeaders(['Host' => 'evil.example'])->get('/sitemap.xml')->getContent());
    }

    public function test_every_request_reaches_the_general_inbox_even_if_a_route_is_redirected(): void
    {
        Setting::put('notifications.recipients', ['contact@argentometal.ro']);
        RfqRoute::query()->update(['notify_email' => 'deviat@example.org']);
        $this->post('/solicita-oferta', ['_t' => Crypt::encryptString((string) (time() - 10)), 'name' => 'Ion Test', 'email' => 'ion@example.com',
            'entry' => 'desen', 'description' => 'Console ștanțate, 5000 buc.', 'privacy' => '1'])->assertRedirect();
        $this->assertTrue(MailOutbox::where('to_email', 'contact@argentometal.ro')->exists());
    }

    public function test_confirmation_emails_to_one_address_are_capped(): void
    {
        for ($i = 0; $i < 5; $i++) {
            \Illuminate\Support\Facades\RateLimiter::clear('quote:'.\App\Support\FormGuard::ipHash(request()));
            $this->post('/mesaj', ['_t' => Crypt::encryptString((string) (time() - 10)), 'name' => 'Ion Test', 'email' => 'victima@example.com',
                'description' => 'Mesaj de test numărul '.$i.' pentru limită.', 'message' => 'Mesaj de test numărul '.$i.' pentru limită.', 'privacy' => '1', '_idem' => str_repeat((string) $i, 24)]);
        }
        $this->assertLessThanOrEqual(3, MailOutbox::where('template', 'client_confirmation')->where('to_email', 'victima@example.com')->count());
    }

    public function test_list_values_in_text_fields_do_not_crash_the_forms(): void
    {
        $this->get('/solicita-oferta?proces[]=x&intrare[]=y')->assertOk();
        foreach (['_locale', '_idem', 'website', '_t'] as $field) {
            $r = $this->post('/solicita-oferta', [$field => ['x'], 'name' => 'Ion', 'email' => 'ion@example.com', 'entry' => 'desen', 'description' => 'Descriere suficient de lungă', 'privacy' => '1']);
            $this->assertLessThan(500, $r->status(), $field);
        }
        $this->get('/health?token[]=x')->assertOk();
    }

    public function test_robots_and_sitemap_do_not_open_sessions(): void
    {
        $before = \DB::table('sessions')->count();
        $this->get('/robots.txt')->assertOk()->assertCookieMissing(config('session.cookie'));
        $this->get('/sitemap.xml')->assertOk();
        $this->assertSame($before, \DB::table('sessions')->count());
    }

    public function test_backup_restore_accepts_only_dump_statements_and_safe_files(): void
    {
        $svc = app(BackupService::class);
        $this->assertCount(2, $svc->sqlStatements("-- ARGENTO dump\nSET NAMES utf8mb4;\nDROP TABLE IF EXISTS `pages`;\n"));
        foreach (["GRANT ALL ON *.* TO 'x'@'%'", "SELECT 1 INTO OUTFILE '/tmp/x'", 'CREATE TRIGGER t BEFORE INSERT ON pages FOR EACH ROW SET @a=1',
            "CREATE TABLE `x` (a int) DATA DIRECTORY='/tmp'", 'INSERT INTO `users` (`id`) SELECT 1', "-- comentariu\nDROP DATABASE argento"] as $bad) {
            try {
                $svc->sqlStatements($bad.";\n");
                $this->fail('Instrucțiune acceptată: '.$bad);
            } catch (\RuntimeException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertTrue($svc->restorable('public/media/2026/piesa.webp'));
        $this->assertTrue($svc->restorable('storage/app/private/cereri/1/desen.step'));
        foreach (['public/media/.htaccess', 'public/media/x.php.jpg', 'public/media/a.svg', 'public/index.php', 'storage/app/private/backups/a.zip', '../.env', 'storage/app/private/.user.ini'] as $bad) {
            $this->assertFalse($svc->restorable($bad), $bad);
        }
    }

    public function test_ssrf_guard_blocks_internal_addresses_in_every_form(): void
    {
        foreach (['127.0.0.1', '10.0.0.1', '169.254.169.254', '100.64.0.1', '::1', '::ffff:127.0.0.1', '::ffff:a00:1', '64:ff9b::a9fe:a9fe', '2002:7f00:1::', 'fd12::1', 'fe80::1', '0.0.0.0'] as $ip) {
            $this->assertFalse(HostGuard::isPublicIp($ip), $ip);
        }
        $this->assertTrue(HostGuard::isPublicIp('93.184.216.34'));
        $this->assertTrue(HostGuard::isPublicIp('2606:4700::1111'));
        $this->assertFalse(app(HostGuard::class)->allows('http://[::ffff:127.0.0.1]/'));
    }

    public function test_safe_url_rejects_protocol_relative_and_backslash_tricks(): void
    {
        foreach (['//evil.com', '/\\evil.com', 'javascript:alert(1)', "/a\nb", 'data:text/html,x'] as $bad) {
            $this->assertSame('#', safe_url($bad), $bad);
        }
        $this->assertSame('/contact', safe_url('/contact'));
        $this->assertSame('https://argento-group.com/', safe_url('https://argento-group.com/'));
    }

    public function test_htaccess_block_is_idempotent_and_keeps_the_rest_of_the_file(): void
    {
        $f = tempnam(sys_get_temp_dir(), 'ht');
        file_put_contents($f, "# cPanel PHP handler\nAddHandler application/x-httpd-ea-php83 .php\n");
        $this->assertSame('actualizat', HtaccessGuard::write($f, HtaccessGuard::public(true)));
        $this->assertSame('neschimbat', HtaccessGuard::write($f, HtaccessGuard::public(true)));
        $this->assertSame('actualizat', HtaccessGuard::write($f, HtaccessGuard::public(false)));
        $txt = file_get_contents($f);
        $this->assertSame(1, substr_count($txt, HtaccessGuard::BEGIN));
        $this->assertStringContainsString('AddHandler application/x-httpd-ea-php83 .php', $txt);
        $this->assertStringNotContainsString('RewriteRule ^ https://', $txt);
        $this->assertStringContainsString('error_log', $txt);
        unlink($f);
    }
}
