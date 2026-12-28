<?php

use App\Models\Media;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Section;
use App\Models\Setting;
use App\Services\MediaService;
use App\Support\Locales;
use Illuminate\Database\Migrations\Migration;

/**
 * Dorin Boțog nu mai apare pe site (cererea beneficiarului), pentru instalările existente:
 * - cardul lui din secțiunea „Conducerea” a paginii Grup, în toate limbile (în ciornă și în versiunea publicată,
 *   fără să se publice alte modificări nepublicate din panou);
 * - fotografia din biblioteca media (cu variantele ei);
 * - cartea de vizită digitală /dorin-botog: adresa din codul QR tipărit trimite acum la pagina Contact (301).
 * Instalările noi nu mai primesc aceste date din seeder-e.
 */
return new class extends Migration
{
    private const SLUG = 'dorin-botog';

    public function up(): void
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('pages')) {
            return;
        }
        $media = Media::where('original_name', 'portret-dorin-botog.jpg')->get();
        $ids = $media->pluck('id')->all();
        $isHim = fn ($item) => is_array($item) && ((isset($item['image']) && in_array($item['image'], $ids, false))
            || str_contains(mb_strtolower((string) ($item['title'] ?? '')), 'dorin bo'));

        // starea „modificări nepublicate” a fiecărei pagini rămâne cea de dinainte (salvarea secțiunii o marchează)
        $flags = Page::pluck('has_unpublished_changes', 'id')->all();
        $touched = [];
        foreach (Section::where('type', 'cards')->get() as $s) {
            $data = $s->data ?? [];
            $items = $data['items'] ?? [];
            $kept = array_values(array_filter($items, fn ($i) => ! $isHim($i)));
            if (count($kept) !== count($items)) {
                $data['items'] = $kept;
                $s->data = $data;
                $s->saveQuietly();
                $touched[$s->page_id] = true;
            }
        }
        foreach (array_keys($touched) as $pageId) {
            Page::whereKey($pageId)->update(['has_unpublished_changes' => (bool) ($flags[$pageId] ?? false)]);
        }
        // versiunea publicată: se scoate doar cardul lui, restul rămâne exact cum era publicat
        foreach (Page::whereNotNull('published_data')->get() as $page) {
            $pd = $page->published_data;
            $changed = false;
            foreach ($pd['sections'] ?? [] as $k => $sec) {
                if (($sec['type'] ?? '') !== 'cards') {
                    continue;
                }
                $items = $sec['data']['items'] ?? [];
                $kept = array_values(array_filter($items, fn ($i) => ! $isHim($i)));
                if (count($kept) !== count($items)) {
                    $pd['sections'][$k]['data']['items'] = $kept;
                    $changed = true;
                }
            }
            if ($changed) {
                $page->published_data = $pd;
                $page->saveQuietly();
            }
        }

        $people = Setting::get('cards.people');
        if (is_array($people)) {
            $kept = array_values(array_filter($people, fn ($p) => ($p['slug'] ?? null) !== self::SLUG));
            if (count($kept) !== count($people)) {
                Setting::put('cards.people', $kept);
            }
        }

        foreach ($media as $m) {
            app(MediaService::class)->delete($m);
        }

        foreach (array_keys(Locales::all()) as $loc) {
            $prefix = Locales::prefix($loc);
            $from = $prefix.'/'.self::SLUG;
            $contact = Page::where('translation_key', 'contact')->where('locale', $loc)->first();
            if (! $contact || Redirect::where('from_path', $from)->exists()) {
                continue;
            }
            Redirect::create(['from_path' => $from, 'to_url' => $contact->path(), 'status_code' => 301]);
        }
        Setting::flush();
    }

    public function down(): void
    {
        // ștergerea datelor unei persoane nu se anulează
    }
};
