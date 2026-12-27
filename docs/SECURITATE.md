# Securitate ARGENTO GROUP: audit și protecții (versiunea 0.2.5, 27–29.12.2026)

Auditul a acoperit patru zone, fiecare verificată separat:
- suprafața publică: formulare, încărcări, asistent AI, linkuri;
- autentificarea și panoul: 2FA, sesiuni, roluri, limite;
- actualizările și integrările: backup, restaurare, prospectare, VITIM, pachete;
- serverul și configurarea: `.htaccess`, antete, cookie-uri, proxy.

Regulile `.htaccess` au fost testate pe un Apache 2.4 real, în ambele variante de instalare: rădăcina domeniului pe `public/` și pachetul în `public_html`.

Rezultat: **o problemă critică, cinci mari, nouă medii și paisprezece mici**. Toate cele care țin de cod sunt remediate în 0.2.5 și au teste de regresie (`tests/Feature/SecuritateTest.php`, 15 teste). Ce ține de găzduire, DNS și contracte e în secțiunea „Ce rămâne de făcut”.

Lucruri deja bune, păstrate:
- 2FA obligatoriu și deconectare după inactivitate;
- confirmare cu parolă și cod pentru operațiile sensibile;
- actualizări semnate Ed25519;
- sesiuni criptate;
- CSP cu nonce;
- imaginile încărcate se reencodează;
- jurnal de audit;
- installer cu cheie de instalare care se blochează singur;
- conectorul VITIM cu HMAC, marcaj de timp și nonce;
- istoricul git fără secrete.

## Ce s-a remediat

