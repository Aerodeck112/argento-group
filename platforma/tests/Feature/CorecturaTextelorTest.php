<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\Page;
use App\Models\Section;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Migrarea de corectură a textelor în română: pe o instalare existentă înlocuiește doar textele rămase
 * exact ca la instalare; ce a schimbat echipa din panou și paginile în lucru rămân neatinse.
 */
class CorecturaTextelorTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function migrate(): void
    {
        (require database_path('migrations/2026_12_28_000100_corectura_texte_ro.php'))->up();
    }

    /** Pune înapoi textul de dinainte de corectură într-o secțiune care conține textul nou. */
    private function oldSection(string $new, string $old): Section
    {
        $s = Section::all()->first(fn ($s) => str_contains(json_encode($s->data, JSON_UNESCAPED_UNICODE), json_encode($new, JSON_UNESCAPED_UNICODE)));
        $this->assertNotNull($s, "Nicio secțiune cu „{$new}”.");
        $s->update(['data' => json_decode(str_replace(json_encode($new, JSON_UNESCAPED_UNICODE), json_encode($old, JSON_UNESCAPED_UNICODE), json_encode($s->data, JSON_UNESCAPED_UNICODE)), true)]);
        $s->page->refresh()->publish(null);

        return $s->refresh();
    }

    public function test_replaces_only_untouched_texts(): void
    {
        $map = require database_path('content/corecturi/2026-12-28-ro.php');
        $this->assertSame('Desenul de execuție', $map['Desenul 2D']);
        ob_start();

        // 1. secțiune neatinsă din panou: se corectează, iar versiunea publicată urmează
        $s = $this->oldSection('Desenul de execuție', 'Desenul 2D');
        // 2. aceeași corectură într-o pagină cu modificări nepublicate: nu se atinge
        $draft = $this->oldSection('Director tehnic de producție', 'Director tehnic producție');
        $draft->page->update(['has_unpublished_changes' => true]);
        // 3. o afirmație editată din panou rămâne cum a scris-o echipa
        $claim = Claim::where('statement', '!=', '')->first();
        $claim->update(['statement' => 'Text scris de echipă în panou.']);
        // 4. tehnologie (JSON pe limbi): textul vechi se corectează doar în română
        $t = Technology::where('key', 'stantare-progresiva')->first();
        $i18n = $t->i18n;
        $i18n['ro']['answers']['intake']['checklist'][4] = 'Termenul dorit';
        $t->update(['i18n' => $i18n]);

        $this->migrate();
        ob_end_clean();

        $this->assertStringContainsString('Desenul de execuție', json_encode($s->refresh()->data, JSON_UNESCAPED_UNICODE));
        $this->assertStringNotContainsString('"Desenul 2D"', json_encode($s->data, JSON_UNESCAPED_UNICODE));
        $this->assertStringContainsString('Desenul de execuție', json_encode(Page::find($s->page_id)->published_data, JSON_UNESCAPED_UNICODE));

        $this->assertStringContainsString('"Director tehnic producție"', json_encode($draft->refresh()->data, JSON_UNESCAPED_UNICODE));
        $this->assertSame('Text scris de echipă în panou.', $claim->refresh()->statement);
        $this->assertSame('Termenul de livrare dorit', $t->refresh()->i18n['ro']['answers']['intake']['checklist'][4]);

        // a doua rulare nu mai schimbă nimic
        ob_start();
        $this->migrate();
        $this->assertStringContainsString(': 0 câmpuri', ob_get_clean());
    }

    public function test_0_2_5_corrects_the_stamping_slot_label_but_not_the_glossary_term(): void
    {
        $t = Technology::where('key', 'stantare-progresiva')->firstOrFail();
        $raw = json_encode($t->getAttributes()['i18n'] ? json_decode($t->getAttributes()['i18n'], true) : [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->assertStringContainsString('Fantă perforată', $raw);
        \DB::table('technologies')->where('id', $t->id)->update(['i18n' => str_replace(['Fantă perforată', 'Perforare fantă'], ['Decupare (fantă)', 'Decupare'], $raw)]);
        (require database_path('migrations/2026_12_29_000100_corecturi_0_2_5.php'))->up();
        $after = \DB::table('technologies')->where('id', $t->id)->value('i18n');
        $this->assertStringContainsString('Fantă perforată', $after);
        $this->assertStringNotContainsString('Decupare', $after);
        $glossary = Section::all()->first(fn ($s) => str_contains(json_encode($s->data, JSON_UNESCAPED_UNICODE), '"term":"Decupare"'));
        $this->assertNotNull($glossary, 'termenul de glosar „Decupare” trebuie să rămână');
    }
}
