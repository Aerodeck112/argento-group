<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->trustProxies();
        // Linkurile absolute (emailuri, sitemap, canonical) pornesc mereu de la APP_URL, nu de la antetul Host trimis
        // de vizitator: altfel un atacator ar putea primi în emailul echipei un buton spre domeniul lui.
        if (is_string($root = config('app.url')) && preg_match('#^https?://[^/]+#', $root)) {
            URL::forceRootUrl(rtrim($root, '/'));
            if (str_starts_with($root, 'https://')) {
                URL::forceScheme('https');
            }
        }
    }

    /**
     * Proxy-urile ale căror antete X-Forwarded-For/Proto sunt crezute (config argento.trusted_proxies):
     * implicit doar proxy-ul local al serverului (nginx în fața Apache pe cPanel). Antetul X-Forwarded-Host nu e
     * crezut niciodată. Fără asta, oricine își poate alege IP-ul și ocoli limitele de login și de formulare.
     */
    private function trustProxies(): void
    {
        $value = trim((string) config('argento.trusted_proxies', 'local'));
        $proxies = match (strtolower($value)) {
            '', 'none' => [],
            'local' => ['127.0.0.1', '::1'],
            'cloudflare' => array_merge(['127.0.0.1', '::1'], config('argento.cloudflare_ips', [])),
            default => array_values(array_filter(array_map('trim', explode(',', $value)))),
        };
        TrustProxies::flushState();
        if ($proxies !== []) { // fără listă: niciun proxy de încredere, REMOTE_ADDR e adresa reală
            TrustProxies::at($proxies);
        }
        TrustProxies::withHeaders(Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO | Request::HEADER_X_FORWARDED_PORT);
    }
}
