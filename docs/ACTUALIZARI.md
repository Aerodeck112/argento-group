# Actualizări ZIP – creare, semnare, instalare, recuperare

## Principiu

Pe server se instalează doar pachetele **semnate** cu cheia privată Ed25519 a emitentului. Cheia publică de verificare face parte din cod (`config/argento.php` → `updates.public_keys`). Cheia privată **nu** se află pe server și **nu** intră în pachete.

Un pachet conține:
- `manifest.json`: versiunea, versiunea minimă de la care se poate actualiza, PHP minim, extensii, changelog, hash-ul SHA-256 al fiecărui fișier și lista de fișiere de șters;
- `manifest.sig`: semnătura detașată a manifestului;
- `files/…`: fișierele.

## Actualizare din panou, cu sursa online (de la 0.2.9)

1. Versiunea se mărește în `platforma/config/argento.php` și se urcă pe GitHub. Opțional, se adaugă o notă în `tools/release/note/X.Y.Z.md`.
2. Workflow-ul `.github/workflows/release.yml` construiește pachetul și îl semnează cu secretul `ARGENTO_RELEASE_KEY`, adică conținutul fișierului `argento-release-2026.secret`, păstrat doar în GitHub → Settings → Secrets and variables → Actions. Îl verifică (`release.php verify`) și publică un GitHub Release `vX.Y.Z` cu:
   - `argento-group-update-X.Y.Z.zip`;
   - `latest.json` (versiune, fișier, SHA-256, dimensiune, note);
   - `files-X.Y.Z.json`.
3. Site-ul citește `…/releases/latest/download/latest.json` cel mult o dată la 6 ore, prin cron. Citește și când apăsați „Caută acum”. Folosește adresele de descărcare, nu API-ul GitHub, deci nu există limită de cereri. Sursa se schimbă cu `UPDATES_FEED` în `.env`; dacă variabila e goală, rămâne doar încărcarea manuală.
4. Administrare → Actualizări → „Descarcă și verifică”. Pachetul ajunge în `incoming/` și trebuie să aibă hash-ul anunțat. Trece apoi prin aceleași verificări ca un pachet încărcat de mână, iar instalarea cere parola și codul 2FA.

Fără secretul de semnare, workflow-ul doar avertizează și nu publică nimic. Site-ul nu instalează niciodată un pachet nesemnat sau semnat cu altă cheie.

## Ce se verifică la upload (înainte de orice modificare)

1. Dimensiunea maximă (120 MB), numărul de fișiere și dimensiunea totală dezarhivată.
2. Fiecare cale: fără `..`, fără căi absolute, fără `\`, fără caractere de control. Link-urile simbolice sunt respinse, la fel arhivele cu raport de compresie suspect (arhive-bombă).
3. Semnătura manifestului, verificată cu cheile publice de încredere.
4. Aplicația și versiunile: pachetul trebuie să fie mai nou decât versiunea instalată și compatibil cu ea (`min_from`). Se verifică și PHP-ul și extensiile cerute.
5. Fiecare fișier din pachet trebuie declarat în manifest, cu hash-ul corect. Orice fișier în plus este respins.
6. Nicio cale nu poate atinge zonele protejate: `.env`, `storage/` (fișiere private, backup-uri, jurnale), `public/media/`, `bootstrap/cache/`, `install.lock`.

Respingerile verificate în teste:
- pachet modificat după semnare: „Fișier modificat după semnare: routes/web.php”;
- pachet nesemnat;
- pachet semnat cu o cheie necunoscută;
- versiune incompatibilă.

## Actualizare din cPanel, fără panou (de la 0.2.3)

Arhiva `argento-group-X.Y.Z-actualizare-cpanel.zip` se face cu `php tools/release/release.php cpanel-update --version=X.Y.Z`. Conține aceleași fișiere ca pachetul semnat, fără manifest și fără semnătură. Nu conține `.env`, `storage/`, `public/media/`, `bootstrap/cache/`, fișierele `.htaccess`, `.user.ini` sau `php.ini` și nici `install.php`.

1. cPanel → File Manager → folderul aplicației, cel care conține `artisan`. În varianta B de instalare acesta e `public_html`.
2. Upload, apoi Extract peste fișierele existente, cu suprascriere.
3. Gata: în cel mult un minut cron-ul (`argento:updates`) observă că fișierele au o versiune mai nouă decât configurarea din cache. Fără cron, același lucru se întâmplă la deschiderea paginii Administrare → Actualizări. Aplicația:
   - golește cache-urile;
   - rulează migrațiile noi, cu backup al bazei de date înainte;
   - oprește un mod mentenanță rămas de la o încercare întreruptă;
   - închide încercările agățate;
   - regenerează cache-urile;
   - scrie actualizarea în Istoric.

De la 0.2.5, la finalizare și apoi din cron se scrie și blocul de securitate din `.htaccess`, între marcajele `# BEGIN ARGENTO SECURITY` și `# END ARGENTO SECURITY`. Restul fișierului, inclusiv liniile scrise de cPanel pentru versiunea PHP, rămâne neatins. Redirecționarea spre HTTPS se adaugă doar când `APP_URL` începe cu `https://`. Detalii în `docs/SECURITATE.md`.

