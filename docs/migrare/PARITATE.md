# Verificarea de paritate: site-ul vechi față de site-ul nou

Data: 09.12.2026. Sursa: captura publică `arhiva/2026-12-08-captura-publica/` (Odoo, website 8). Detaliul pe fiecare URL și fișier e în `harta-migrare.csv` (766 de rânduri).

| Stare în hartă | Rânduri |
|---|---|
| implementat (pagină, redirecționare, fotografie sau 410) | 181 |
| doar arhivă (cu motivul în coloana `nota`) | 579 |
| propus (așteaptă o decizie) | 6 |

Testele de regresie sunt în `platforma/tests/Feature/ParitateTest.php`. Pe o instalare existentă, completările vin prin migrarea `2026_12_13_000100_paritate_site_vechi.php`. Migrarea nu atinge paginile cu modificări nepublicate din admin.

## Ce lipsea și s-a adăugat

- **Carte de vizită digitală** la `/narcis-pop`, adresa din codul QR tipărit (`/dorin-botog` a fost retrasă la cererea beneficiarului și trimite la Contact). Fiecare are fotografie, vCard, telefon, e-mail, site, Facebook și LinkedIn. Paginile nu se indexează și nu apar în sitemap. Persoanele se editează din admin: Setări → Companie → Cărți de vizită.
- **Subsol:** Facebook, LinkedIn și link-ul ANPC – SAL. Profilurile sociale apar și în datele structurate (`sameAs`).
- **Fotografii reale:** 20 de fișiere noi, cu text alternativ în 7 limbi:
  - ștanțe și matrițe pentru balamale;
  - fixări fotovoltaice;
  - colțar metalic;
  - clădirea Grup Simex;
  - linia de zincare: panou de comandă, culorile de pasivare, piulițe în tambur, piese ștanțate;
  - trei portrete pentru secțiunea Conducerea;
  - logo-ul ARGENTO pe galben.
- **Pagina nouă „Elemente de fixare pentru sisteme fotovoltaice”**, sub Piese și aplicații, în 7 limbi și cu galerie.
- **Conducerea** pe pagina Grup.
- **Galerii foto** pe paginile de proiectare a ștanțelor, producție de piese și zincare.
- **Texte:**
  - sudura, inclusiv cea robotizată (Producție de piese);
  - consultanța, modelarea 3D și optimizarea proceselor (Proiectare);
  - partenerii europeni și tratarea apelor (ELGAROM);
  - două industrii noi: electrocasnice, echipamente industriale și petrochimie;
  - cinci termeni noi în glosar.
- **Registrul de afirmații:** cele noi au intrat aprobate, pentru că existau deja pe site-ul vechi (decizia din 08.12.2026).
- **Logo pentru fundal deschis:** logo-ul ARGENTO pe galben (atașamentul 43430) apare în datele structurate și la autentificarea în admin. Până acum era logo-ul alb, care nu se vede pe fundal alb.
- **Redirecționări:**
  - catalogul PDF `/web/content/51127` → pagina Papuci de reazem (301);
  - `/website/info` → 410.

## Ce nu s-a preluat, intenționat

| Ce | De ce |
|---|---|
| Catalogul PDF „Papucii de reazem ARGENTO” | Tabelele și sistemele de expunere sunt deja pe pagină, în 7 limbi. PDF-ul conține însă marcajul CE, agrementul ETA și testul de coroziune, care sunt nevalidate. |
| Fotografiile testului comparativ de coroziune | Sunt publicitate comparativă și cer raportul de încercare (`produs.papuci.test-coroziune`). |
| Marcajul CE și ETA pentru papuci | Lipsesc declarația de performanță și numărul ETA. |
| Listele de piese auto și electrocasnice | Nu sunt verificate și unele sunt greșite tehnic (de exemplu, discuri de frână între piesele ștanțate). |
| Logo-urile partenerilor („Cine ne recomandă”) | Logo-urile partenerilor nu se prezintă ca recomandări sau clienți. |
| Fotografii și pictograme de stoc, ilustrații Odoo | Sunt înlocuite cu ilustrațiile SVG animate proprii. |
| Fotografii aproape identice (încă o panoramă a halei, încă un rulou etc.) | Același subiect e deja pe site. Nu le dublăm. |
| Fotografia de grup a echipei | E de la un eveniment și apare un copil: decide beneficiarul. |
| Cristina Pop | Pe site-ul vechi avea doar o fotografie de stoc. |
| Industria aerospațială | Cere de regulă certificarea EN 9100. |
| Superlative („una dintre cele mai performante linii”, „furnizor de top”) | Nu pot fi verificate. |
| Citatele conducerii | Sunt formulări promoționale. Se pot adăuga după aprobare. |
| Adresele `/web/image/...` | Sunt fișiere ale temei Odoo, fără valoare de căutare. Duc la 404. |

## Decizii care rămân la beneficiar

1. **Pagina de termeni și condiții.** Pe site-ul vechi era șablonul Odoo de condiții de vânzare, cu GRUP SIMEX. Cât timp nu e decizia juridică, `/termeni-si-conditii` și `/terms` duc la 404 (6 rânduri „propus” în hartă).
2. **Fotografia de grup a echipei:** se publică sau nu?
3. **Industria aerospațială:** se păstrează, cu documente de certificare, sau se renunță la ea?
4. **Raportul testului de coroziune, declarația de performanță CE și numărul ETA:** fără ele, afirmațiile rămân nepublicate.
5. **Citatele conducerii:** se publică, după aprobare?
