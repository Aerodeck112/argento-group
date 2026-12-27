<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Vitim;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Conectorul panoului VITIM AI legat de ARGENTO GROUP: comenzi semnate, remedieri doar pe paginile publice, semnalul orar. */
class VitimConnectorTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const KEY = 'cheie-site-test';

    private const SECRET = 'secret-site-test-0123456789';

    protected function setUp(): void
    {
        parent::setUp();
        @unlink(storage_path('app/vitim.json'));
        Vitim::forget();
    }

    protected function tearDown(): void
    {
        @unlink(storage_path('app/vitim.json'));
        Vitim::forget();
        parent::tearDown();
    }

    private function connect(): void
    {
        $json = json_encode(['u' => 'https://ai.vitim.test', 'k' => self::KEY, 's' => self::SECRET]);
        config(['services.vitim.code' => 'VITIM1-'.rtrim(strtr(base64_encode($json), '+/', '-_'), '=')]);
    }

    private function command(array $payload, ?string $secret = null, ?string $nonce = null)
    {
        $body = json_encode($payload);
        $ts = (string) time();
        $nonce ??= bin2hex(random_bytes(12));

        return $this->call('POST', '/vitim/command', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_VITIM_KEY' => self::KEY,
            'HTTP_X_VITIM_TIMESTAMP' => $ts,
            'HTTP_X_VITIM_NONCE' => $nonce,
            'HTTP_X_VITIM_SIGNATURE' => hash_hmac('sha256', $ts.'.'.$nonce.'.'.$body, $secret ?? self::SECRET),
        ], $body);
    }

    public function test_without_connection_code_nothing_happens(): void
    {
        Http::fake();
        $this->command(['action' => 'scan'])->assertStatus(401);
        $this->get('/llms.txt')->assertNotFound();
        $this->assertFalse(Vitim::heartbeat());
        $this->assertFalse(Vitim::lead(['email' => 'test@example.com']));
        Http::assertNothingSent();
        $this->get('/')->assertOk();
    }

    public function test_signed_command_passes_without_csrf_and_only_once(): void
    {
        $this->connect();
        $nonce = 'abcdefghij0123456789';
        $this->command(['action' => 'scan'], null, $nonce)->assertOk()->assertJson(['ok' => true]);
        // aceeași cerere semnată, trimisă din nou, este refuzată
        $this->command(['action' => 'scan'], null, $nonce)->assertStatus(401);
    }

    public function test_unsigned_or_wrongly_signed_command_is_refused(): void
    {
        $this->connect();
        $this->postJson('/vitim/command', ['action' => 'scan'])->assertStatus(401);
        $this->command(['action' => 'scan'], 'alt-secret')->assertStatus(401);
        $this->command(['action' => 'sterge-tot'])->assertStatus(422);
    }

    public function test_remote_fixes_can_be_switched_off(): void
    {
        $this->connect();
        config(['services.vitim.remote_fixes' => false]);
        $this->command(['action' => 'seo_fix', 'target' => 'meta', 'data' => []])->assertStatus(403);
    }

    public function test_fixes_never_duplicate_existing_tags_and_leave_admin_and_private_pages_alone(): void
    {
        $this->connect();
        $adminBefore = $this->get('/admin/autentificare')->getContent();
        $this->command(['action' => 'seo_fix', 'target' => 'title.meta.lang.viewport.alt.schema.llms',
            'data' => ['name' => 'ARGENTO GROUP', 'phone' => '+40 265 320 083']])->assertOk()->assertJsonPath('ok', true);
        Vitim::forget();

        // paginile publice au deja titlu, descriere, canonical, Open Graph și date structurate: nimic nu se dublează
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, '<title>'));
        $this->assertSame(1, preg_match_all('/<link[^>]+rel="canonical"/i', $html));
        $this->assertSame(1, preg_match_all('/<meta[^>]+name="description"/i', $html));
        $this->assertSame(1, preg_match_all('/<meta[^>]+property="og:title"/i', $html));
        $this->assertSame(1, preg_match_all('/<html[^>]*\slang=/i', $html));

        // administrarea și paginile văzute de un utilizator autentificat rămân neatinse
        $this->assertSame($this->stripTokens($adminBefore), $this->stripTokens($this->get('/admin/autentificare')->getContent()));
        $user = User::forceCreate(['password_changed_at' => now(), 'name' => 'Admin Test', 'email' => 'vitim-test@local.test', 'password' => bcrypt('x'), 'role' => 'admin', 'is_active' => true]);
        $withFixes = $this->actingAs($user)->get('/')->getContent();

        // llms.txt se servește din datele trimise de panou
        $this->get('/llms.txt')->assertOk()->assertSee('ARGENTO GROUP')->assertSee('+40 265 320 083');

        @unlink(storage_path('app/vitim.json'));
        Vitim::forget();
        $withoutFixes = $this->actingAs($user)->get('/')->getContent();
        $this->assertSame($this->stripTokens($withoutFixes), $this->stripTokens($withFixes));
    }

    public function test_heartbeat_is_signed_and_carries_no_personal_data(): void
    {
        $this->connect();
        Http::fake(['https://ai.vitim.test/*' => Http::response(['ok' => true])]);
        $this->assertTrue(Vitim::heartbeat());
        Http::assertSent(function ($request) {
            $data = json_decode($request->body(), true);

            return $request->url() === 'https://ai.vitim.test/connector/v1/heartbeat'
                && $request->hasHeader('X-Vitim-Signature')
                && $data['command_url'] === rtrim(config('app.url'), '/').'/vitim/command'
                && ! array_intersect(array_keys($data), ['email', 'phone', 'name', 'message']);
        });
    }

    public function test_quote_reaches_the_panel_without_files_and_only_when_connected(): void
    {
        $quote = \App\Models\QuoteRequest::forceCreate([
            'kind' => 'oferta', 'reference' => 'AG-TEST-1', 'name' => 'Ion Test', 'email' => 'ion@example.test', 'phone' => '+40 700 000 000',
            'company' => 'Firma Test', 'process' => 'stantare_progresiva', 'description' => 'Colțar din DC01, 2 mm.',
            'marketing_consent' => false, 'privacy_accepted_at' => now(), 'locale' => 'ro', 'status' => 'noua',
        ]);
        Http::fake(['https://ai.vitim.test/*' => Http::response(['ok' => true])]);

        \App\Http\Controllers\QuoteController::toVitim($quote); // fără cod: nimic
        Http::assertNothingSent();

        $this->connect();
        config(['services.vitim.leads' => false]);
        \App\Http\Controllers\QuoteController::toVitim($quote);
        Http::assertNothingSent();

        config(['services.vitim.leads' => true]);
        \App\Http\Controllers\QuoteController::toVitim($quote);
        Http::assertSent(function ($request) {
            $d = json_decode($request->body(), true);

            return $request->url() === 'https://ai.vitim.test/connector/v1/lead' && $request->hasHeader('X-Vitim-Signature')
                && $d['email'] === 'ion@example.test' && $d['intent'] === 'quote_request' && $d['ref'] === 'AG-TEST-1'
                && str_contains($d['message'], 'Ștanțare progresivă') && ! str_contains($request->body(), 'files');
        });
    }

    private function stripTokens(string $html): string
    {
        return (string) preg_replace(['/name="_token" value="[^"]+"/', '/nonce="[^"]+"/', '/content="[A-Za-z0-9]{40}"/'], '', $html);
    }
}
