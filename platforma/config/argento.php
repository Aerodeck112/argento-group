<?php

return [
    // Application version. Bumped by every signed update package.
    'version' => '0.1.0',

    'default_locale' => 'ro',

    // Available languages. Which ones are visible is set in the admin (setting locales.enabled).
    // 'segments' are the translated URL parts for routes that are not CMS pages.
    'locales' => [
        'ro' => ['name' => 'Română', 'prefix' => '', 'og' => 'ro_RO', 'segments' => ['technologies' => 'tehnologii', 'services' => 'servicii', 'projects' => 'proiecte', 'sent' => 'solicita-oferta/trimisa']],
        'en' => ['name' => 'English', 'prefix' => 'en', 'og' => 'en_GB', 'segments' => ['technologies' => 'technologies', 'services' => 'services', 'projects' => 'projects', 'sent' => 'request-sent']],
        'de' => ['name' => 'Deutsch', 'prefix' => 'de', 'og' => 'de_DE', 'segments' => ['technologies' => 'technologien', 'services' => 'leistungen', 'projects' => 'projekte', 'sent' => 'anfrage-gesendet']],
        'hu' => ['name' => 'Magyar', 'prefix' => 'hu', 'og' => 'hu_HU', 'segments' => ['technologies' => 'technologiak', 'services' => 'szolgaltatasok', 'projects' => 'projektek', 'sent' => 'ajanlatkeres-elkuldve']],
        'bg' => ['name' => 'Български', 'prefix' => 'bg', 'og' => 'bg_BG', 'segments' => ['technologies' => 'tehnologii', 'services' => 'uslugi', 'projects' => 'proekti', 'sent' => 'zapitvane-izprateno']],
        'it' => ['name' => 'Italiano', 'prefix' => 'it', 'og' => 'it_IT', 'segments' => ['technologies' => 'tecnologie', 'services' => 'servizi', 'projects' => 'progetti', 'sent' => 'richiesta-inviata']],
        'fr' => ['name' => 'Français', 'prefix' => 'fr', 'og' => 'fr_FR', 'segments' => ['technologies' => 'technologies', 'services' => 'services', 'projects' => 'projets', 'sent' => 'demande-envoyee']],
    ],

    'updates' => [
        // Trusted Ed25519 public keys (base64). Update packages must be signed by one of these.
        // The private key is never stored on the server nor inside packages.
        // Cheia de semnare ARGENTO GROUP se generează la primul release (tools/release.php keygen);
        // cheia privată rămâne în afara hostingului și a repo-ului.
        'public_keys' => [],
        'max_package_bytes' => 120 * 1024 * 1024,
        'max_entries' => 30000,
        'max_uncompressed_bytes' => 400 * 1024 * 1024,
        // Paths an update may never overwrite (user data, secrets, local config).
        'protected_paths' => [
            '.env', 'storage/', 'public/media/', 'bootstrap/cache/', 'install.lock',
        ],
    ],

    'uploads' => [
        'quote_max_files' => 6,
        'quote_max_kb' => 15360,
        'quote_extensions' => ['pdf', 'step', 'stp', 'dxf', 'dwg', 'igs', 'iges', 'jpg', 'jpeg', 'png', 'webp'],
        'media_max_kb' => 20480,
        'document_max_kb' => 20480,
    ],

    'ai' => [
        // USD per million tokens (Anthropic first-party prices, 2026-10). Used for budget enforcement and statistics.
        // Update here if prices change; cache writes are billed at 1.25x input.
        'models' => [
            'claude-opus-5-5' => ['label' => 'Claude Opus 5.5 (implicit, cel mai capabil)', 'in' => 4.00, 'out' => 20.00, 'cache_read' => 0.20],
            'claude-sonnet-5-5' => ['label' => 'Claude Sonnet 5.5 (mai rapid, cost mai mic)', 'in' => 2.00, 'out' => 10.00, 'cache_read' => 0.20],
            'claude-haiku-5-5' => ['label' => 'Claude Haiku 5.5 (cel mai ieftin)', 'in' => 0.10, 'out' => 0.50, 'cache_read' => 0.01],
        ],
        'max_input_chars' => 1500,
        'timeout' => 45,
    ],

    // Țări de livrare oferite în formular (ISO 3166-1 alpha-2); lista e independentă de limba paginii.
    'delivery_countries' => ['RO', 'HU', 'DE', 'AT', 'BG', 'IT', 'FR', 'PL', 'CZ', 'SK', 'SI', 'HR', 'RS', 'NL', 'BE', 'LU', 'CH', 'DK', 'SE', 'FI', 'NO', 'ES', 'PT', 'IE', 'GR', 'LT', 'LV', 'EE', 'MD', 'UA', 'TR', 'GB'],

    'mail' => [
        'max_attempts' => 8,
    ],
];
