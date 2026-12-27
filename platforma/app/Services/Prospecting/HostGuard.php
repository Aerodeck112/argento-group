<?php

namespace App\Services\Prospecting;

/**
 * Protecție la accesarea URL-urilor externe (SSRF): prospectarea poate citi doar site-uri publice.
 * Respinge adresele IP private, rezervate, loopback și link-local, porturile neobișnuite și
 * schemele altele decât http/https. Se verifică fiecare URL, inclusiv după redirecționări.
 */
class HostGuard
{
    /**
     * Intervale care nu sunt internet public: private, loopback, link-local (inclusiv metadatele cloud 169.254.169.254),
     * CGNAT, rezervate, multicast, documentație, plus formele IPv6 care pot ascunde o adresă IPv4 internă.
     */
    public const BLOCKED = [
        '0.0.0.0/8', '10.0.0.0/8', '100.64.0.0/10', '127.0.0.0/8', '169.254.0.0/16', '172.16.0.0/12', '192.0.0.0/24',
        '192.0.2.0/24', '192.88.99.0/24', '192.168.0.0/16', '198.18.0.0/15', '198.51.100.0/24', '203.0.113.0/24',
        '224.0.0.0/4', '240.0.0.0/4', '255.255.255.255/32',
        '::/128', '::1/128', '::ffff:0:0/96', '::/96', '64:ff9b::/96', '64:ff9b:1::/48', '100::/64', '2001::/32',
        '2001:db8::/32', '2002::/16', 'fc00::/7', 'fe80::/10', 'fec0::/10', 'ff00::/8',
    ];

    public function allows(string $url): bool
    {
        return $this->target($url) !== null;
    }

    /**
     * Ținta verificată a unui URL: gazda, portul și adresa IP publică la care trebuie să se conecteze cererea.
     * Cererea folosește exact această adresă (CURLOPT_RESOLVE), așa că un DNS care se schimbă între verificare și
     * conectare (DNS rebinding) nu o poate duce într-o rețea internă.
     *
     * @return array{host: string, port: int, ip: string}|null
     */
    public function target(string $url): ?array
    {
        $p = parse_url($url);
        if (! $p || ! in_array($scheme = strtolower($p['scheme'] ?? ''), ['http', 'https'], true) || empty($p['host']) || isset($p['user']) || isset($p['pass'])) {
            return null;
        }
        $port = (int) ($p['port'] ?? ($scheme === 'https' ? 443 : 80));
        if (! in_array($port, [80, 443], true)) {
            return null;
        }
        $host = strtolower(rtrim(trim($p['host'], '[]'), '.'));
        if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local') || str_ends_with($host, '.internal') || str_ends_with($host, '.lan') || ! str_contains($host, '.') && ! str_contains($host, ':')) {
            return null;
        }
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : $this->resolve($host);
        if (! $ips) {
            return null;
        }
        foreach ($ips as $ip) {
            if (! self::isPublicIp($ip)) {
                return null; // oricare adresă internă descalifică numele
            }
        }

        return ['host' => $host, 'port' => $port, 'ip' => $ips[0]];
    }

    public static function isPublicIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false
            && ! \Symfony\Component\HttpFoundation\IpUtils::checkIp($ip, self::BLOCKED);
    }

    /** Opțiunile Guzzle care leagă cererea de adresa verificată și o limitează ca mărime. */
    public static function pin(array $target, int $maxBytes): array
    {
        $ip = str_contains($target['ip'], ':') ? '['.$target['ip'].']' : $target['ip'];

        return [
            'allow_redirects' => false,
            'curl' => [CURLOPT_RESOLVE => [$target['host'].':'.$target['port'].':'.$ip], CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS],
            // oprește descărcarea când răspunsul depășește limita (un server poate trimite gigabytes)
            'progress' => function ($total, $downloaded) use ($maxBytes) {
                if ($downloaded > $maxBytes || $total > $maxBytes * 4) {
                    throw new \RuntimeException('Răspuns prea mare.');
                }
            },
        ];
    }

    /** @return string[] */
    protected function resolve(string $host): array
    {
        $ips = [];
        foreach (@dns_get_record($host, DNS_A | DNS_AAAA) ?: [] as $r) {
            $ips[] = $r['ip'] ?? $r['ipv6'] ?? null;
        }

        return array_values(array_filter($ips));
    }
}
