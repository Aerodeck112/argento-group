<?php

namespace App\Services\Prospecting;

use App\Models\ProspectSearch;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Sursele căutării. „urls”: site-urile oficiale ale firmelor, date de operator (de exemplu dintr-un director permis)
 * (funcționează fără nicio cheie). „brave”: Brave Search API, cu cheia salvată doar pe server. „claude”: Claude caută pe
 * web firme potrivite și propune site-urile lor oficiale; fiecare site trece apoi prin aceeași analiză cu dovezi.
 * Rezultatul e o listă de site-uri (origini) de analizat; nimic nu se contactează aici.
 */
class Providers
{
    public const LABELS = [
        'urls' => 'Listă de site-uri oficiale ale firmelor (fără cheie)',
        'claude' => 'Căutare cu AI – Claude caută pe web (cheia din Asistent AI)',
        'brave' => 'Brave Search API (cheie în Setări → Prospectare)',
    ];

    public static function configured(string $provider): bool
    {
        return match ($provider) {
            'urls' => true,
            'brave' => (bool) setting('prospecting.brave_key'),
            'claude' => \App\Services\Ai\Assistant::configured(),
            default => false,
        };
    }

    /** @return string[] origini https://host */
    public function sites(ProspectSearch $s): array
    {
        $urls = match ($s->provider) {
            'urls' => preg_split('/\R/', (string) $s->seed_urls),
            'brave' => $this->brave($s),
            'claude' => $this->claude($s),
            default => throw new RuntimeException('Sursă de căutare necunoscută.'),
        };
        $out = [];
        foreach ($urls as $u) {
            $u = trim($u);
            if ($u === '' || ! preg_match('~^https?://~i', $u)) {
                continue;
            }
            $p = parse_url($u);
            if (! empty($p['host'])) {
                $out[] = strtolower($p['scheme']).'://'.strtolower($p['host']);
            }
        }

        return array_slice(array_values(array_unique($out)), 0, $s->max_results);
    }

    private function brave(ProspectSearch $s): array
    {
        $key = (string) setting('prospecting.brave_key');
        if ($key === '') {
            throw new RuntimeException('Cheia Brave Search nu este configurată.');
        }
        $ind = config('argento.prospecting.industries');
        $hints = config('argento.prospecting.process_hints');
        $urls = [];
        foreach ($s->countries as $country) {
            $terms = [];
            foreach ($s->industries ?? [] as $i) {
                $terms[] = $ind[$i]['words'][0] ?? null;
            }
            foreach ($s->processes ?? [] as $p) {
                $terms[] = $hints[$p][0] ?? null;
            }
            $q = trim(implode(' ', array_filter($terms)).' '.($s->profile ?? ''));
            $res = Http::withHeaders(['X-Subscription-Token' => $key, 'Accept' => 'application/json'])
                ->timeout(15)->get('https://api.search.brave.com/res/v1/web/search', ['q' => mb_substr($q, 0, 380), 'country' => strtolower($country), 'count' => min(20, $s->max_results)]);
            if (! $res->successful()) {
                throw new RuntimeException('Brave Search a răspuns cu '.$res->status().'.');
            }
            foreach ($res->json('web.results', []) as $r) {
                $urls[] = $r['url'] ?? '';
            }
        }

        return $urls;
    }

    /**
     * Claude caută pe web firme care se potrivesc profilului și întoarce site-urile lor oficiale. Lista e doar o
     * propunere: o firmă ajunge în prospecți numai dacă analiza propriului site găsește dovezi concrete.
     */
    private function claude(ProspectSearch $s): array
    {
        $ind = config('argento.prospecting.industries');
        $hints = config('argento.prospecting.process_hints');
        $industries = array_values(array_filter(array_map(fn ($i) => $ind[$i]['label'] ?? $i, $s->industries ?? [])));
        $processes = array_values(array_filter(array_map(fn ($p) => $hints[$p][0] ?? $p, $s->processes ?? [])));
        $max = max(1, min(60, (int) $s->max_results));
        $system = 'Ești cercetător B2B pentru ARGENTO GROUP, un grup industrial din România care execută ștanțe progresive și piese '
            .'ștanțate din tablă, proiectează ștanțe, face zincare electrolitică, prelucrări CNC și electroeroziune. Cauți firme '
            .'producătoare care ar putea cumpăra astfel de piese sau servicii. Folosești doar informații publice. Răspunsul final '
            .'este EXCLUSIV un obiect JSON, fără alt text.';
        $prompt = "Găsește cel mult {$max} firme producătoare reale, cu sediu sau fabrică în țările: ".implode(', ', $s->countries).".\n"
            .($industries ? 'Industrii vizate: '.implode(', ', $industries).".\n" : '')
            .($processes ? 'Au nevoie probabil de: '.implode(', ', $processes).".\n" : '')
            .($s->profile ? 'Profilul firmelor căutate (de la operator): '.$s->profile."\n" : '')
            ."Reguli:\n- doar site-ul OFICIAL al firmei (domeniul ei), nu directoare, marketplace-uri, rețele sociale, știri sau portaluri de joburi;\n"
            ."- fără concurenți direcți (alte ștanțări sau zincări) și fără firmele grupului (ELGAROM, FEPO, Grup Simex, ARGENTO);\n"
            ."- nu inventa: include doar firme pe care le-ai găsit în rezultatele căutării.\n"
            .'Format: {"companies":[{"name":"…","website":"https://…","country":"RO","why":"o frază cu motivul"}]}';
        $text = app(\App\Services\Ai\Assistant::class)->research($system, $prompt, min(20, 4 + count($s->countries) * 3));
        $data = null;
        if (preg_match('/\{.*\}/s', $text, $m)) {
            $data = json_decode($m[0], true);
        }
        if (! is_array($data) || ! is_array($data['companies'] ?? null)) {
            throw new RuntimeException('Claude nu a întors o listă de firme. Încercați un profil mai concret.');
        }
        $urls = [];
        foreach ($data['companies'] as $c) {
            if (is_array($c) && is_string($c['website'] ?? null)) {
                $urls[] = $c['website'];
            }
        }

        return $urls;
    }
}
