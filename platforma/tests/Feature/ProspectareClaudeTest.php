<?php

namespace Tests\Feature;

use Anthropic\Client;
use App\Models\ProspectSearch;
use App\Models\Setting;
use App\Services\Ai\Assistant;
use App\Services\Prospecting\Providers;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Sursa de prospectare „claude”: căutare pe web cu Claude, cu răspunsurile API-ului simulate. */
class ProspectareClaudeTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Assistant::$clientFactory = null;
        parent::tearDown();
    }

    private function message(string $stop, array $content, int $searches = 0): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'id' => 'msg_'.uniqid(), 'type' => 'message', 'role' => 'assistant', 'model' => 'claude-opus-5-5',
            'content' => $content, 'stop_reason' => $stop, 'stop_sequence' => null,
            'usage' => ['input_tokens' => 1200, 'output_tokens' => 300, 'cache_creation_input_tokens' => 0, 'cache_read_input_tokens' => 0,
                'server_tool_use' => ['web_search_requests' => $searches, 'web_fetch_requests' => 0]],
        ]));
    }

    public function test_claude_finds_official_sites_and_its_cost_enters_the_ai_budget(): void
    {
        Setting::flush();
        $this->assertFalse(Providers::configured('claude'));
        Setting::put('ai.api_key', 'sk-ant-test', true);
        $this->assertTrue(Providers::configured('claude'));

        $history = [];
        $json = json_encode(['companies' => [
            ['name' => 'Tablouri SRL', 'website' => 'https://www.tablouri-exemplu.ro/despre', 'country' => 'RO', 'why' => 'Produce carcase metalice'],
            ['name' => 'Dublură', 'website' => 'https://www.tablouri-exemplu.ro', 'country' => 'RO', 'why' => 'același site'],
            ['name' => 'Fără site', 'website' => 'nu are', 'country' => 'RO', 'why' => '-'],
        ]]);
        $mock = new MockHandler([
            // prima tură se oprește după o căutare (pause_turn), a doua întoarce lista
            $this->message('pause_turn', [['type' => 'server_tool_use', 'id' => 'srvtoolu_1', 'name' => 'web_search', 'input' => ['query' => 'producători tablouri electrice România']]], 1),
            $this->message('end_turn', [['type' => 'text', 'text' => "Am găsit:\n".$json]], 2),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));
        Assistant::$clientFactory = fn () => new Client(apiKey: 'sk-ant-test', requestOptions: ['transporter' => new \GuzzleHttp\Client(['handler' => $stack]), 'maxRetries' => 0]);

        $s = ProspectSearch::create(['name' => 'Tablouri RO', 'countries' => ['RO'], 'industries' => ['echipamente_electrice'], 'provider' => 'claude', 'max_results' => 10,
            'profile' => 'producători de tablouri electrice']);
        $this->assertSame(['https://www.tablouri-exemplu.ro'], app(Providers::class)->sites($s));

        $this->assertCount(2, $history);
        $first = json_decode((string) $history[0]['request']->getBody(), true);
        $this->assertSame('web_search_20260318', $first['tools'][0]['type']);
        $this->assertStringContainsString('RO', $first['messages'][0]['content']);
        $second = json_decode((string) $history[1]['request']->getBody(), true);
        $this->assertSame('assistant', $second['messages'][1]['role']); // tura întreruptă se retrimite neschimbată
        $this->assertSame('server_tool_use', $second['messages'][1]['content'][0]['type']);
        // tokeni + 3 căutări (0,03 USD) în bugetul AI
        $this->assertGreaterThan(30_000, (int) \DB::table('ai_usage_daily')->sum('cost_micro_usd'));
    }

    public function test_form_offers_ai_search_by_default_and_needs_no_site_list(): void
    {
        Setting::flush();
        $u = \App\Models\User::forceCreate(['password_changed_at' => now(), 'name' => 'Admin Test', 'email' => 'admin@example.test', 'password' => bcrypt('x'), 'role' => 'admin', 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
        $as = fn () => $this->actingAs($u)->withSession(['admin.2fa_passed' => $u->id, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
        $as()->get(route('admin.prospects.searches'))->assertOk()->assertSee('Căutare cu AI – Claude caută pe web (cheia din Asistent AI) (neconfigurat)', false);
        // setările de prospectare se găsesc din meniu, iar avertismentul spune ce condiție lipsește
        $as()->get(route('admin.prospects.searches'))->assertSee(route('admin.settings.edit', 'prospecting'), false)
            ->assertSee('OUTREACH_REAL_SENDING=true', false)->assertSee('lipsește');
        $as()->get(route('admin.settings.edit', 'prospecting'))->assertOk()->assertSee('Permite trimiterea reală a campaniilor aprobate');

        Setting::put('ai.api_key', 'sk-ant-test', true);
        $html = $as()->get(route('admin.prospects.searches'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<option value="claude"\s+selected/', $html);
        $as()->post(route('admin.prospects.searches.store'), ['name' => 'Carcase RO', 'countries' => 'ro', 'provider' => 'claude', 'max_results' => 10])
            ->assertSessionHasNoErrors();
        $this->assertSame('claude', ProspectSearch::firstOrFail()->provider);
    }

    public function test_budget_limit_stops_the_search_with_a_clear_message(): void
    {
        Setting::put('ai.api_key', 'sk-ant-test', true);
        Setting::put('ai.daily_budget_usd', 0);
        $s = ProspectSearch::create(['name' => 'x', 'countries' => ['RO'], 'provider' => 'claude', 'max_results' => 5]);
        $this->expectExceptionMessage('Bugetul AI');
        app(Providers::class)->sites($s);
    }
}