În 0.2.6 s-au adăugat doar mesajele de validare în română pentru panou (`lang/ro/validation.php`), fără migrații.

În 0.2.7:
- prospectarea are sursa „claude” (`Providers::claude()` → `Assistant::research()`): Claude caută pe web, cu instrumentul `web_search`, site-urile oficiale ale firmelor potrivite. Folosește cheia din Administrare → Asistent AI, iar costul (tokeni + 10 USD la 1000 de căutări) intră în bugetul AI. Fiecare site trece apoi prin analiza cu dovezi, ca la celelalte surse.
- `2026_12_30_000100_elimina_dorin_botog` scoate cardul, fotografia și cartea de vizită ale lui Dorin Boțog și adaugă 301 `/dorin-botog` → Contact.
- `2026_12_30_000200_corecturi_0_2_7` completează corectura din 0.2.4 pentru instalările venite direct de la 0.2.3: setările JSON și notele cu o frază adăugată.
- A fost testată e2e actualizarea directă 0.2.3 → 0.2.7. Baza rezultată e identică cu o instalare nouă: diferă doar id-ul media al logo-ului.

În 0.2.8:
- „Setări prospectare” apare în meniu (Prospectare) și ca filă în paginile de prospectare. Avertismentul de simulare arată care dintre cele trei condiții lipsește.
- `argento:updates` (cron, în fiecare minut) regenerează cache-urile când `.env` e mai nou decât `bootstrap/cache/config.php`. O modificare făcută din cPanel se aplică astfel în cel mult un minut.

Site-ul răspunde normal și între dezarhivare și finalizare. În 0.2.4, migrarea corecturii de texte (`docs/CORECTURA-TEXTE-RO.md`) rulează tot la finalizare, după backup. Rutele noi (de exemplu cea a conectorului VITIM) funcționează după finalizare.

## Instalarea (Administrare → Actualizări)

1. Încărcați pachetul. Dacă e mai mare decât limita de upload, urcați-l prin File Manager în `storage/app/private/updates/incoming/` și alegeți-l din listă.
2. Pagina de revizuire afișează changelog-ul, numărul de fișiere modificate, noi și șterse, cerințele și spațiul liber.
3. Confirmați cu parola și un cod 2FA **nou**.
   - De la 0.2.3, dacă cron-ul rulează, confirmarea doar **programează** actualizarea, iar cron-ul o instalează din linia de comandă, fără limita de timp a paginii web. Pe hosting partajat, pagina web poate fi întreruptă după 1–5 minute. Reîncărcați pagina pentru jurnal.
   - Fără cron, actualizarea rulează în pagină, ca înainte.
   - O încercare al cărei proces a fost oprit de server se închide singură: „întreruptă, nimic schimbat” dacă s-a oprit înainte de înlocuirea fișierelor, altfel „eșuat, necesită intervenție”. Nu mai blochează următoarea actualizare.
4. Platforma execută automat:
   1. blocare exclusivă (o singură instalare simultan);
   2. **backup verificat** al bazei de date și al fiecărui fișier care va fi suprascris sau șters;
   3. dezarhivare în **staging**, recalcularea hash-urilor și verificarea sintaxei PHP pentru codul propriu;
   4. mod mentenanță, apoi înlocuirea fiecărui fișier prin scriere temporară și redenumire atomică;
   5. **migrațiile** bazei de date, urmărite în tabela `migrations`;
   6. **verificări de sănătate**: `/health` cu token (răspunde, baza de date funcționează, versiunea e cea nouă) și, dacă HTTP spre propriul domeniu e blocat, o verificare internă;
   7. la orice eroare: **restaurare automată** a fișierelor (cele noi se elimină) și a bazei de date, dacă migrațiile au pornit; apoi ieșirea din mentenanță.
5. Istoricul păstrează jurnalul complet al fiecărei instalări.

