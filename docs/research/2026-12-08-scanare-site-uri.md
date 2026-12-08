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

## 3. elgarom.ro: site construit de noi (repo `Aerodeck112/elgarom`)
Site-ul public răspunde acum cu o pagină de verificare anti-bot, deci nu poate fi scanat din afară. Sursa de adevăr e repo-ul:
- Platformă Laravel 13 / PHP 8.3, versiunea 1.1.1, în 4 limbi (RO/DE/EN/HU). Are formular de ofertă în 5 pași, asistent AI, admin cu 2FA, actualizări ZIP semnate și pachet cPanel.
- Direcția vizuală: „Transformarea oțelului. Protecție construită să dureze.” Font Archivo, paletă grafit/zinc + teal `#14AD95` și bleumarin `#28387B`. Pe prima pagină e o scenă 3D (Three.js + GSAP).
- Date confirmate: zincare electrolitică slab acidă, pe dispozitive (agățat) și în tamburi. Piese pe dispozitiv de până la **1900 × 1200 × 450 mm**, tamburi de până la 100 kg. Are linie de centrifuge pentru topcoat, stație automată de epurare și laborator chimic.
- Contact Elgarom: Vânzări 0752 144 291, Tehnic 0748 118 339, office@elgarom.ro, vanzari@elgarom.ro, Str. Barajului nr. 3, Târgu Mureș.
- Companii surori, după link-urile site-ului vechi: Fepo și **Euronarcis** (euronarcis.com).
- Încă lipsesc, după `docs/PROIECT.md` §3: certificările concrete, grosimile de strat, orele de test în ceață salină, capacitatea lunară, datele juridice și descrierea Argento Group.

### ⚠ Neconcordanță de corectat
- argento-group.com dă gabaritul pe rame **1950 × 1000 × 450 mm**.
- Site-ul Elgarom dă **1900 × 1200 × 450 mm**.
- Trebuie confirmată valoarea corectă cu partea tehnică (0748 118 339) și aliniate ambele site-uri.

## 4. Grup Simex (surse externe)
- Repo-ul `Aerodeck112/grupsimex` există, dar pe GitHub nu are niciun commit. Raportul Elgarom pomenește o versiune „Grup Simex 0.1.4”, deci codul e în altă parte sau n-a fost urcat.
- Grup Simex SRL, CUI 14953210, Nazna, jud. Mureș, înființată în 2002, CAEN 2511.
- 2025: cifră de afaceri ≈ 17,9 mil. RON, profit ≈ 342.600 RON, 39 de angajați (termene.ro; trebuie verificat la ONRC).
- La ISM 2026 (Köln), profilul B2Match prezintă grupul Argento + Elgarom + Fepo sub numele „GRUP SIMEX”.

## Surse
- https://www.argento-group.com/ (și subpaginile din meniu, plus /en)
- https://termene.ro/en/firma/14953210-GRUP-SIMEX-SRL
- https://www.b2match.com/e/brokerage-eventism-2026-10-14/participations/841640
