# Captura publică argento-group.com — 8 decembrie 2026

**Stare: captură publică verificată. NU este arhivă completă.** Site-ul vechi rămâne „nepregătit pentru ștergere” până la backup-ul nativ Odoo, restaurarea verificată și reconcilierea finală (vezi `docs/PLAN-VERIFICARE-RESTAURARE.md`).

## 1. Ce este sursa

| | |
|---|---|
| Platformă | **Odoo 19.0 Enterprise** (`/web/webclient/version_info` → `19.0+e`), Odoo Online (SaaS) |
| Bază de date | `euronarcis` (`www.argento-group.com` e alias DNS pentru `euronarcis.odoo.com`, IP 51.77.236.189) |
| Nume companie în Odoo | GRUP SIMEX |
| Site-uri în aceeași bază | website 6 (implicit, login), **website 7 = euronarcis.com**, **website 8 = argento-group.com** |
| Aplicații instalate (`/website/info`) | Vânzări, Facturare, **România – Contabilitate și e-Factură**, CRM, Website, Proiect, Fișe de pontaj, Angajați, Documente, Semnături, Helpdesk, Studio, Marketing e-mail/SMS/social, Automatizare marketing, Live Chat, Sondaje, Calendar, Contacte, Discuss |
| Limbi publice | română (implicit, fără prefix), engleză `/en`, maghiară `/hu` |
| Domeniu fără www | `argento-group.com` → 5.2.179.149, HTTP 302 spre HTTPS, iar HTTPS are **certificat self-signed** (alt server decât Odoo) |
| argento-group.ro | nu are DNS public (inaccesibil) |

> ⚠ **Consecință critică:** „ștergerea site-ului vechi” NU poate însemna ștergerea bazei Odoo.
> Aceeași bază ține ERP-ul grupului (facturare, e-Factură, CRM, angajați, documente) și site-ul euronarcis.com.
> Dezafectarea se limitează la website 8: dezactivare sau depublicare și eliberarea domeniului, după aprobarea explicită a proprietarului.

## 2. Ce am recuperat (doar partea publică)

| Categorie | Număr | Dimensiune |
|---|---:|---:|
| Pagini HTML (29 RO + 29 EN + 29 HU, inclusiv blog gol, confirmări formular și `/website/info`) | 87 | 3,5 MB |
| Imagini raster: variantele afișate plus **atașamentul integral** `/web/image/<id>` pentru fiecare ID | 330 (160 ID-uri de atașament, 158 fișiere unice după hash) | 45,6 MB |
| Forme SVG decorative Odoo | 318 | 1,5 MB |
| PDF: „Papuci de reazem Argento.pdf” (`/web/content/51127`) | 1 | 4,3 MB |
| CSS/JS ale temei (bundle-urile Odoo) | 4 | 5,2 MB |
| Fonturi Odoo (FontAwesome, iconuri UI) | 4 | 0,2 MB |
| Fonturi de brand **Bebas Neue + Montserrat** (Google Fonts, OFL), în `fonturi-externe/` | 12 fișiere | 0,4 MB |
| Capturi de ecran pagină întreagă: 31 de pagini × desktop/mobil, în `capturi/` | 62 | 41 MB |
| Texte extrase per pagină și limbă, în `texte/` | 87 | — |

Fiecare fișier are în `manifest.json` / `manifest.csv` URL-ul, limba, tipul, codul HTTP, dimensiunea, **SHA-256**, calea din arhivă și paginile pe care apare. `SHA256SUMS` acoperă toate fișierele capturii.

**Copia navigabilă offline:** `offline/`. Se deschide cu un server local:

```bash
python3 -m http.server -d arhiva/2026-12-08-captura-publica 8080
```

Apoi accesați `http://localhost:8080/offline/`.

**Verificare cu originea veche blocată** (`verificare-offline.json`): 87 de pagini încărcate, cu toate cererile spre internet blocate.
- **0 cereri spre argento-group.com.**
- Lipsesc 3 resurse: `/website/translations?lang=…`, JSON generat dinamic de JS-ul Odoo. Nu e conținut.
- Gazdele externe la care se încearcă conectarea sunt Cookiebot, Google Tag Manager și Google Fonts. Fonturile sunt arhivate separat.

### Identitate vizuală măsurată din tema Odoo
- `o-color-1` **#FFC40E** (galben), `o-color-2` **#0F1011** (negru), `o-color-3` #E9ECEF, `o-color-4` #FFFFFF.
- Titluri: **Bebas Neue**. Text: **Montserrat**.
- Logo „ARGENTO” alb cu pasăre, în antet. Fișierul original vectorial (SVG/AI) nu e public și trebuie cerut grupului.

