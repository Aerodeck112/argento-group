# Scanare inițială site-uri — 8 decembrie 2026

## 1. argento-group.com (citit integral)

**Poziționare:** „Soluția ta integrată pentru componente metalice.” Peste 20 de ani de experiență.

**Conducere:** Narcis Emanuel Pop (CEO), Horațiu Abrudan (director tehnic producție), Cristina Pop (director HR).

**Capabilități declarate**
- Proiectare ștanțe: proiectare și simulare in-house; ștanțe progresive și asamblate (ex. „Balama 100”). Furnizori: Meusburger, Hoffmann Group, Walter Tools, Büttner.
- Producție piese metalice: flux desen → ofertă (pe baza greutății nete/brute) → specificație → lot de probă → serie. Exemple: cârlige pentru panouri fotovoltaice și țiglă, fixări pentru acoperiș plat, picioare pentru sarcini mari/ușoare.
- Zincare electrolitică: linie automată slab acidă, laborator chimic pentru analiza băilor, centrifugă pentru topcoat, stație de tratare a apelor uzate. Gabarit pe rame 1950 × 1000 × 450 mm; tobe până la 100 kg/șarjă.
- Certificări: ISO 9001, ISO 14001, ISO 45001 (prin SYSTEMA România). **Nu apar IATF 16949 sau EN 1090.**
- Industrii: auto, agricol, petrochimic, construcții.

**Tehnic:** Odoo Website Builder; RO (implicit), EN `/en`, HU `/hu`.

**Contact public:** +40 265 320 083, +40 758 414 444, contact@argentometal.ro, str. Barajului nr. 3, Târgu Mureș.

### Probleme găsite pe site
1. Harta nu se afișează. În locul ei apare mesajul Odoo „O adresă trebuie specificată…”.
2. În blocul de contact apare textul placeholder „Compania Mea”.
3. Linkul „Despre noi” din meniu și footer duce la `#`, adică nicăieri.
4. Formularul de contact are un câmp obligatoriu rămas din șablon: „Custom text”.
5. Aceleași pagini sunt la URL-uri diferite (`/productie` vs `/productie-piese-metalice-cnc`, `/proiectare-stante` vs `/stante-proiectare-productie`), deci conținut duplicat pentru SEO.
6. Versiunea EN e tradusă doar parțial: paragrafele despre companii sunt în română, iar slug-urile sunt românești.
7. Greșeli de scriere: „ENGENEERING”, „sppecificațiile”, „confidențialitați”.
8. Copyright-ul din footer e „2024”.
9. Imaginile nu au text alternativ (alt), ceea ce afectează accesibilitatea și SEO.
10. Nu există utilaje cu modele, toleranțe, materiale, studii de caz, noutăți sau pagină de cariere.
11. Logo-urile partenerilor stau sub titlul „Cine ne recomandă”, dar nu e clar dacă sunt clienți.
12. Grup Simex nu apare nicăieri pe site.

## 2. fepo.ro: inaccesibil
- **Certificatul SSL (`*.fepo.ro`, Sectigo DV) a expirat pe 1 decembrie 2026.** Serverul nici nu trimite certificatul intermediar. Vizitatorii văd un avertisment de securitate în browser, iar boții și Google primesc eroare (ne-a dat 503).
- **Acțiune urgentă:** reînnoirea certificatului (sau trecerea la Let's Encrypt cu reînnoire automată) și configurarea lanțului complet.
- Conținutul site-ului încă nu a fost analizat.

## 3. elgarom.ro: blocat de verificarea anti-bot
- Site-ul răspunde doar cu o pagină de verificare („One moment, please…”). Probabil e o protecție de tip firewall sau CDN la hosting.
- Pentru vizitatori e o întârziere în plus. Pentru motoarele de căutare și instrumentele de AI poate face site-ul invizibil, deci trebuie verificat cum îl indexează Google.
- Conținutul site-ului încă nu a fost analizat.

## 4. Grup Simex (surse externe)
- Grup Simex SRL, CUI 14953210, Nazna, jud. Mureș, înființată în 2002, CAEN 2511.
- 2025: cifră de afaceri ≈ 17,9 mil. RON, profit ≈ 342.600 RON, 39 de angajați (termene.ro; trebuie verificat la ONRC).
- La ISM 2026 (Köln), profilul B2Match prezintă grupul Argento + Elgarom + Fepo sub numele „GRUP SIMEX”.

## Surse
- https://www.argento-group.com/ (și subpaginile din meniu, plus /en)
- https://termene.ro/en/firma/14953210-GRUP-SIMEX-SRL
- https://www.b2match.com/e/brokerage-eventism-2026-10-14/participations/841640
