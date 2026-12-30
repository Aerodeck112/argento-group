# ARGENTO GROUP — hub industrial european pentru componente metalice

Brief-ul complet: `docs/BRIEF.md`. Vizitatorul principal e responsabilul de achiziții sau inginerul cu un reper de fabricat. KPI: cereri tehnice calificate și oportunități convertite.

## Identitate (din brief)
- Brand public: **ARGENTO GROUP**. Hub-ul prezintă **ELGAROM, FEPO și Grup Simex**. Grafia confirmată e „FEPO”.
- **Peste tot scrie ARGENTO GROUP** (decizia beneficiarului, 08.12.2026): ARGENTO GROUP execută, proiectează și zincuiește în textele comerciale. ELGAROM, FEPO și Grup Simex se pomenesc doar unde e vorba de grup (secțiunea companii, subsol). Politicile păstrează operatorul legal GRUP SIMEX SRL. Rutarea internă a cererilor rămâne pe companii.
- **„Argento Metal” nu apare în textele comerciale noi.** Originalele rămân intacte în `arhiva/`.
  Adresele `@argentometal.ro` (contact@, dpo@) sunt funcționale: nu se înlocuiesc automat.
- Domeniu de lucru: argento-group.com (configurabil, staging). Domeniul canonic, DNS-ul și redirecționările se fac doar cu confirmare.

| Companie | Rol după sursele grupului | Stare |
|---|---|---|
| Grup Simex SRL | „firma de bază” a grupului (`/grupsimex`): ștanțare progresivă (confirmat 08.12.2026), strunjire, frezare, electroeroziune. Sediu: Str. Mureșului 1/A, Nazna, com. Sâncraiu de Mureș; CUI RO14953210, J26/846/2002 (ANAF). Operatorul de date al site-ului | repo `Aerodeck112/grupsimex` gol |
| ELGAROM | Zincare electrolitică slab acidă (agățat și tamburi), Str. Barajului 3, Târgu Mureș | platformă proprie în `Aerodeck112/elgarom` (Laravel 13, v1.1.1) |
| FEPO (Steel Engineering) | Proiectează și produce ștanțele (confirmat de beneficiar, 08.12.2026) | fepo.ro are SSL expirat (2026-12-01) |
| Euro Narcis | Folosește aceeași bază Odoo (euronarcis.com = website 7). **Nu face parte din hub** dacă nu se confirmă | — |

Atenție: Simex SA din Șimleu Silvaniei (mobilier) nu are legătură cu grupul.

## Site-ul vechi — reguli critice
- argento-group.com = **website 8** în baza **Odoo 19.0 Enterprise** `euronarcis` (Odoo Online). Aceeași bază ține ERP-ul (facturare, e-Factură, CRM, angajați, documente) și euronarcis.com.
- **Nu se șterge niciodată baza.** Dezafectarea înseamnă doar website 8, după restaurare verificată și aprobare scrisă. Vezi `docs/PLAN-VERIFICARE-RESTAURARE.md`.
- Backup-urile native (dump, filestore) **nu intră în git**: repo-ul e public.
- Captura publică: `arhiva/2026-12-08-captura-publica/` (manifest SHA-256, offline, capturi). Scripturile sunt în `tools/arhivare/`.

## Afirmații tehnice
- Orice valoare (capacități, 63–315 tf, toleranțe, vechime, ISO, clienți, sectoare) intră în registrul de validare, cu sursă, responsabil și dată de revizie.
- Se publică doar după aprobare.
- Gabaritul de zincare: rămâne 1950 × 1000 × 450 mm (decizia beneficiarului, 08.12.2026). elgarom.ro afișează încă 1900 × 1200 × 450 mm: de aliniat acolo.
- 08.12.2026: beneficiarul a aprobat global toate afirmațiile existente, cu verificare ulterioară una câte una. Afirmațiile noi intră tot prin registru.
- Toate cererile (RFQ) ajung pe contact@argentometal.ro; ruta stabilește doar compania responsabilă.
- Logo-urile partenerilor (Meusburger, voestalpine, Bosch Rexroth, Hoffmann, Walter, Büttner) nu se prezintă ca clienți.
- Se distinge ștanța sau matrița de deformare la rece de matrița de injecție sau turnare.
- EN: „progressive stamping die”, „electrolytic zinc plating”.

## Identitate vizuală măsurată (tema Odoo)
- Galben `#FFC40E`, negru `#0F1011`, gri `#E9ECEF`, alb.
- Fonturi: Bebas Neue (titluri), Montserrat (text).
- Galbenul se folosește doar pentru selecție, mișcare mecanică și acțiunile principale.

## Tehnic
- Laravel + MySQL/MariaDB pe cPanel, cu instalare fără SSH, Node sau Composer. Același model ca platforma Elgarom: actualizări ZIP semnate Ed25519, outbox și cozi în DB plus cron.
- Versiunile noi (de la 0.2.9): se mărește `version` în `platforma/config/argento.php` și se urcă pe GitHub. Workflow-ul `Release` semnează pachetul cu secretul `ARGENTO_RELEASE_KEY` și îl publică. Site-ul îl anunță în Administrare → Actualizări, iar instalarea se face din panou. ZIP-ul pentru cPanel (`release.php cpanel-update`) rămâne varianta de rezervă.
- Limbi: RO (fără prefix), EN, HU, DE, BG, IT, FR.
- Rezultatele cercetării: `docs/research/`. Harta de migrare: `docs/migrare/harta-migrare.csv`.
- Subsol: „POWERED BY VITIM”.

## Sarcină deschisă: conectarea cu panoul VITIM AI

Conectorul `platforma/app/Support/Vitim.php` e legat de aplicație în versiunea 0.2.3 (vezi `docs/INTEGRARE-VITIM-AI.md`).
Rămân de făcut:
- echipa VITIM pune codul de conectare în `.env` pe server;
- `Vitim::lead()` e activ din 0.2.5 (mențiunea e în politica de confidențialitate, 28.12.2026; beneficiarul a cerut „activează tot”, verifică ulterior). De încheiat contractul art. 28 GDPR GRUP SIMEX SRL ↔ VITIM.
- asistentul de chat VITIM rămâne oprit (ar cere lărgirea CSP-ului).

## Securitate
Auditul și regulile de păstrat: `docs/SECURITATE.md` (TRUSTED_PROXIES fără „*”, linkuri doar din APP_URL, 2FA legat de utilizator, restaurare doar din dump-uri proprii, bloc `.htaccess` gestionat de `HtaccessGuard`).

După ce conectarea e confirmată pe server, șterge această secțiune.
