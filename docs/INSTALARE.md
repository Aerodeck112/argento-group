# Instalare pe cPanel

Pachetul se construiește cu `php tools/release/release.php package --version=X.Y.Z` și rezultă `dist/argento-group-X.Y.Z-cpanel.zip`. Conține `install.php`, codul, `vendor/` și resursele compilate. Pe server nu sunt necesare Node.js, Composer, SSH, acces root sau procese permanente.

Verificat pe 11.12.2026, pe o bază goală, cu PHP 8.3.6 și MariaDB 10.11:
- pachetul 0.2.0 are 30,2 MB și 11.673 de fișiere. Versiunea curentă, 0.2.1, diferă doar prin favicon-ul ARGENTO GROUP (SHA-256 `f1b28f9163956a1cdaf05e1a0da9344657155510189d03a70efda19518fa60cc`);
- instalarea durează aproximativ 50 de secunde. Instalatorul creează 48 de tabele, administratorul și conținutul inițial în 7 limbi (161 de pagini, 82 de redirecționări de la adresele vechi);
- după instalare se șterg singure cheia și ambele fișiere `install.php`, iar `.env` are `APP_ENV=production` și `APP_DEBUG=false`;
- toate cele 203 adrese din `sitemap.xml` răspund 200, la fel imaginile și panoul. Adresele vechi trec prin 301 la paginile noi sau primesc 410.

Versiunea 0.2.0 adaugă, față de 0.1.0: paritatea cu site-ul vechi (cărțile de vizită `/narcis-pop` și `/dorin-botog`, link-urile Facebook și LinkedIn, ANPC, fotografiile rămase, logo-ul galben, redirecționările rămase). Versiunea 0.2.1 înlocuiește favicon-ul moștenit de la platforma Elgarom cu berbecul ARGENTO pe cerc galben, cel de pe site-ul vechi.

## Cerințe

| Cerință | Minim | Unde se setează în cPanel |
|---|---|---|
| PHP | 8.3 | MultiPHP Manager / Select PHP Version |
| Extensii PHP | pdo_mysql, mbstring, openssl, sodium, zip, gd (cu WebP), fileinfo, ctype, tokenizer, xml, dom, curl | Select PHP Version → Extensions |
| Bază de date | MySQL 8.0+ sau MariaDB 10.3+ | MySQL Databases |
| memory_limit | 128M (recomandat 256M; PDF-urile ofertelor folosesc dompdf) | MultiPHP INI Editor |
| max_execution_time | 60 s (recomandat 120 s, pentru backup și actualizări) | MultiPHP INI Editor |
| upload_max_filesize / post_max_size | 32M (desene STEP/DXF/PDF de la clienți) | MultiPHP INI Editor |
| HTTPS | certificat valid | SSL/TLS Status → AutoSSL |
| Cron | o sarcină la fiecare minut | Cron Jobs |
| Spațiu pe disc | ~200 MB pentru aplicație, plus backup-uri | – |

Instalatorul verifică aceste cerințe și le afișează înainte de instalare.

## Variante de amplasare

**A. Recomandat: rădăcina domeniului pe `public/`.**
1. Dezarhivați pachetul în afara `public_html`, de exemplu în `/home/UTILIZATOR/argento`.
2. În cPanel → Domains, setați Document Root pe `/home/UTILIZATOR/argento/public`.

Astfel, codul, `.env` și fișierele private rămân în afara directorului web.

**B. Simplu: totul în `public_html`.** Fișierul `.htaccess` din rădăcină trimite cererile către `public/`. Tot el blochează accesul (403) la `.env`, `vendor/`, `storage/`, cod și backup-uri. La final, instalatorul verifică prin HTTP că acestea nu sunt accesibile.

## Pași

1. **Baza de date.** În cPanel → MySQL Databases, creați o bază (utf8mb4) și un utilizator cu parolă puternică. Dați utilizatorului „ALL PRIVILEGES” pe bază.
2. **Fișierele.** În File Manager, urcați `argento-group-X.Y.Z-cpanel.zip` și alegeți Extract.
3. **Instalatorul.** Deschideți `https://domeniu/install.php`.
4. **Cheia de instalare.** O găsiți în File Manager, în fișierul `storage/app/private/install-key.txt`, cu forma `ARG-…`. Cheia împiedică pe altcineva să instaleze înaintea dumneavoastră.
5. **Formularul.** Completați:
   - adresa site-ului;
   - baza de date;
   - administratorul: nume, email și parola de două ori (minimum 12 caractere, cu litere mari, mici și cifre);
   - emailul pentru notificări. Implicit este contact@argentometal.ro, unde ajung toate cererile.
6. **Instalarea.** Instalatorul:
   - creează `.env`, cu o cheie de criptare nouă și `APP_DEBUG=false`;
   - creează tabelele;
   - importă conținutul în 7 limbi: pagini, tehnologii, companiile grupului, rutele cererilor, registrul afirmațiilor, politicile;
   - creează administratorul și cache-urile;
   - scrie `install.lock` și se șterge singur.

   Durează de obicei 30–60 de secunde.
7. **Cron (obligatoriu).** În cPanel → Cron Jobs, alegeți „Once Per Minute” și puneți comanda:
   ```
   * * * * * /opt/cpanel/ea-php83/root/usr/bin/php /home/UTILIZATOR/argento/artisan schedule:run >/dev/null 2>&1
   ```
   Folosiți calea completă a PHP 8.3. PHP-ul din cron poate fi altul decât cel al site-ului; pe CloudLinux calea este `/opt/alt/php83/usr/bin/php`.
8. **Prima autentificare.** Intrați pe `https://domeniu/admin`, care vă duce la `/admin/autentificare`. Scanați codul QR 2FA și salvați codurile de recuperare.
9. **Configurări inițiale:**
   - SMTP, cu test;
   - prima versiune de tarife (aprobată de administrator);
   - regulile de contact pe țară, înainte de orice campanie;
   - primul backup.

## Ce face cron-ul

| Sarcină | Frecvență |
|---|---|
| Emailurile din coadă, cu reîncercare (`argento:mail`) | la fiecare minut |
| Căutările de firme, în loturi scurte (`argento:prospect`) | la fiecare minut |
| Mesajele de campanie programate, verificate din nou înainte de trimitere (`argento:outreach`) | la 5 minute |
| Backup complet verificat (`argento:backup`) | zilnic, 02:40 |
| Retenție: conversații AI, fișiere temporare, jurnal de audit (`argento:prune`) | zilnic, 03:10 |

Fără cron, site-ul și formularele funcționează. Totuși, emailurile eșuate se reîncearcă doar la vizitele în panou, căutările avansează doar manual („Rulează un lot”), iar backup-urile automate nu rulează.

## Trimiterea reală a campaniilor

Implicit, campaniile rulează **în simulare**: fiecare verificare se face, dar niciun mesaj nu pleacă. Trimiterea reală cere toate cele trei condiții:
1. `APP_ENV=production`;
2. `OUTREACH_REAL_SENDING=true` în `.env`, setat de cine administrează serverul;
3. bifa din Administrare → Setări → Prospectare.

Fiecare mesaj mai are nevoie de o regulă de contact activă și revizuită pentru țara și tipul destinatarului.

## Mutarea pe alt server

1. Din panou, creați și descărcați un backup complet.
2. Instalați pachetul pe serverul nou.
3. Urcați backup-ul din Backup → „Încarcă un backup” și restaurați-l.
