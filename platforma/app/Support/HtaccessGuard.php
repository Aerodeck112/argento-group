<?php

namespace App\Support;

/**
 * Regulile de securitate din fișierele .htaccess ale unei instalări existente.
 *
 * Actualizările nu înlocuiesc fișierele .htaccess (cPanel își scrie acolo versiunea PHP), așa că regulile noi se
 * inserează între marcajele „BEGIN/END ARGENTO SECURITY”, la începutul fișierului. Restul fișierului rămâne neatins,
 * iar o nouă rulare înlocuiește doar blocul (idempotent). Redirecționarea spre HTTPS se adaugă doar dacă APP_URL
 * este https: pe un site încă fără certificat, ea l-ar face inaccesibil.
 */
class HtaccessGuard
{
    public const BEGIN = '# BEGIN ARGENTO SECURITY (generat la actualizare; nu editați între marcaje)';

    public const END = '# END ARGENTO SECURITY';

    /** @return array<string, string> calea fișierului => rezultatul („actualizat”, „neschimbat”, „lipsă”, „eroare”) */
    public static function apply(): array
    {
        $https = str_starts_with((string) config('app.url'), 'https://');
        $out = [];
        foreach ([
            base_path('.htaccess') => self::root($https),
            public_path('.htaccess') => self::public($https),
            public_path('media/.htaccess') => self::media(),
        ] as $file => $block) {
            $out[$file] = self::write($file, $block);
        }

        return $out;
    }

    public static function write(string $file, string $block): string
    {
        if (! is_file($file)) {
            return 'lipsă';
        }
        $old = (string) file_get_contents($file);
        $rest = preg_replace('/^'.preg_quote(self::BEGIN, '/').'.*?'.preg_quote(self::END, '/')."\r?\n?/ms", '', $old);
        $new = self::BEGIN."\n".trim($block)."\n".self::END."\n".ltrim((string) $rest);
        if ($new === $old) {
            return 'neschimbat';
        }
        $tmp = $file.'.tmp-'.bin2hex(random_bytes(4));

        return file_put_contents($tmp, $new) !== false && @rename($tmp, $file) ? 'actualizat' : (@unlink($tmp) ? 'eroare' : 'eroare');
    }

    private static function https(string $prefix = ''): string
    {
        return <<<HT
<IfModule mod_rewrite.c>
    RewriteEngine On
    # Certificatele (AutoSSL) se validează și pe http
    RewriteRule ^{$prefix}\.well-known/(acme-challenge|pki-validation|cpanel-dcv)/[A-Za-z0-9_.\-]+$ - [L]
    RewriteCond %{HTTPS} !=on
    RewriteCond %{HTTP:X-Forwarded-Proto} !=https
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]
</IfModule>
HT;
    }

    private static function files(): string
    {
        return <<<'HT'
# Jurnale, arhive, copii și configurări: niciodată din browser
<FilesMatch "(?i)(^(error_log|php_errorlog|php\.ini|\.user\.ini|web\.config)$|\.(log|sql|sqlite|zip|tar|gz|tgz|7z|rar|bak|old|orig|save|swp|env|ini|lock|sh|phar)$)">
    Require all denied
</FilesMatch>
<IfModule mod_headers.c>
    Header always unset X-Powered-By
    Header unset X-Powered-By
</IfModule>
HT;
    }

    public static function root(bool $https): string
    {
        return "Options -Indexes\n".self::files()."\n".($https ? self::https() : '');
    }

    public static function public(bool $https): string
    {
        return "Options -Indexes\n".self::files()."\n".($https ? self::https() : '');
    }

    public static function media(): string
    {
        return <<<'HT'
# Nimic cu extensie de script, nici „imagine.php.jpg”; fișierele se afișează izolat, fără scripturi
<FilesMatch "(?i)\.(php\d?|phtml|phar|inc|pl|py|cgi|sh|htaccess|svg|html?)(\.|$)">
    Require all denied
</FilesMatch>
<IfModule mod_headers.c>
    Header set Content-Security-Policy "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox"
</IfModule>
HT;
    }
}