Conținutul, utilizatorii, cererile, conversațiile AI, setările, fișierele încărcate și `.env` nu sunt atinse. Nici fișierele de server `.htaccess`, `public/.htaccess`, `.user.ini` și `php.ini` nu sunt atinse.

### Pachetul potrivit

| Fișier | La ce folosește | Unde se pune |
|---|---|---|
| `argento-group-X.Y.Z-cpanel.zip` | instalare nouă, pe un server gol | File Manager → Extract, apoi `install.php` |
| `argento-group-update-X.Y.Z.zip` | actualizarea unui site deja instalat | Administrare → Actualizări |

Pachetul de instalare încărcat în Actualizări este respins, pentru că nu are semnătură și manifest. Folosiți fișierul care are `update` în nume.

### Probleme cunoscute pe cPanel (moștenite din experiența Elgarom)

- **Site-ul trece pe alt PHP.** cPanel păstrează versiunea PHP a domeniului în `.htaccess`. Actualizările nu ating acest fișier, dar dezarhivarea pachetului complet peste un site existent îl înlocuiește. Rezolvare: cPanel → MultiPHP Manager → alegeți altă versiune → Apply → reveniți la 8.3 → Apply.
- **Cron-ul rulează alt PHP.** Folosiți calea completă `/opt/cpanel/ea-php83/root/usr/bin/php` (pe CloudLinux: `/opt/alt/php83/usr/bin/php`).
- **Serverul blochează cererile către propriul domeniu.** Verificarea `/health` se face atunci din interiorul aplicației, iar jurnalul arată motivul. Un răspuns HTTP 500 declanșează în continuare restaurarea automată.

**Limitare asumată:** rollback-ul automat restaurează baza de date din backup-ul făcut chiar înainte de actualizare. Pentru migrațiile ireversibile, restaurarea se face din acel backup. Datele scrise *în timpul* celor câteva secunde de mentenanță nu există, pentru că site-ul este în mentenanță. Nu există o promisiune de rollback universal pentru orice tip de modificare externă (de exemplu fișiere modificate manual pe server după actualizare).

## Recuperare dacă panoul nu mai pornește

Din cPanel → Terminal, sau cu o sarcină cron temporară dacă hostingul nu are Terminal:

```
cd /home/UTILIZATOR/argento
php recover.php status
php recover.php list
php recover.php restore-code argento-pre_actualizare-AAAAMMZZ-HHMMSS-xxxxxx.zip
php recover.php restore-db   argento-pre_actualizare-AAAAMMZZ-HHMMSS-xxxxxx.zip
php recover.php maintenance-off
```

- `recover.php` nu depinde de framework, rulează doar în linia de comandă (din web răspunde 404) și verifică hash-urile backup-ului înainte de restaurare.
- Ultima soluție: restaurați backup-ul complet zilnic cu `php artisan argento:restore <fișier>` sau din panou.
- Fără Terminal: arhiva de backup se poate deschide cu File Manager. Folderul `code/` conține fișierele vechi; copiați-le peste cele curente fără să ștergeți `.env`, `storage/` și `public/media/`. Dacă folderul `bootstrap/cache/` lipsește, creați-l gol. Goliți apoi `storage/framework/views/` (vederile compilate ale versiunii noi). `database.sql` se importă din phpMyAdmin. Dump-ul conține și structura tabelelor de sesiuni și cache, deci importul merge și într-o bază goală.

## Crearea și semnarea unei actualizări (pe calculatorul de dezvoltare)

Cerințe locale: PHP 8.3 cu extensiile sodium și zip, Composer, Node.js 20+.

```bash
# o singură dată, înainte de primul pachet: perechea de chei
php tools/release/release.php keygen ~/chei-argento
# cheia publică afișată se adaugă în platforma/config/argento.php → updates.public_keys
# la o rotație ulterioară: noua cheie publică se livrează printr-o actualizare semnată cu cheia veche
```

```bash
# pachet complet pentru o instalare nouă
php tools/release/release.php package --version=1.0.0
```

```bash
# actualizare semnată 1.0.0 → 1.1.0
php tools/release/release.php update --version=1.1.0 --min-from=1.0.0 \
    --previous=dist/files-1.0.0.json \
    --key=~/chei-argento/argento-release-2026.secret \
    --changelog=CHANGELOG-1.1.0.md
```

```bash
# verificare independentă
php tools/release/release.php verify dist/argento-group-update-1.1.0.zip
```

