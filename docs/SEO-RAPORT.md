# Raport SEO și Lighthouse – 09.12.2026

Răspunde brief-ului §5: Lighthouse SEO 100/100 pe șabloanele publice reprezentative, pe mobil și desktop, cu deviațiile găsite și remedierile lor.

## Rezumat

| | Rezultat |
|---|---|
| Lighthouse SEO | **100** pe toate cele 24 de măsurători (12 șabloane × mobil și desktop) |
| Accesibilitate | **100** pe toate cele 24 |
| Bune practici | **100** pe toate cele 24 |
| Performanță | **98–100** (mobil: 98–100; desktop: 100) |
| Audit pe tot sitemap-ul | 196 de pagini în 7 limbi, **0 probleme** (detalii mai jos) |
| Teste automate | `tests/Feature/SeoTest.php` verifică la fiecare rulare regulile de mai jos pe tot sitemap-ul |

## Metodă

- **Lighthouse 13.7.0** cu Chromium headless. Pe mobil: profilul implicit, cu limitare simulată de rețea și procesor. Pe desktop: `--preset=desktop`.
- **Server:** serverul de dezvoltare Laravel (`php artisan serve`), cu un singur proces, fără compresie și fără cache HTTP. Pe hostingul cPanel valorile de timp vor diferi. Scorurile SEO, de accesibilitate și de bune practici nu depind de server.
- **Scripturi:** `tools/seo/lighthouse.sh <adresă>` (Lighthouse) și `python3 tools/seo/crawl.py <adresă>` (audit pe sitemap). Se pot rula din nou pe staging și pe producție.
- **Valori brute:** `docs/seo/lighthouse-2026-12-09.csv`.

## Rezultate pe șabloane

| Șablon | Pagina | Mobil (perf / a11y / BP / SEO) | LCP mobil | Desktop |
|---|---|---|---|---|
| Pagina principală (RO) | `/` | 98 / 100 / 100 / 100 | 2,2 s | 100 / 100 / 100 / 100 |
| Pagina principală (BG, chirilic) | `/bg` | 100 / 100 / 100 / 100 | 1,0 s | 100 / 100 / 100 / 100 |
| Tehnologie cu demonstrația interactivă (DE) | `/de/technologien/folgeverbundstanzen` | 100 / 100 / 100 / 100 | 1,1 s | 100 / 100 / 100 / 100 |
| Tehnologie cu poze | `/tehnologii/zincare-electrolitica` | 100 / 100 / 100 / 100 | 0,9 s | 100 / 100 / 100 / 100 |
| Grup (flux animat) | `/grup` | 100 / 100 / 100 / 100 | 0,8 s | 100 / 100 / 100 / 100 |
| Profil de companie (subpagină) | `/grup/fepo` | 100 / 100 / 100 / 100 | 0,9 s | 100 / 100 / 100 / 100 |
| Produs cu tabele de specificații | `/piese-si-aplicatii/papuci-de-reazem` | 100 / 100 / 100 / 100 | 0,8 s | 100 / 100 / 100 / 100 |
| Capacități (tabele din registru) | `/capacitati-si-utilaje` | 100 / 100 / 100 / 100 | 0,9 s | 100 / 100 / 100 / 100 |
| Ghid tehnic | `/resurse-tehnice/costul-stantei-si-seria` | 100 / 100 / 100 / 100 | 0,9 s | 100 / 100 / 100 / 100 |
| Resurse și glosar | `/resurse-tehnice` | 99 / 100 / 100 / 100 | 0,8 s | 100 / 100 / 100 / 100 |
| Formular de cerere de ofertă | `/solicita-oferta` | 100 / 100 / 100 / 100 | 0,9 s | 100 / 100 / 100 / 100 |
| Contact (EN) | `/en/contact` | 100 / 100 / 100 / 100 | 0,8 s | 100 / 100 / 100 / 100 |

CLS maxim: 0,044 (desktop, Capacități), sub pragul de 0,1. TBT maxim pe mobil: 80 ms.