| Gravitate | Problema | Remedierea |
|---|---|---|
| **Critică** | O a doua autentificare în același browser moștenea 2FA-ul primului cont. Cine afla doar parola unui cont putea intra fără cod. | Fiecare autentificare pornește o sesiune nouă, goală. Marcajul 2FA reține ID-ul utilizatorului, iar o simplă valoare „da” nu mai este acceptată. |
| Mare | Cu `trustProxies('*')`, oricine putea pretinde orice IP prin X-Forwarded-For. Toate limitele de încercări (login, 2FA, formulare, AI) se puteau ocoli. `TRUSTED_PROXIES` din `.env` era ignorat. | Valoarea se citește din configurare: `local` (implicit), `cloudflare`, `none` sau o listă exactă. X-Forwarded-Host nu mai este acceptat. |
| Mare | Cu X-Forwarded-Host, un atacator putea face ca linkul „Deschide cererea în administrare” din emailul echipei să ducă pe domeniul lui (phishing pentru parolă și cod). | Toate linkurile se construiesc doar din `APP_URL` (`URL::forceRootUrl`), iar pe https se forțează și schema. |
| Mare | Limita de coduri 2FA și de confirmări se reseta trimițând un câmp „email” diferit. | După autentificare, cheia limitei este utilizatorul. La login există și o limită pe cont, independentă de IP: 20 de încercări pe oră. |
| Mare | Restaurarea unui backup încărcat accepta orice SQL și orice fișier în `public/media`, inclusiv `.htaccess` și `.php.jpg`. Un cont de administrator compromis ajungea astfel la execuție de cod pe server. | Se acceptă doar instrucțiunile scrise de dump: SET, DROP/CREATE TABLE, INSERT … VALUES. Fiecare se execută separat, prin prepare nativ. În media se restaurează doar imagini și PDF; fișierele ascunse și extensiile de script nu se restaurează. |
| Mare | Lipsea redirecționarea HTTP → HTTPS. Fișierul `error_log` din `public/` era public. | Un bloc de securitate în `.htaccess` (vezi mai jos). |
| Medie | Configurarea 2FA pe alt telefon nu cerea o confirmare recentă. | Se cere parola și codul actual, din ultimele 10 minute. După mutare, celelalte sesiuni ale contului se închid. |
| Medie | Un cont de vânzări putea devia cererile, schimbând adresa unei rute: contact@ nu le mai primea. | Cererile ajung **mereu** și la destinatarii generali (contact@). Schimbarea rutelor, companiilor, setărilor SMTP, prospectării, cookie-urilor, cheilor Google și AI cere confirmare recentă. |
| Medie | Backup-urile descărcate conțineau APP_KEY în clar. Retenția se aplica doar backup-urilor complete. | Descărcarea scoate cheia din manifest. Retenția se aplică pe fiecare tip. |
| Medie | Prospectarea (SSRF): robots.txt urma redirecționări. Lipsea fixarea IP-ului (DNS rebinding). Nu se blocau adresele IPv6 mapate, NAT64, 6to4 și CGNAT. Nu exista limită de mărime la descărcare. | Lista completă de intervale interne; cererea folosește exact IP-ul verificat (CURLOPT_RESOLVE); robots.txt fără redirecționări; oprire la depășirea mărimii. |
| Medie | Fișierele păstrate la erori de validare nu aveau plafon, deci discul se putea umple. | Plafon: atâtea fișiere câte locuri mai are cererea și cel mult 12 păstrări pe oră de la aceeași adresă. |
| Medie | Emailul de confirmare putea fi folosit pentru a trimite mesaje în numele firmei către orice adresă. | Cel mult 3 confirmări pe zi către aceeași adresă. Linkurile din numele și din rezumatul vizitatorului se elimină. |
| Medie | Asistentul AI putea fi blocat sau putea consuma bugetul prin cereri paralele. | Plafon global pe minut, cel mult 3 răspunsuri simultan, timp maxim 25 s. |
| Medie | Fiecare vizită a unui robot pe robots.txt sau sitemap crea o sesiune în baza de date. | Aceste rute nu mai pornesc sesiuni. |
| Medie | Regulile `.htaccess` noi nu ajungeau prin actualizări. | `HtaccessGuard` scrie blocul la instalare, la fiecare actualizare și din cron. |
| Mică | Câmpuri trimise ca listă (`proces[]`, `_locale[]`, `token[]` etc.) produceau erori 500. | Se ignoră. |
| Mică | `safe_url('/\evil.com')` era tratat ca link intern. | Se refuză: `//`, `/\` și caracterele de control. |
| Mică | Verificarea fișierelor IGES era slabă. | Se verifică formatul de 80 de coloane cu secțiunea S. |
| Mică | Schimbarea parolei nu avea limită de încercări. | 5 încercări la 15 minute. |
| Mică | Parola temporară dată de administrator nu trebuia schimbată. | Schimbarea e obligatorie la prima intrare. |
| Mică | O sesiune activă nu expira niciodată. | Durată maximă de 12 ore. |
| Mică | Tokenul CSRF nu se regenera la autentificare. | Se regenerează. |
| Mică | ID-urile sesiunilor apăreau în pagina de securitate. | Se folosește o amprentă HMAC. |
| Mică | Discul privat avea rute `/storage/{path}` active. | Rutele sunt dezactivate. |
| Mică | `install.php` putea reporni dacă lipsea `install.lock`. | Refuză dacă `.env` are deja APP_KEY. |
| Mică | Pachetele de actualizare puteau include chei sau credențiale. | Pachetele exclud `*.secret`, `*.pem`, `*.key`, `auth.json`, `.env*` și `error_log`, oriunde s-ar afla. |
| Mică | Antetul `X-Powered-By: PHP` rămânea vizibil. | Se elimină. `interest-cohort` e înlocuit cu `browsing-topics`. |
| Mică | Textul `llms.txt` din conector folosea datele firmei necurățate. | Se curăță. |
| Mică | Verificările din pagina Securitate dădeau „OK” când serverul nu se putea verifica singur. | Rezultatul apare ca necunoscut. S-au adăugat verificări: TRUSTED_PROXIES, APP_URL https, blocul `.htaccess`, `error_log`, `.git`, `composer.json`, backup-uri. |

Dependențele sunt actualizate: Laravel 13.49, Symfony 7.4.27, Guzzle 8.9, Anthropic SDK 1.25. `composer audit` nu raportează nicio vulnerabilitate.

## Blocul de securitate din `.htaccess`

Actualizările nu înlocuiesc fișierele `.htaccess`, pentru că acolo cPanel scrie versiunea PHP. `App\Support\HtaccessGuard` inserează la începutul lor un bloc între `# BEGIN ARGENTO SECURITY` și `# END ARGENTO SECURITY`. O nouă rulare înlocuiește doar blocul.