Reguli:
- Păstrați lista de fișiere a fiecărei versiuni publicate: din ea se calculează fișierele de șters la următoarea actualizare. Listele se păstrează în depozit, în `tools/release/versiuni/files-<versiune>.json`, pentru că `dist/` nu intră în git. La următoarea actualizare: `--previous=tools/release/versiuni/files-0.2.4.json`.
- Migrațiile noi se adaugă în `platforma/database/migrations/` și nu se modifică după publicare.
- Cheia privată se păstrează offline: manager de parole, stick criptat. Dacă este compromisă, publicați imediat o actualizare semnată care înlocuiește cheia publică.

## Cheia de semnare ARGENTO GROUP

- Generată pe 27.12.2026: `argento-release-2026`. Cheia publică e în `config/argento.php` începând cu versiunea 0.2.2.
- Cheia privată (`argento-release-2026.secret`) a fost predată beneficiarului și nu se află în git, pe hosting sau în pachete. Pentru fiecare actualizare nouă, fișierul se pune la dispoziție doar pe durata semnării și apoi se șterge de acolo.
- Dacă cheia privată se pierde, actualizările din panou nu mai pot fi semnate. Atunci se generează o pereche nouă, iar cheia publică nouă se pune o dată manual, ca la activarea de mai jos.

### Activarea cheii pe un site instalat cu 0.2.0 sau 0.2.1

Versiunile 0.2.0 și 0.2.1 au fost livrate fără cheie publică, deci panoul lor respinge orice actualizare („Semnătura nu este validă”). Activarea se face o singură dată, din cPanel → File Manager, în folderul aplicației (cel care conține `artisan`):
1. urcați `activare-cheie-semnare.zip` și alegeți Extract, cu suprascriere. Se înlocuiește doar `config/argento.php`, care e identic cu cel din 0.2.0, plus cheia publică;
2. ștergeți fișierul `bootstrap/cache/config.php`. Configurarea se regenerează singură; până la actualizare, panoul afișează versiunea 0.2.0;
3. în Administrare → Actualizări încărcați `argento-group-update-0.2.2.zip`.

De la 0.2.2 încolo, toate actualizările se fac doar din panou.

## Verificare făcută (27.12.2026, versiunea 0.2.3, copie locală)

Situația de pe server, reprodusă: 0.2.1 instalat, cu configurare și rute în cache, plus o încercare 0.2.2 rămasă „în curs”, cu folder de staging.
- Dezarhivarea arhivei cPanel 0.2.3 peste instalare: `.env` neatins, `install.php` absent. Site-ul răspunde 200 și înainte de cron.
- `argento:updates` (cron): „Actualizare manuală 0.2.1 → 0.2.3: instalat”. Încercarea 0.2.2 e închisă ca „întreruptă”, staging-ul șters, cache-urile regenerate cu MySQL. Toate cele 203 adrese din sitemap răspund 200, iar `POST /vitim/command` nesemnat primește 401.
- Eroare găsită și reparată: după golirea cache-ului, configurarea era recitită fără `.env` și cădea pe SQLite. Problema afecta și actualizarea din panou pe orice server cu configurare în cache: migrațiile ar fi eșuat, cu restaurare automată.
- Actualizare din panou programată (cheie de test, doar în copia locală): „programată”, apoi cron → 0.2.3 → 0.2.4 „instalat”, cu backup și `/health` OK. Cheia de test a fost ștearsă.

## Verificare făcută (27.12.2026, cheia argento-release-2026, copie locală)

- instalare curată 0.2.1 (fără cheie), apoi actualizarea 0.2.2: respinsă cu „Semnătura nu este validă”, cum era de așteptat;
- după activarea cheii (`config/argento.php` înlocuit, `bootstrap/cache/config.php` șters): „Instalat: 0.2.0 → 0.2.2”. Backup-ul de dinainte s-a creat, favicon-ul și subsolul s-au actualizat, iar toate cele 203 adrese din sitemap răspund 200;
- actualizarea 0.2.2 șterge 945 de fișiere de dezvoltare din `vendor/` (teste, changelog-uri, fișiere git) aduse de build-urile anterioare, în care Composer instalase pachetele din sursă. Niciunul nu este folosit de aplicație;
- instalare curată 0.2.2: 48 de tabele, cheia prezentă, toate cele 203 adrese răspund 200.

## Verificare făcută (08.12.2026, cheie de test, copie locală)

- pachet complet 0.1.0 → instalare curată reușită;
- actualizare semnată 0.1.0 → 0.1.1: „Instalat: 0.1.0 → 0.1.1”, site-ul răspunde 200;
- pachet 0.1.2 modificat după semnare (un rând adăugat în `routes/web.php`): respins cu „Fișier modificat după semnare: routes/web.php”, versiunea rămâne 0.1.1.

Cheia de test a fost folosită doar în copia locală și a fost ștearsă.
