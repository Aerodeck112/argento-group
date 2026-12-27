# Corectura textelor în română (28.12.2026, versiunea 0.2.4)

Am revizuit toate textele în română ale site-ului și ale panoului ca un copywriter tehnic, pentru română din România. Am verificat corectitudinea tehnică, gramatica (DOOM3), punctuația, diacriticele ș/ț cu virgulă și consecvența termenilor. Nu am schimbat nicio cifră, capacitate, gabarit, certificare sau sens al vreunei afirmații. Nu am adăugat nicio afirmație nouă.

## Ce s-a corectat

| Zonă | Fișiere | Texte |
|---|---|---|
| Pagini editoriale (grup, companii, capacități, piese, industrii, calitate, resurse, ghiduri, glosar) | `database/content/editorial/ro.php` | 48 |
| Paginile celor 6 tehnologii | `database/content/{stantare-progresiva,proiectare-stante,productie-piese,zincare-electrolitica,prelucrari-cnc,electroeroziune}.php` | 67 |
| Pagina principală, cerere de ofertă, contact | `database/content/site.php` | 10 |
| Politica de confidențialitate și politica de cookies | `database/content/legal.php` | 24 de pasaje |
| Texte alternative, afirmații, rezumate | `foto-arhiva.php`, `GroupSeeder`, `ContentSeeder`, `EditorialSeeder` | 28 |
| Interfața publică, emailuri, oferta PDF | 17 chei redenumite în cod și în `lang/*.json` (traducerile păstrate) | 17 |
| Panoul de administrare | 18 fișiere (șabloane, controlere, mesaje de serviciu) | 24 |

## Pe site-urile deja instalate

Migrarea `2026_12_28_000100_corectura_texte_ro` aplică lista `database/content/corecturi/2026-12-28-ro.php`, care conține 145 de perechi „text vechi → text nou”. Lista se generează cu:

```
php tools/release/corecturi.php <commit-vechi> platforma/database/content/corecturi/2026-12-28-ro.php <fișiere>
```

Reguli:
- Un câmp se înlocuiește **doar dacă are exact textul de la instalare**. Ce a modificat cineva din panou rămâne neatins.
- O pagină cu modificări nepublicate din panou nu se atinge. Paginile publicate se republică automat.
- Înainte de migrare se face backup la baza de date (`finishManualUpdate`).

Verificare (28.12.2026): am instalat site-ul cu 0.2.3 și apoi am rulat migrarea. Au fost actualizate 136 de câmpuri. Baza rezultată e identică cu o instalare nouă 0.2.4: pagini, secțiuni, versiuni publicate, tehnologii, afirmații, media, setări, meniuri. Testul `CorecturaTextelorTest` verifică regulile de mai sus.

## Glosar (termeni identici pe tot site-ul)

| Concept | Termen folosit |
|---|---|
| unealta de deformare la rece | **ștanță** (progresivă, simplă); **matriță de deformare** doar unde contextul o cere. Niciodată „sculă” |
| strip layout | dispunerea piesei în bandă |
| try-out | proba ștanței; **lot de probă**, aprobat de client |
| piloți | centrare cu piloți |
| drawing | **desen de execuție** (PDF), **model 3D** (STEP), **contur 2D** (DXF) |
| annual volume | volum anual |
| lead time | termenul de livrare dorit |
| rack / barrel plating | zincare **pe dispozitive de agățare** (la agățat) / **în tambur** |
| top coat | **etanșare (top coat)** |
| hydrogen embrittlement | fragilizare prin hidrogen; **degazare (tratament de dezhidrogenare)** după zincare |
| a zincui | „se zincuiesc” (nu „se zincă”); participiul „zincat” |
| sinker EDM | electroeroziune **prin pătrundere** (cu electrod masiv) |
| taper | unghi de conicitate |
| weight | masă netă și brută |
| welding (procesul) | sudare (robotizată) |
| testing | încercări (laborator de încercări) |
| adjustable | reglabil |
| ștanța progresivă | posturi de lucru (nu „stații de lucru”) |

## De decis de beneficiar (semnalate, nemodificate)

1. **Glosar, „Ștanță și matriță”:** definiția spune că ștanța doar taie, iar matrița deformează. E corectă în teorie, dar site-ul numește „ștanță progresivă” și unealta care îndoaie și ambutisează. Variante: definiția rămâne sau se reformulează după uzul grupului.
2. **Papuci de reazem:** „cuie de ancorare Ø10 × 80 mm” pentru lemn nu se potrivesc cu găurile Ø6/Ø6,5 din aripi. De verificat cu fișa produsului.
3. **Testul de coroziune al papucilor:** lipsesc standardul (de exemplu ISO 9227, ceață salină neutră), criteriul (rugină albă sau roșie) și sensul perechilor 120/432 și 120/336 h. E și publicitate comparativă.
4. **Ghidul de zincare:** trebuie trecute prin registrul de afirmații:
   - pragul pentru fragilizare (peste 1000 MPa sau 320 HV);
   - afirmația „toate pasivările fără Cr(VI), conform RoHS, ELV, REACH” pentru linia ELGAROM;
   - restricția „etanșare (top coat) doar pentru piesele mici”.
5. **Producție de piese:** „sudare robotizată” nu apare în sursele fișierului. E aprobată global, dar trebuie verificată în registru.
6. **Proiectarea ștanțelor:** „Execuția se încheie cu tratamentele termice” e imprecis, pentru că după tratament urmează rectificarea, asamblarea și proba. Propunere: „include”.
7. **Demonstrația de ștanțare:** fanta interioară este tehnic o **perforare**, nu o decupare. Trebuie schimbate împreună eticheta, operația și desenul.
8. **Politica de confidențialitate (de verificat cu juristul):**
   - prelungirea termenului de răspuns cu încă două luni (art. 12 alin. (3) GDPR);
   - plângerea la autoritatea din statul unde a avut loc încălcarea (art. 77);
   - dreptul de opoziție la marketing direct (art. 21 alin. (2)).
   În paragraful despre marcă, „GRUP SIMEX SRL” e scris direct, nu prin `{{company}}`.
9. **„Cookies” sau „cookie-uri”:** DOOM recomandă „Politica privind cookie-urile” și „Cookie-uri și consimțământ”. Titlul paginii, meniul, bannerul și panoul au rămas deocamdată „cookies”, ca să fie identice peste tot. Schimbarea se face o singură dată, în toate locurile.
10. **„email” sau „e-mail”:** DOOM3 recomandă „e-mail”. Site-ul folosește consecvent „email”.
11. **Numere urmate de substantiv** („N zile”, „N mesaje”): lipsește „de” de la 20 în sus. Pe site am corectat „Peste 20 de ani” și „30 de zile”. În panou mai sunt câteva locuri care cer o funcție de plural.