Blocul face următoarele:
- `error_log`, `*.log`, `*.sql`, `*.zip`, `*.bak`, `*.env`, `*.ini`, `php.ini`, `.user.ini` și altele asemenea primesc 403;
- listarea directoarelor e oprită;
- antetul `X-Powered-By` e eliminat;
- **redirecționarea spre HTTPS** e activă doar dacă `APP_URL` începe cu `https://`, iar validarea AutoSSL (`/.well-known/acme-challenge/`) rămâne posibilă și pe http;
- în `public/media/`, nimic cu extensie de script, nici „poza.php.jpg”, iar fișierele se afișează izolat (CSP `sandbox`).

Verificat pe Apache 2.4, în ambele variante:
- http → 301 https;
- `.well-known` → 200;
- `/error_log`, `/.env`, `/composer.lock` → 403;
- `/media/evil.php.jpg` → 403;
- listarea `/build/` → 403;
- site-ul, robots.txt și favicon → 200;
- fără `X-Powered-By`.

## Configurare pe server (`.env`)

```
APP_URL=https://argento-group.com      # adresa finală, cu https; linkurile din emailuri se fac doar din ea
SESSION_SECURE_COOKIE=true             # după activarea SSL
TRUSTED_PROXIES=local                  # sau cloudflare, dacă site-ul trece prin Cloudflare; niciodată *
VITIM_LEADS=true                       # false oprește trimiterea cererilor în panoul VITIM
```

`TRUSTED_PROXIES=cloudflare` se folosește doar dacă pe server adresa vizitatorului apare ca IP Cloudflare. Pe găzduirile cu `mod_remoteip` deja configurat rămâne `local`.

**Mutarea pe alt server:** backup-urile descărcate nu mai conțin APP_KEY. Copiați `APP_KEY` din `.env`-ul vechi în cel nou înainte de restaurare, altfel parolele SMTP, cheile API și secretele 2FA nu se pot decripta.

## Ce rămâne de făcut (nu ține de cod)

Toate se fac cu acordul beneficiarului.

1. **Găzduire (cPanel)**
   - 2FA pe contul cPanel și la registrar.
   - „Force HTTPS Redirect”.
   - Rădăcina domeniului pe `public/` (varianta A, recomandată).
   - PHP 8.3 sau 8.4, cu `display_errors=Off` și `error_log` în afara directorului public.
   - ModSecurity sau Imunify360 pornit.
   - Permisiuni: 644 pentru fișiere, 755 pentru directoare, 600 pentru `.env`.
2. **Cloudflare** (opțional, plan gratuit)
   - SSL „Full (strict)”.
   - Reguli WAF administrate.
   - Limite pe POST `/admin/autentificare`, `/solicita-oferta`, `/mesaj`, `/asistent/*`.
   - Apoi `TRUSTED_PROXIES=cloudflare`.
3. **Email:** SPF, DKIM și DMARC pentru argentometal.ro, domeniul de expediere: DMARC întâi `p=none`, apoi `quarantine`. Pentru argento-group.com, dacă nu trimite email: `v=spf1 -all` și DMARC `p=reject`. Plus o înregistrare CAA. Toate se fac doar cu confirmare (DNS).
4. **Backup off-site:** copiile descărcate se păstrează criptate, în afara găzduirii. Restaurarea se testează periodic.
5. **Contracte:**
   - contractul de prelucrare (art. 28 GDPR) GRUP SIMEX SRL ↔ VITIM, pentru cererile trimise în panou;
   - verificarea furnizorului de găzduire și a Anthropic (asistentul AI) în registrul de prelucrări.
6. **Google:** conturi doar cu drepturile minime (Search Console și Analytics doar citire, unde se poate).
7. **Panoul:** cel puțin doi administratori, fiecare cu propriile coduri de recuperare 2FA păstrate offline.