## Ce verifică auditul pe tot sitemap-ul

Pentru fiecare dintre cele 196 de pagini indexabile:

- **Răspuns și indexare:** status 200, canonical spre propria adresă, fără `noindex`.
- **Titlu și descriere:**
  - titlu de cel mult 70 de caractere;
  - descriere între 70 și 170 de caractere;
  - fără titluri sau descrieri duplicate pe tot site-ul.
- **Structură:** un singur `h1`; date structurate JSON-LD valide; `alt` la toate imaginile.
- **Limbi:** `x-default` prezent; hreflang reciproc, adică fiecare variantă de limbă trimite înapoi; limba paginii țintă corespunde hreflang-ului.
- **Legături:** legăturile interne nu sunt rupte și nu trec prin redirecționări.

## Deviații găsite și remedieri

| # | Deviație | Remediere |
|---|---|---|
| 1 | `robots.txt` servea fișierul static implicit din `public/`, fără `Sitemap` și fără reguli de excludere. Regulile generate nu ajungeau niciodată la crawlere. | Fișierul static a fost șters. Se servește varianta generată: `Disallow` pentru admin, asistent, dezabonare și paginile de confirmare în toate cele 7 limbi, plus `Sitemap`. Pe staging rămâne `Disallow: /`. |
| 2 | Titluri de peste 70 de caractere: pagina principală în EN/DE/HU/BG/IT/FR, ștanțarea în EN/HU/BG/IT/FR, zincarea în HU. | Titluri rescrise și scurtate. |
| 3 | Descrieri de peste 170 de caractere: pagina principală în RO/DE/BG/IT/FR, ștanțarea în toate limbile, zincarea în HU. | Scurtate. La ștanțare s-a eliminat îndemnul final, care se repetă pe pagină. |
| 4 | Descrieri sub 70 de caractere: contact și politicile de confidențialitate și cookies. | Descrieri complete, în fiecare limbă. |
| 5 | Titlul „Contact \| ARGENTO GROUP” era identic în RO, EN și FR. | Titlu cu orașul și țara, diferit pe limbă. |
| 6 | Accesibilitate 97: demonstrația de ștanțare folosea o listă `<ol>` ale cărei elemente aveau rolul de panou de filă. | Fără JavaScript, etapele sunt secțiuni în ordine. JavaScript le dă rolul de panou doar când activează filele. |
| 7 | Adrese vechi care dădeau 404: confirmările de formular, aliasurile Odoo, `cookie-policy`, `stampare-metal` în EN/HU. | Redirecționări 301 spre paginile echivalente. Harta de migrare e actualizată. |

**Instalările existente:** corecturile de metadate ajung în baza de date printr-o migrare (`2026_12_12_000200_seo_metadate`). Migrarea schimbă doar valorile încă identice cu cele vechi, deci textele editate între timp din admin rămân neatinse.

## Ce rămâne după lansare

- **Core Web Vitals reale** (LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1 la percentila 75): se măsoară din datele Chrome UX Report și Search Console, după ce site-ul are trafic. Valorile de mai sus sunt de laborator.
- **Search Console și GA4:** necesită identificatorii furnizați de beneficiar. Consimțământul și evenimentele din browser sunt implementate și pornesc doar după acord: `quote_step` (inițiere și pașii RFQ), `file_upload` (încărcare reușită; doar număr și extensii, fără nume de fișiere) și `generate_lead` (cerere trimisă, o singură dată pe referință). Calificarea comercială a cererii se face în administrare, deci pe server: trimiterea ei în GA4 cere secretul Measurement Protocol, încă nefurnizat.
- **Hartă intenție → pagină:** `docs/seo/harta-intentii.csv` conține expresiile propuse pe fiecare limbă și pagina-țintă. Se validează cu datele din Search Console după primele săptămâni.
- **Profiluri Google Business:** doar pentru sediile reale, după confirmarea beneficiarului.
- **Staging:** `robots.txt` blochează indexarea. Pe producție se servește automat varianta completă, pe baza variabilei `APP_ENV`.
