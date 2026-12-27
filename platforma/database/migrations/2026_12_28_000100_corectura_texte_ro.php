<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Corectura textelor în română (28.12.2026), pentru instalările existente.
 *
 * Lista „text vechi → text nou” e în database/content/corecturi/2026-12-28-ro.php (generată din conținutul sursă).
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
        $file = database_path('content/corecturi/2026-12-28-ro.php');
        if (! is_file($file) || ! DB::table('pages')->where('slug', '/')->exists()) {
            return; // instalare nouă: seeder-ele pun deja textele corectate
        }
        $this->map = require $file;
        if ($this->map === []) {
            return;
        }
        $this->pages();
        foreach (self::TABLES as $table) {
            if (Schema::hasTable($table)) {
                $this->table($table);
            }
        }
        Cache::forget('settings.all');
        echo "  Corectura textelor în română: {$this->changed} câmpuri actualizate.\n";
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

    private function table(string $table): void
    {
        $columns = array_diff(Schema::getColumnListing($table), self::SKIP);
        $encrypted = in_array('is_encrypted', $columns, true);
        foreach (DB::table($table)->orderBy('id')->get() as $row) {
            if ($encrypted && $row->is_encrypted) {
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
