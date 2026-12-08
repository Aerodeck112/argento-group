# Verificarea restaurării și criteriile de dezafectare

Regula: orice element lipsă sau orice restaurare neverificată ține site-ul vechi în starea **„nepregătit pentru ștergere”**.
Dezafectarea e o operațiune separată, aprobată explicit și în scris de proprietar. Se limitează la **website 8 (argento-group.com)** din baza `euronarcis`, care conține și ERP-ul grupului și euronarcis.com.

## Pasul A — Backup nativ (necesită accesul 1 din `ACCES-NECESAR.md`)
1. Backup complet din odoo.com: `dump.sql` + `filestore/` + `manifest.json`, aceeași copie, cu data și ora consemnate.
2. Hash SHA-256 pentru ZIP și pentru fiecare fișier din filestore. Hash-ul se trece în raport.
3. **Nu intră în git.** Repo-ul `Aerodeck112/argento-group` e public, iar dump-ul conține date personale, facturi și secrete (`ir.config_parameter`, servere de mail).
4. Două copii independente, criptate cu `age`:
   - una cu cheia beneficiarului, pe un mediu controlat de el;
   - una cu cheia de operare, pe un stocaj în afara hostingului care va fi șters.

   Comanda de exemplu:

   ```bash
   age -r <cheie_publica> -o argento-odoo-AAAA-LL-ZZ.zip.age backup.zip
   ```

   Cheile private nu ajung pe server și nu intră în repo.

## Pasul B — Restaurare izolată
1. Mediu Docker separat: `postgres:16` + Odoo **19.0 Enterprise**, aceeași serie ca `server_version_info` = `[19,0,0,"final",0,"e"]`. Codul Enterprise se ia prin abonamentul grupului.
   Alternativa fără licență locală: „Duplicate” din managerul de baze odoo.com. Odoo neutralizează automat copia (cron-uri și servere de mail dezactivate).
2. Neutralizare **înainte de pornire**:
   ```bash
   odoo-bin neutralize -d <db>
   ```
   Apoi, la nivel de rețea, se blochează traficul de ieșire din container (`--network none` după instalarea modulelor). Rezultatul: niciun e-mail, SMS, sincronizare e-Factură sau webhook nu poate pleca.
3. Pornire cu `--no-http` pentru verificarea schemei, apoi cu HTTP doar pe localhost.

## Pasul C — Verificări automate (scripturi în `tools/arhivare/`, de completat la primirea backup-ului)
| Verificare | Cum | Criteriu de trecere |
|---|---|---|
| Totaluri bază ↔ arhivă | SQL: `website_page`, `website_menu`, `website_rewrite`, `ir_attachment`, unde `website_id = 8` sau `res_model` legat de website. Comparate cu manifestul | Fiecare diferență e explicată nominal |
| Integritatea filestore | Pentru fiecare `ir_attachment` cu `store_fname`: `sha1(fișier) == checksum` | 100 %. Lipsurile se listează |
| Restaurare ↔ captură publică | Fiecare URL din `manifest.json` cerut pe instanța restaurată (RO/EN/HU) | Același cod HTTP. Text normalizat identic (diff pe `texte/`). Imaginile cu același SHA-256 sau sha1 Odoo |
| Imagini originale | `data-original-id` → atașament în bază. Comparat cu `/web/image/<id>` din captură | Originalul din bază ≥ varianta publică |
| Traduceri | `ir_ui_view.arch_db` (jsonb pe limbi) pentru paginile website 8 | Fiecare pagină are ro_RO, en_US, hu_HU, sau lipsa e consemnată |
| Formulare | Câmpurile, modelul țintă (crm.lead / helpdesk.ticket / mail) și destinatarii | Documentate în harta de migrare. Destinația nouă e aprobată |
| Documente fără link public | `ir_attachment` cu `public = true` nefolosite în pagini, plus PDF-urile din Documente | Inventariate cu decizia „migrat / doar arhivă” |

## Pasul D — Testul noului site cu originea veche indisponibilă
- Același principiu ca la verificarea capturii (`verifica-offline.js`). Noul site pe staging se încarcă cu toate cererile spre `argento-group.com` și `euronarcis.odoo.com` blocate.
- Criteriu: **0 cereri** spre originea veche și 0 resurse 404.
- Fiecare rând din `docs/migrare/harta-migrare.csv` cu acțiunea 301/200 se testează pe staging: răspuns 200 sau 301 spre destinația exactă, în toate limbile. Testul se repetă după o eventuală schimbare de domeniu aprobată.

## Pasul E — Reconciliere finală (imediat înainte de dezafectare)
1. Se reia `crawl.py` și se descarcă un backup nativ nou.
2. Diff între manifeste și între totalurile din bază. Orice pagină sau atașament nou de la prima captură e migrat sau arhivat nominal.
3. Raportul final conține:
   - totaluri sursă / arhivă / import;
   - hash-uri;
   - discrepanțe, cu cauză;
   - dovezi de restaurare: capturi de ecran și log-uri de pe instanța restaurată;
   - maparea URL cu URL, cu rezultatul testului;
   - locația celor două copii criptate.
4. Abia apoi starea devine „pregătit pentru dezafectare”, care rămâne de aprobat de proprietar.

## Stare curentă
| Element | Stare |
|---|---|
| Captură publică RO/EN/HU, offline, capturi de ecran, manifest SHA-256 | ✅ făcută 2026-12-08, verificată cu originea blocată (0 dependențe) |
| Backup nativ Odoo | ⛔ lipsește accesul |
| Restaurare izolată | ⛔ depinde de backup |
| Copii criptate × 2 | ⛔ depinde de backup și de cheile beneficiarului |
| Reconciliere finală | ⏳ înainte de dezafectare |
| **Verdict** | **NEPREGĂTIT PENTRU ȘTERGERE** |
