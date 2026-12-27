<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Corecturi 0.2.5 (29.12.2026), pentru instalările existente: politica de confidențialitate în 7 limbi (procesatorul
 * VITIM, dreptul de opoziție, termenul de răspuns), „Politica privind cookie-urile”, glosarul „Ștanță și matriță” și
 * operația „fantă perforată” din demonstrația de ștanțare progresivă.
 *
 * Lista „text vechi → text nou” e în database/content/corecturi/2026-12-29.php (generată din conținutul sursă).
 * Etichetele scurte (sub 40 de caractere, de ex. „Decupare”) se corectează doar în tehnologia stantare-progresiva:
 * același cuvânt din glosar are alt sens și rămâne neschimbat.
 * Un câmp se înlocuiește doar dacă are EXACT textul inițial: ce a modificat cineva din panou rămâne neatins.
 * O pagină cu modificări nepublicate din panou nu se atinge deloc; paginile publicate se republică.
 * Instalările noi primesc textele corectate direct din seeder-e.
 */
return new class extends Migration
{
    /** Tabelele cu conținut public (fără date ale clienților, utilizatori sau jurnale). */
    private const TABLES = [
        'technologies', 'companies', 'machines', 'media', 'claims', 'faqs', 'industries', 'services', 'projects',
        'capabilities', 'documents', 'knowledge_entries', 'menu_items', 'settings', 'locations', 'rfq_routes',
    ];

    /** Coloane care nu sunt text de afișat. */
    private const SKIP = ['id', 'key', 'slug', 'process', 'path', 'url', 'from_path', 'to_path', 'mime', 'variants', 'focal',
        'created_at', 'updated_at', 'deleted_at', 'published_at', 'approved_at', 'reviewed_at', 'review_due_at', 'valid_until'];

    private array $map = [];

    private int $changed = 0;

    public function up(): void
    {
        $file = database_path('content/corecturi/2026-12-29.php');
        if (! is_file($file) || ! DB::table('pages')->where('slug', '/')->exists()) {
            return; // instalare nouă: seeder-ele pun deja textele corectate
        }
        $all = require $file;
        // titlul SEO al paginii de cookie-uri se compune la instalare din titlu + „ | ARGENTO GROUP”
        $all['Politica de cookies | ARGENTO GROUP'] = 'Politica privind cookie-urile | ARGENTO GROUP';
        $short = array_filter($all, fn ($old) => mb_strlen($old) < 40 && ! str_starts_with($old, 'Politica de cookies'), ARRAY_FILTER_USE_KEY);
        $this->map = array_diff_key($all, $short);
        $this->pages();
        foreach (self::TABLES as $table) {
            if (Schema::hasTable($table)) {
                $this->table($table);
            }
        }
        // a doua trecere: etichetele scurte, doar în tehnologia stantare-progresiva
        $this->map = $short;
        if ($short && Schema::hasTable('technologies')) {
            $this->table('technologies', fn ($row) => $row->key !== 'stantare-progresiva');
        }
        Cache::forget('settings.all');
        echo "  Corecturi 0.2.5: {$this->changed} câmpuri actualizate.\n";
    }

    private function pages(): void
    {
        foreach (Page::with('sections')->get() as $page) {
            if ($page->has_unpublished_changes) {
                continue; // cineva lucrează la pagină în panou
            }
            $dirty = false;
            foreach (['title', 'nav_title', 'lead', 'meta_title', 'meta_description'] as $f) {
                if (is_string($page->$f) && isset($this->map[$page->$f])) {
                    $page->$f = $this->map[$page->$f];
                    $dirty = true;
                    $this->changed++;
                }
            }
            if ($dirty) {
                $page->saveQuietly();
            }
            foreach ($page->sections as $section) {
                $data = $section->data;
                if (is_array($data) && $this->walk($data)) {
                    $section->data = $data;
                    $section->saveQuietly();
                    $dirty = true;
                }
            }
            if ($dirty && $page->status === 'published') {
                $page->refresh()->publish(null);
            }
        }
    }

    /** @param  ?callable  $skip  rândurile pentru care întoarce true nu se ating */
    private function table(string $table, ?callable $skip = null): void
    {
        $columns = array_diff(Schema::getColumnListing($table), self::SKIP);
        $encrypted = in_array('is_encrypted', $columns, true);
        foreach (DB::table($table)->orderBy('id')->get() as $row) {
            if (($encrypted && $row->is_encrypted) || ($skip && $skip($row))) {
                continue;
            }
            $update = [];
            foreach ($columns as $col) {
                $value = $row->$col;
                if (! is_string($value) || $value === '') {
                    continue;
                }
                if (isset($this->map[$value])) {
                    $update[$col] = $this->map[$value];
                    $this->changed++;

                    continue;
                }
                if (($value[0] === '{' || $value[0] === '[') && is_array($json = json_decode($value, true)) && $this->walk($json)) {
                    $update[$col] = json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }
            }
            if ($update) {
                DB::table($table)->where('id', $row->id)->update($update);
            }
        }
    }

    /** Înlocuiește în loc valorile text identice cu un text inițial. */
    private function walk(array &$data): bool
    {
        $changed = false;
        foreach ($data as $k => &$v) {
            if (is_array($v)) {
                $changed = $this->walk($v) || $changed;
            } elseif (is_string($v) && ! in_array($k, self::SKIP, true) && isset($this->map[$v])) {
                $v = $this->map[$v];
                $this->changed++;
                $changed = true;
            }
        }

        return $changed;
    }

    public function down(): void
    {
        // Corectura nu se anulează automat; textele vechi rămân în backup-ul făcut înainte de migrare.
    }
};