### Integrări și active externe (proprietar și export de confirmat)
| Activ | Identificator | Proprietar / export |
|---|---|---|
| Google Analytics 4 | `G-ZMC35KR97D` | de confirmat; export prin acces la proprietatea GA4 |
| Cookiebot | cbid `2587fa01-916d-42af-8b28-a2dc3c0fe3f0` | de confirmat; contul Cookiebot |
| LinkedIn | linkedin.com/company/argento-group-romania | grupul |
| Facebook | facebook.com/argento.group și profile.php?id=100087476215806 (două adrese diferite) | de clarificat care e oficială |
| Twitter | `/website/social/twitter` → 404 (neconfigurat) | — |
| vCard echipă | vcard.link/card/Ddyv.vcf, vcard.link/card/Dkdt.vcf | serviciu extern. **Nu am descărcat** (date personale) |
| Formulare | `/contactus` și `/produse-stantate` → `/website/form/`. Destinația (CRM, e-mail sau Helpdesk) se vede doar în admin | Odoo |
| Helpdesk | `/your-ticket-has-been-submitted` există, deci un formular de tichete trimite în Helpdesk | Odoo |

## 3. Ce NU am putut recupera fără acces administrativ
Captura publică nu poate vedea:
- pagini **nepublicate** sau ciorne, versiuni istorice, pagini fără link sau din alte site-uri ale bazei;
- **toate** atașamentele (`ir.attachment`), inclusiv imagini încărcate dar nefolosite, PDF-uri și certificate fără link public;
- **originalul înainte de optimizarea Odoo.** Unde Odoo a păstrat originalul, l-am cerut prin `data-original-id`. Altfel am salvat cea mai mare variantă servită;
- configurația formularelor (câmpuri, destinatari, model țintă), șabloanele de e-mail, redirecționările (`website.rewrite`), meniurile ascunse, SEO per pagină din backend, traducerile neterminate;
- **datele comerciale**: lead-uri CRM, tichete, contacte, mesaje. Sunt private și NU fac parte din noul site. Se exportă separat, cu acces restricționat;
- logo-urile certificărilor de pe pagina principală. Zona „Standarde calitative certificate” apare **goală** pe site-ul live (vezi `capturi/acasa--desktop.jpg`). Fișierele certificatelor nu sunt publice.

## 4. Observații despre conținut (pentru registrul de validare)
- Pagina `/grupsimex`: **Grup Simex SRL este „firma de bază”**, alături de FEPO și Elgarom. Grup Simex face strunjire, frezare, electroeroziune și așchiere.
- Pagina principală descrie **FEPO STEEL ENGINEERING** (pe site e scris „ENGENEERING”) prin „inginerie, fabricarea sculelor și construcția de ștanțe și matrițe” și „furnizor de top al industriei construcțiilor”. Ambele afirmații trebuie validate.
- „ARGENTO METAL … peste 20 de ani experiență” apare de 3 ori (RO/EN/HU). Brief-ul cere eliminarea denumirii din textele noi. Adresele `contact@` și `dpo@argentometal.ro` rămân funcționale până la o decizie separată.
- Gabaritul de zincare: argento-group.com spune 1950 × 1000 × 450 mm, elgarom.ro spune 1900 × 1200 × 450 mm. **De reconciliat.**
- `/terms` este șablonul Odoo de condiții de vânzare („GRUP SIMEX”), separat de `/termeni-si-conditii`. Necesită o decizie juridică.
- SEO: 21 din 29 de pagini RO nu au meta description, 539 din 626 de imagini nu au alt, iar 15 pagini au H1 lipsă sau multiplu. Bannerul de cookies trimite la `/cookie-policy`, care dă 404.
- Placeholder-ul Odoo `info@yourcompany.example.com` a rămas în cod.

## 5. Fișiere
`manifest.json`, `manifest.csv`, `SHA256SUMS`, `sitemap.xml`, `robots.txt`, `linkuri-externe.json`, `fisiere/` (octeți originali), `offline/`, `texte/`, `capturi/`, `fonturi-externe/`, `verificare-offline.json`.
Harta de migrare URL cu URL: `docs/migrare/harta-migrare.csv`.
Scripturile din `tools/arhivare/` refac captura identic: `crawl.py`, `offline.py`, `capturi.js`, `verifica-offline.js`, `harta_migrare.py`.
