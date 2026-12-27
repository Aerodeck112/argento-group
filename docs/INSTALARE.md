# Instalare pe cPanel

Pachetul se construiește cu `php tools/release/release.php package --version=X.Y.Z` și rezultă `dist/argento-group-X.Y.Z-cpanel.zip`. Conține `install.php`, codul, `vendor/` și resursele compilate. Pe server nu sunt necesare Node.js, Composer, SSH, acces root sau procese permanente.

Versiunea curentă: **0.2.2** (21,9 MB, 10.728 fișiere, SHA-256 `a97ddc94c0b880292b8be9094367be55459155a56c1ecab4619d438408783180`). Verificată pe 27.12.2026, pe o bază goală, cu PHP 8.3.6 și MariaDB 10.11:
- instalatorul creează 48 de tabele, administratorul și conținutul inițial în 7 limbi, cu redirecționările de la adresele vechi;
- după instalare se șterg singure cheia de instalare și ambele fișiere `install.php`; `.env` are `APP_ENV=production` și `APP_DEBUG=false`;
- toate cele 203 adrese din `sitemap.xml` răspund 200, la fel imaginile și panoul;
- cheia publică de semnare `argento-release-2026` e inclusă, deci actualizările ulterioare se fac din Administrare → Actualizări (vezi `docs/ACTUALIZARI.md`).

Un site deja instalat se actualizează la 0.2.3 cu arhiva pentru cPanel (`docs/ACTUALIZARI.md`, „Actualizare din cPanel”). Mai jos, despre activarea cheii pentru panou: un site instalat deja cu 0.2.0 sau 0.2.1 nu se reinstalează. Se activează o dată cheia de semnare, apoi se actualizează din panou la 0.2.2 (`docs/ACTUALIZARI.md`, „Activarea cheii”).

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
| Actualizări programate din panou și finalizarea celor copiate din cPanel (`argento:updates`) | la fiecare minut |
| Semnalul către panoul VITIM AI (`vitim-semnal`; nu face nimic fără cod de conectare) | orar |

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
