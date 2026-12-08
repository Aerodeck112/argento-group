# Accese necesare pentru copia integrală și lansare

Stare la 2026-12-08. Fără punctele 1–2, arhiva rămâne doar publică, iar site-ul vechi rămâne **„nepregătit pentru ștergere”**.

| # | Acces | Pentru ce | Cine îl poate da | Prioritate |
|---|---|---|---|---|
| 1 | **Backup nativ al bazei Odoo `euronarcis`**: ZIP cu `dump.sql` (PostgreSQL), `filestore/` și `manifest.json`, toate din aceeași copie | Pagini nepublicate, toate atașamentele originale, traduceri, formulare, redirecționări, SEO din backend | Administratorul contului odoo.com care deține baza (odoo.com → Contul meu → Baze de date → Descărcare). Alternativ, Odoo Support | **critic** |
| 2 | Utilizator Odoo cu drept de **citire** (Website/Editor + Setări tehnice) pe baza `euronarcis` | Inventarul din admin: `website.page`, `website.menu`, `website.rewrite`, formulare, `ir.attachment` cu `website_id = 8`, șabloane e-mail | Administratorul Odoo al grupului | **critic** |
| 3 | Lista modulelor instalate, cu versiuni și personalizări Studio | Restaurare fidelă (modulele Studio sunt specifice bazei) | Admin Odoo: Aplicații, filtru „Instalate”, export | ridicată |
| 4 | Decizia scrisă: **ce înseamnă „dezafectare”** | Baza ține și ERP-ul (facturare, e-Factură, CRM, angajați) și euronarcis.com. Propunem dezactivarea doar a website 8 | Proprietarul grupului | **critic** |
| 5 | Registrarul și DNS-ul pentru **argento-group.com** | Mutarea www de pe `euronarcis.odoo.com` pe noul hosting, certificate, redirecționări | Proprietarul domeniului | la lansare |
| 6 | Serverul **5.2.179.149**, unde răspunde domeniul fără www (certificat self-signed) | Aflat ce rulează acolo și cine îl administrează (pare noul hosting cPanel?) | Hosting / VITIM | ridicată |
| 7 | **argento-group.ro**: dovada controlului domeniului (acum nu are DNS) | Redirecționare spre .com sau domeniu canonic | Proprietarul domeniului | la lansare |
| 8 | Contul **cPanel** de staging: versiunea PHP, extensii, limite de upload, cron, document root | Fixarea dependențelor noului hub | Hosting | ridicată |
| 9 | Google Analytics 4 (`G-ZMC35KR97D`), Search Console, Google Business Profile | Continuitatea măsurătorilor și verificarea domeniului | Cine deține proprietatea GA4 | medie |
| 10 | Contul **Cookiebot** (cbid `2587fa01…`) | Decizie: păstrat sau înlocuit cu gestionarea proprie a consimțământului | De confirmat | medie |
| 11 | Paginile Facebook și LinkedIn | Linkuri corecte (există două adrese Facebook diferite) | Marketing | scăzută |
| 12 | Fișierele originale de brand: logo vectorial (SVG/AI/PDF) și ghid de brand | Paleta „negru, galben, alb” măsurată. Acum am doar PNG-ul din site | Grupul / agenția | ridicată |
| 13 | **Certificatele** ISO 9001/14001/45001 (PDF), cu titular, domeniu și valabilitate | Pagina Calitate și registrul afirmațiilor. Azi zona de certificări de pe site e goală | Responsabilul calitate | ridicată |
| 14 | **fepo.ro**: certificat SSL reînnoit, iar apoi acces la conținut | Inventarul FEPO și rolul exact. Certificatul `*.fepo.ro` a expirat pe 2026-12-01 | Hostingul FEPO (82.79.129.72) | ridicată |
| 15 | Codul site-ului **Grup Simex** (repo `Aerodeck112/grupsimex` e gol, deși există o versiune „0.1.4”) | Reutilizare și coerență în hub | VITIM | medie |
| 16 | Cheile de integrare: API AI, SMTP, API-uri de căutare pentru prospectare, OAuth Google | Modulele RFQ, asistent și prospectare. Fără cheie, integrarea rămâne explicit „neconfigurată” | Beneficiarul | la etapa respectivă |
| 17 | **Reguli de contact pe țară** pentru prospectare: pe ce temei se poate scrie adreselor de departament, generale sau nominale, plus intervalul minim între mesaje (per țară, documentat) | Campaniile. Fără o regulă activă și revizuită de administrator, orice mesaj e exclus la verificare. Trimiterea reală mai cere producție, `OUTREACH_REAL_SENDING=true` și bifa din Setări | Beneficiarul, cu consultantul juridic | înainte de prima campanie reală |

## Ce pot face fără aceste accese
- Captura publică e făcută și verificată (`arhiva/2026-12-08-captura-publica/`). O pot repeta oricând pentru reconcilierea finală.
- Construcția noului hub pe staging poate continua: arhitectură, design, RFQ, panou, instalare și actualizări.
- Datele neconfirmate (capacități, certificări, clienți, rolul FEPO) intră în registrul de validare, nepublicate.
