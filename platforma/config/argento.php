<?php

return [
    // Application version. Bumped by every signed update package.
    'version' => '0.2.9',

    'default_locale' => 'ro',

    // Cine poate trimite antetele X-Forwarded-For/Proto: „local” (implicit: doar proxy-ul serverului, 127.0.0.1),
    // „cloudflare” (site-ul e în spatele Cloudflare), „none” sau o listă de IP-uri/rețele separate prin virgulă.
    'trusted_proxies' => env('TRUSTED_PROXIES', 'local'),
    // Intervalele publicate de Cloudflare (https://www.cloudflare.com/ips/), folosite doar cu TRUSTED_PROXIES=cloudflare.
    'cloudflare_ips' => [
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18',
        '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
        '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
    ],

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
        // Cheia de semnare ARGENTO GROUP, generată pe 27.12.2026 (tools/release/release.php keygen).
        // Cheia privată pereche e păstrată de beneficiar, în afara hostingului și a repo-ului.
        'public_keys' => [
            'argento-release-2026' => 'edvWS/W5l92UCiAFPqLZxftiDFMMXBQB2wd4uytoVWU=',
        ],
        // Sursa online a versiunilor noi (GitHub Releases ale depozitului public). Gol = doar încărcare manuală.
        'feed' => env('UPDATES_FEED', 'https://github.com/Aerodeck112/argento-group/releases'),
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
        'timeout' => 25,      // secunde; un răspuns lung nu ține un proces PHP ocupat la nesfârșit
        'max_concurrent' => 3, // răspunsuri generate simultan pe tot site-ul
    ],

    // Țări de livrare oferite în formular (ISO 3166-1 alpha-2); lista e independentă de limba paginii.
    'delivery_countries' => ['RO', 'HU', 'DE', 'AT', 'BG', 'IT', 'FR', 'PL', 'CZ', 'SK', 'SI', 'HR', 'RS', 'NL', 'BE', 'LU', 'CH', 'DK', 'SE', 'FI', 'NO', 'ES', 'PT', 'IE', 'GR', 'LT', 'LV', 'EE', 'MD', 'UA', 'TR', 'GB'],

    'mail' => [
        'max_attempts' => 8,
    ],

    // Prospectare (brief §7). Dicționarele sunt indicii pentru operator, nu concluzii:
    // o potrivire găsită aici rămâne „ipoteză” până la o cerere explicită, datată.
    'prospecting' => [
        // Trimiterea reală e oprită implicit; pe staging rămâne oprită orice s-ar seta (doar simulare).
        'real_sending' => env('OUTREACH_REAL_SENDING', false),
        'user_agent' => 'ArgentoGroupProspecting/1.0 (+https://argento-group.com/contact)',
        'timeout' => 12,
        'max_page_bytes' => 1500000,
        'host_delay_ms' => 1500,           // pauză între două cereri către același site
        'pages_per_site' => 4,             // pagina principală + paginile de contact / achiziții găsite
        'batch_sites' => 3,                // site-uri analizate la o rulare de cron (loturi scurte)
        'industries' => [
            'echipamente_electrice' => ['label' => 'Echipamente electrice și automatizări', 'words' => ['schaltschrank', 'gehäuse', 'elektrotechnik', 'switchgear', 'enclosure', 'electrical', 'kapcsolószekrény', 'villamos', 'armoire électrique', 'quadri elettrici', 'tablouri electrice', 'електрически табла']],
            'auto' => ['label' => 'Componente auto', 'words' => ['automotive', 'fahrzeug', 'kfz', 'járműipar', 'autóipar', 'automobile', 'automobilistico', 'автомобил', 'componente auto']],
            'hvac' => ['label' => 'HVAC, încălzire, ventilație', 'words' => ['lüftung', 'heizung', 'klima', 'hvac', 'ventilation', 'szellőz', 'fűtés', 'chauffage', 'riscaldamento', 'ventilazione', 'вентилация', 'отопление']],
            'mobilier_metalic' => ['label' => 'Mobilier și rafturi metalice', 'words' => ['regal', 'ladenbau', 'shelving', 'racking', 'polcrendszer', 'rayonnage', 'scaffalature', 'стелажи']],
            'utilaje' => ['label' => 'Utilaje și echipamente industriale', 'words' => ['maschinenbau', 'anlagenbau', 'machinery', 'gépgyártás', 'machines spéciales', 'macchine', 'машиностроене']],
            'constructii' => ['label' => 'Construcții și accesorii de montaj', 'words' => ['befestigungstechnik', 'montagesystem', 'fastening', 'rögzítéstechnika', 'fixation', 'fissaggio', 'крепежни']],
        ],
        // Indicii de produs → procesul ARGENTO GROUP care ar putea fi relevant.
        'process_hints' => [
            'stantare_progresiva' => ['stanzteil', 'stanzteile', 'blechteil', 'blechteile', 'halterung', 'halter', 'winkel', 'stamped part', 'stamping', 'bracket', 'sheet metal part', 'clip', 'lemezalkatrész', 'sajtolt', 'tartó', 'pièce emboutie', 'pièce découpée', 'équerre', 'staffa', 'tranciati', 'lamiera', 'щанцовани', 'скоба', 'piese ștanțate', 'suport metalic'],
            'productie_piese' => ['gehäuse aus stahlblech', 'stahlblechgehäuse', 'metal enclosure', 'steel housing', 'fémház', 'boîtier métallique', 'carcassa metallica', 'метален корпус', 'carcasă metalică'],
            'zincare_electrolitica' => ['verzinkt', 'galvanisch verzinkt', 'zinc plated', 'galvanized', 'horganyzott', 'zingué', 'zincato', 'поцинкован', 'zincat'],
            'prelucrari_cnc' => ['drehteil', 'drehteile', 'frästeil', 'frästeile', 'turned part', 'milled part', 'esztergált', 'mart alkatrész', 'pièce usinée', 'pezzi torniti', 'струговани', 'piese strunjite'],
        ],
        // Linkuri spre paginile pe care firmele își publică adresele de contact sau de achiziții.
        'contact_link_words' => ['kontakt', 'contact', 'impressum', 'imprint', 'einkauf', 'purchasing', 'procurement', 'supplier', 'lieferant', 'beszerz', 'kapcsolat', 'fournisseur', 'achats', 'acquisti', 'fornitori', 'контакти', 'доставчици', 'achizitii', 'furnizori'],
        // Prefixe de adresă: departament (prioritar) și generale.
        'department_prefixes' => [
            'achizitii' => ['einkauf', 'purchasing', 'procurement', 'purchase', 'buying', 'supplier', 'beszerzes', 'achats', 'acquisti', 'zakupki', 'achizitii', 'aprovizionare'],
            'tehnic' => ['technik', 'engineering', 'konstruktion', 'tech'],
            'vanzari' => ['vertrieb', 'sales', 'ertekesites', 'vente', 'commerciale', 'vanzari'],
        ],
        'general_prefixes' => ['info', 'office', 'kontakt', 'contact', 'mail', 'post', 'iroda', 'ufficio', 'bureau'],
        'portal_words' => ['lieferantenportal', 'supplier portal', 'supplier registration', 'beszállítói portál', 'portail fournisseur', 'portale fornitori', 'портал за доставчици'],
        // O cerere activă de achiziție: anunț explicit + dată în apropiere.
        'active_request_words' => ['ausschreibung', 'anfrage für', 'wir suchen lieferanten', 'request for quotation', 'call for tender', 'tender', 'rfq', 'pályázat', 'beszállítót keresünk', "appel d'offres", 'gara d’appalto', 'gara di appalto', 'търг', 'licitație', 'cerere de ofertă'],
    ],
];
