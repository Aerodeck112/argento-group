# Conectarea cu panoul VITIM AI

Stare (27.12.2026): **legat de aplicație în versiunea 0.2.3**. Conectorul e inactiv până când echipa VITIM pune codul
de conectare pe server.

## Ce e activ în 0.2.3

- `config/services.php` → `vitim` (cod, remedieri de la distanță, căi excluse); `.env.example` are variabilele goale.
- `routes/web.php`: `Vitim::routes()`. Proiectul nu avea `/llms.txt`, deci ruta conectorului e folosită.
- `bootstrap/app.php`: middleware-ul conectorului în grupul `web`, după `SecurityHeaders`.
- Scheduler: `vitim-semnal`, orar. Semnalul nu conține date personale.
- După fiecare actualizare (din panou sau din cPanel), o intrare în jurnalul „Lucrări VITIM” (`Vitim::worklog`).
- Pachetul conține fișierul `VERSION`, raportat de semnal.
- În Administrare → Actualizări apare starea: „Conector VITIM AI 2.0.1: conectat / neconfigurat”.
- Teste: `tests/Feature/VitimConnectorTest.php`:
  - fără cod, conectorul nu face nimic;
  - comanda semnată trece fără CSRF și o singură dată;
  - comanda nesemnată primește 401;
  - remedierile se pot opri;
  - etichetele existente nu se dublează;
  - administrarea și paginile utilizatorilor autentificați rămân neatinse;
  - semnalul e semnat și nu conține date personale.

## Cererile din formulare (activ din 0.2.5)

- După fiecare cerere de ofertă sau mesaj de contact, `QuoteController::toVitim()` trimite în panou numele, emailul,
  telefonul, un rezumat (companie, proces, volum anual, descriere de cel mult 1500 de caractere), tipul cererii,
  acordul de marketing (doar dacă a fost bifat) și numărul de referință. **Fișierele tehnice nu se trimit.**
- Trimiterea se face după răspunsul către vizitator și doar dacă site-ul e conectat. O eroare a panoului nu afectează
  cererea, care rămâne salvată și trimisă pe contact@argentometal.ro ca până acum.
- Politica de confidențialitate (7 limbi, actualizată la 28.12.2026) numește VITIM ca persoană împuternicită.
  De încheiat contractul de prelucrare (art. 28 GDPR) între GRUP SIMEX SRL și VITIM.
- Oprire fără actualizare: `VITIM_LEADS=false` în `.env`.

## Ce nu e activ, intenționat

- **Asistentul de chat** (`Vitim::widget()`) nu este inclus: site-ul are asistentul propriu, iar includerea lui ar
  cere lărgirea CSP-ului (scripturi și cadre de pe alt domeniu). Rămâne oprit din motive de securitate.

## Activarea pe server (echipa VITIM)

1. În `.env`, pe server: `VITIM_CONNECTION_CODE=VITIM1-…`. Codul nu intră niciodată în depozit.
2. Ștergeți `bootstrap/cache/config.php`: configurarea e în cache și altfel codul nu e citit. Cron-ul o regenerează
   la următoarea rulare.
3. Verificați în Administrare → Actualizări: „Conector VITIM AI 2.0.1: conectat”.

Paginile ARGENTO GROUP au deja titlu, descriere, canonical, Open Graph, limbă și date structurate. Remedierile SEO nu
adaugă nimic pe ele; s-a verificat pe pagina principală, pe tehnologii, pe cărțile de vizită și în EN.

Conectorul `platforma/app/Support/Vitim.php` (versiunea 2.0.1) leagă platforma, în două sensuri, de panoul VITIM AI
(ai.vitim.ro):

- **site → panou:** semnalul orar (versiuni, spațiu liber: pentru monitorizare), opțional cererile din formulare și
  asistentul de chat;
- **panou → site:** remedieri SEO dintr-o listă fixă (titlu, descriere, canonical, Open Graph, limbă, viewport,
  text alternativ, date structurate, llms.txt). Se completează doar ce lipsește; nimic existent nu se înlocuiește.

Instalarea de referință, cu teste, este în depozitul `Aerodeck112/sevaliamedica` (`docs/integrari/VITIM-AI.md`,
`tests/Feature/Core/VitimConnectorTest.php`). Sursa conectorului: `Aerodeck112/vitim`, `connectors/laravel/`.

## Pași de referință (făcuți în 0.2.3, în `platforma/`)

1. `config/services.php`:

   ```php
   'vitim' => [
       'code' => env('VITIM_CONNECTION_CODE'),
       'remote_fixes' => env('VITIM_REMOTE_FIXES', true),
       'except' => [], // căi publice pe care HTML-ul nu se atinge (vezi mai jos)
   ],
   ```

2. `.env.example`: `VITIM_CONNECTION_CODE=` (gol). Codul real se pune doar în `.env` de pe server, de către echipa
   VITIM; conține secretul site-ului și nu intră niciodată în depozit.
3. `routes/web.php`: `\App\Support\Vitim::routes();`
4. `bootstrap/app.php`, la `withMiddleware`: `$middleware->web(append: [\App\Support\Vitim::class]);`
5. Scheduler (`routes/console.php` sau `withSchedule`):
   `Schedule::call(fn () => \App\Support\Vitim::heartbeat())->hourly()->name('vitim-semnal')->withoutOverlapping(5);`
6. Opțional, după regulile de mai jos: `{{ \App\Support\Vitim::widget() }}` în layoutul public și
   `\App\Support\Vitim::lead([...])` în controllerele formularelor.
7. Un test în suita proiectului, după modelul din Sevalia: cererea semnată trece fără CSRF, cea nesemnată primește
   401, paginile de administrare și cele ale utilizatorilor autentificați rămân neatinse.
8. Rulează toate testele proiectului, apoi include schimbarea în următorul pachet de actualizare, cu un rând în
   jurnalul de modificări.

## De verificat în acest proiect

- Verifică dacă proiectul servește deja `/llms.txt`. Dacă da, cheamă `Vitim::routes(llms: false)`.
- Proiectul trimite antetul Content-Security-Policy. Remedierile SEO nu au nevoie de nimic în plus. Dacă se încarcă și asistentul de chat al panoului, adresa panoului trebuie adăugată la `script-src`, `connect-src`, `img-src` și `frame-src`.
- Completează `except` cu orice cale publică ce afișează date personale și nu este marcată „noindex” (cont de client, coș, finalizare comandă, linkuri personale).
- Conectorul nu atinge niciodată: `admin/*`, `panou/*`, `control/*`, `dashboard/*`, `api/*`, `cont/*`, `livewire/*`,
  `filament/*`, paginile marcate „noindex” și paginile afișate unui utilizator autentificat.
- **Date personale.** Cererile de ofertă și de contact pot ajunge în panou prin `Vitim::lead()`, cu mențiune în politica de confidențialitate și cu `marketing_consent` trimis doar când omul a bifat explicit acordul.

## Siguranță

- Comenzile vin la `POST /vitim/command`, semnate cu secretul site-ului, valabile 5 minute, acceptate o singură dată.
  Orice acțiune din afara listei este refuzată: conectorul nu rulează cod, nu schimbă parole, nu atinge baza de date.
- Starea remedierilor stă în `storage/app/vitim.json`; ștergerea fișierului le oprește. `VITIM_REMOTE_FIXES=false`
  oprește de tot comenzile de la distanță.
- Fără `VITIM_CONNECTION_CODE`, conectorul nu face nimic.

După ce echipa VITIM pune codul pe server și confirmă conectarea, șterge sarcina deschisă din `CLAUDE.md`.
