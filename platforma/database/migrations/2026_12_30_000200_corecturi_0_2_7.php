<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Completare la corectura textelor din 0.2.4 (database/content/corecturi/2026-12-28-ro.php), pentru instalările care
 * vin direct de la 0.2.3: setările text (salvate ca JSON) și notele din registrul de afirmații care au o frază
 * adăugată la final nu se potriveau exact cu lista și rămâneau cu textul vechi.
 * Se schimbă doar textul inițial, exact; ce a modificat cineva din panou rămâne neatins.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $map = require database_path('content/corecturi/2026-12-28-ro.php');
        $n = 0;
        foreach (DB::table('settings')->where('is_encrypted', false)->get() as $row) {
            $v = json_decode((string) $row->value, true);
            if (is_string($v) && isset($map[$v])) {
                Setting::put($row->key, $map[$v]);
                $n++;
            }
        }
        if (Schema::hasTable('claims')) {
            $long = array_filter($map, fn ($k) => mb_strlen($k) >= 40, ARRAY_FILTER_USE_KEY);
            foreach (DB::table('claims')->whereNotNull('notes')->get(['id', 'notes']) as $c) {
                foreach ($long as $old => $new) {
                    if ($c->notes !== $old && str_starts_with($c->notes, $old.' ')) {
                        DB::table('claims')->where('id', $c->id)->update(['notes' => $new.substr($c->notes, strlen($old))]);
                        $n++;
                        break;
                    }
                }
            }
        }
        if ($n && app()->runningInConsole()) {
            echo "  Corecturi 0.2.7: {$n} câmpuri actualizate.\n";
        }
    }

    public function down(): void {}
};
