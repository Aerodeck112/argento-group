<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Updates\Feed;
use App\Services\Updates\Installer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use ZipArchive;

/** Actualizarea din panou: versiunea nouă se găsește online, se descarcă și trece prin verificarea semnăturii. */
class UpdateFeedTest extends TestCase
{
    use RefreshDatabase;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();
        $kp = sodium_crypto_sign_keypair();
        $this->secret = sodium_crypto_sign_secretkey($kp);
        config(['argento.version' => '0.2.9', 'argento.updates.feed' => 'https://github.com/exemplu/argento/releases',
            'argento.updates.public_keys' => ['test-key' => base64_encode(sodium_crypto_sign_publickey($kp))]]);
        Cache::forget('updates:feed');
    }

    private function package(string $version, ?string $secret = null): string
    {
        $files = ['app/FeedTest.php' => '<?php // '.$version];
        $json = json_encode(['format' => 1, 'app' => 'argento', 'key_id' => 'test-key', 'version' => $version, 'min_from' => '0.2.3', 'php_min' => '8.3.0',
            'changelog' => 'Versiunea '.$version, 'files' => array_map(fn ($c) => hash('sha256', $c), $files), 'delete' => []]);
        $path = tempnam(sys_get_temp_dir(), 'pkg');
        $z = new ZipArchive;
        $z->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $z->addFromString('manifest.json', $json);
        $z->addFromString('manifest.sig', base64_encode(sodium_crypto_sign_detached($json, $secret ?? $this->secret)));
        foreach ($files as $rel => $c) {
            $z->addFromString('files/'.$rel, $c);
        }
        $z->close();

        return (string) file_get_contents($path);
    }

    private function fakeRelease(string $version, string $zip, ?string $announcedSha = null): void
    {
        Http::fake([
            'github.com/exemplu/argento/releases/latest/download/latest.json' => Http::response(['version' => $version, 'file' => "argento-group-update-$version.zip",
                'sha256' => $announcedSha ?? hash('sha256', $zip), 'size' => strlen($zip), 'notes' => 'Ce e nou în '.$version]),
            "github.com/exemplu/argento/releases/download/v$version/*" => Http::response($zip),
        ]);
    }

    private function admin()
    {
        $u = User::where('email', 'admin@example.test')->first() ?? User::forceCreate(['password_changed_at' => now(), 'name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('x'), 'role' => 'admin', 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);

        return $this->actingAs($u)->withSession(['admin.2fa_passed' => $u->id, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    public function test_new_version_is_announced_downloaded_verified_and_waits_for_confirmation(): void
    {
        $this->fakeRelease('0.3.0', $this->package('0.3.0'));
        $this->admin()->post(route('admin.updates.check'))->assertSessionHas('status', 'Versiunea 0.3.0 este disponibilă.');
        $this->admin()->get(route('admin.updates.index'))->assertSee('Versiunea 0.3.0 este disponibilă.')->assertSee('Ce e nou în 0.3.0');

        $this->admin()->post(route('admin.updates.download'))->assertRedirect(route('admin.updates.review'));
        $this->admin()->get(route('admin.updates.review'))->assertOk()->assertSee('0.3.0');
        $this->assertFileDoesNotExist(base_path('app/FeedTest.php')); // nimic instalat fără parolă și 2FA
        $this->assertSame([], glob(Installer::workDir().'/incoming/*.part') ?: []);
    }

    public function test_package_signed_with_an_unknown_key_is_rejected(): void
    {
        $this->fakeRelease('0.3.0', $this->package('0.3.0', sodium_crypto_sign_secretkey(sodium_crypto_sign_keypair())));
        $this->admin()->post(route('admin.updates.download'))->assertSessionHas('error', fn ($m) => str_contains($m, 'Semnătura nu este validă'));
    }

    public function test_download_different_from_announcement_is_refused(): void
    {
        $this->fakeRelease('0.3.0', $this->package('0.3.0'), str_repeat('a', 64));
        $this->admin()->post(route('admin.updates.download'))->assertSessionHas('error', fn ($m) => str_contains($m, 'nu corespunde'));
    }

    public function test_up_to_date_site_says_so(): void
    {
        $this->fakeRelease('0.2.9', $this->package('0.2.9'));
        $this->admin()->post(route('admin.updates.check'))->assertSessionHas('status', 'Aveți ultima versiune (0.2.9).');
        $this->assertNull(app(Feed::class)->available());
    }
}
