<?php

namespace App\Services\Updates;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Sursa online a actualizărilor: ultima versiune publicată (GitHub Releases, prin adresele de descărcare, fără API și
 * fără limita de cereri a API-ului). Release-ul conține `latest.json` și pachetul semnat. Descărcarea nu instalează
 * nimic: pachetul ajunge în dosarul incoming și trece prin aceeași verificare (semnătură Ed25519, hash-uri, versiuni)
 * și aceeași confirmare cu parolă și 2FA ca un pachet încărcat de mână.
 */
class Feed
{
    private const CACHE = 'updates:feed';

    public static function enabled(): bool
    {
        return (string) config('argento.updates.feed') !== '';
    }

    /** @return array{version:string,file:string,url:string,sha256:string,size:int,notes:string,checked_at:int}|null */
    public function latest(bool $refresh = false): ?array
    {
        if (! self::enabled()) {
            return null;
        }
        if (! $refresh && is_array($c = Cache::get(self::CACHE))) {
            return $c;
        }
        $base = rtrim((string) config('argento.updates.feed'), '/');
        $res = Http::timeout(20)->withHeaders(['Accept' => 'application/json'])->get($base.'/latest/download/latest.json');
        if ($res->status() === 404) {
            Cache::put(self::CACHE, ['version' => '', 'checked_at' => time()], now()->addHours(6));

            return null;
        }
        if (! $res->successful()) {
            throw new RuntimeException('Sursa de actualizări nu răspunde acum (HTTP '.$res->status().'). Reîncercați mai târziu.');
        }
        $j = $res->json();
        $v = (string) ($j['version'] ?? '');
        $file = basename((string) ($j['file'] ?? ''));
        if (! preg_match('/^\d+\.\d+\.\d+$/', $v) || ! preg_match('/^argento-group-update-[0-9.]+\.zip$/', $file)
            || ! preg_match('/^[a-f0-9]{64}$/', (string) ($j['sha256'] ?? ''))) {
            throw new RuntimeException('Răspuns neașteptat de la sursa de actualizări.');
        }
        $out = [
            'version' => $v, 'file' => $file, 'url' => $base.'/download/v'.$v.'/'.$file, 'sha256' => $j['sha256'],
            'size' => (int) ($j['size'] ?? 0), 'notes' => mb_substr((string) ($j['notes'] ?? ''), 0, 4000), 'checked_at' => time(),
        ];
        Cache::put(self::CACHE, $out, now()->addHours(6));

        return $out;
    }

    /** Versiunea nouă disponibilă (din cache, fără cerere în rețea), sau null. */
    public function available(): ?array
    {
        $c = Cache::get(self::CACHE);

        return is_array($c) && ($c['version'] ?? '') !== '' && version_compare($c['version'], (string) config('argento.version'), '>') ? $c : null;
    }

    /** Descarcă pachetul în dosarul dat și verifică hash-ul anunțat. Returnează calea fișierului. */
    public function download(array $rel, string $dir): string
    {
        $max = (int) config('argento.updates.max_package_bytes');
        if ($rel['size'] > $max) {
            throw new RuntimeException('Pachetul depășește dimensiunea maximă acceptată.');
        }
        @set_time_limit(300);
        $tmp = $dir.'/'.$rel['file'].'.part';
        $res = Http::timeout(240)->withOptions(['sink' => $tmp])->get($rel['url']);
        if (! $res->successful() || ! is_file($tmp)) {
            @unlink($tmp);
            throw new RuntimeException('Descărcarea a eșuat (HTTP '.$res->status().').');
        }
        if (filesize($tmp) > $max || ! hash_equals($rel['sha256'], hash_file('sha256', $tmp))) {
            @unlink($tmp);
            throw new RuntimeException('Pachetul descărcat nu corespunde celui anunțat. Nu s-a instalat nimic.');
        }
        $final = $dir.'/'.$rel['file'];
        rename($tmp, $final);

        return $final;
    }
}
