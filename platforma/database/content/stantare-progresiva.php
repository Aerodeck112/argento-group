<?php

/*
 * Pagina tehnologică „Ștanțare progresivă” — felia verticală din brief (§9).
 *
 * Reguli:
 * - textul general (cum funcționează procesul, ce date trimite cumpărătorul) nu este o afirmație despre fabrică;
 * - tot ce spune ce FACE grupul vine din registrul de afirmații (cheile din `claims`), afișat doar după aprobare;
 * - nicio valoare numerică (forță presă, grosimi, toleranțe, volume) nu apare aici: se publică din registru;
 * - traducerile EN/DE/HU/BG/IT/FR sunt redactate de echipa de proiect și trebuie revizuite de vorbitori nativi.
 *
 * Structura `answers` urmează cele cinci întrebări din brief §4.
 */

return [
    'ro' => [
        'slug' => 'stantare-progresiva',
        'nav' => 'Ștanțare progresivă',
        'title' => 'Ștanțare progresivă din bandă de tablă',
        'lead' => 'Piese metalice în serie, executate într-o singură sculă cu mai multe stații: banda avansează cu un pas la fiecare cursă a presei, iar piesa iese finită la ultima stație.',
        'meta_title' => 'Ștanțare progresivă tablă – piese ștanțate în serie | ARGENTO GROUP',
        'meta_description' => 'Ștanțare progresivă din bandă de tablă: ce repere se pot produce, ce date trimiteți pentru ofertă și cum se validează piesa înainte de serie. Trimiteți desenul pentru analiză.',
        'answers' => [
            'parts' => [
                'h' => 'Ce repere se pot produce',
                'body' => "Ștanțarea progresivă potrivește reperelor plane sau îndoite obținute din bandă: suporturi și console, cleme, colțare, cârlige, plăcuțe cu găuri și decupări, piese cu ambutisări mici sau nervuri de rigidizare.\n\nProcesul devine avantajos când geometria se repetă în serie: costul sculei se împarte la volum, iar fiecare cursă a presei livrează o piesă.",
            ],
            'applications' => [
                'h' => 'Pentru ce aplicații',
                'body' => 'Piese de fixare și montaj, componente pentru structuri și echipamente, repere pentru ansambluri sudate sau asamblate ulterior.',
                'note' => 'Sectoarele de mai jos sunt sectoarele vizate. Experiența demonstrată, cu proiecte și clienți, apare separat, în pagina Proiecte, doar cu acordul clienților.',
            ],
            'limits' => [
                'h' => 'În ce limite',
                'body' => 'Limitele (forța presei, grosimea și lățimea benzii, gabaritul piesei, toleranțele realizabile) se publică aici doar după confirmarea lor de către tehnolog. Până atunci, fiecare cerere primește un răspuns tehnic individual.',
                'pending' => 'Valorile tehnice sunt în curs de validare.',
            ],
            'verification' => [
                'h' => 'Cum verificăm piesa',
                'body' => 'Fiecare reper nou trece prin etape documentate înainte de producția de serie:',
                'steps' => [
                    'Analiza desenului și a cerințelor (material, toleranțe critice, volum anual).',
                    'Propunerea tehnologică: dispunerea piesei în bandă și succesiunea operațiilor.',
                    'Ofertă cu costul sculei separat de prețul pe reper.',
                    'Lot de probă, măsurat și aprobat de client.',
                    'Producție de serie, cu control conform planului convenit.',
                ],
            ],
            'intake' => [
                'h' => 'Cum intră reperul în analiză',
                'body' => 'Trimiteți desenul și câteva date de bază. Dacă nu știți încă procesul potrivit, alegeți „am nevoie de recomandare”: un inginer analizează cererea și revine cu întrebări sau cu o propunere.',
                'files' => 'Fișiere acceptate: PDF (desen cotat), STEP/STP (model 3D), DXF/DWG (contur). Un desen confidențial poate fi trimis ulterior, după semnarea unui acord de confidențialitate.',
                'checklist' => ['Material și grosime', 'Volum anual și mărimea lotului', 'Toleranțe critice', 'Finisaj (de exemplu zincare electrolitică)', 'Termenul dorit'],
            ],
        ],
        'sectors' => ['Industria auto', 'Construcții și instalații', 'Mașini agricole', 'Echipamente electrice'],
        'demo' => [
            'title' => 'De la desen la piesa finită',
            'label' => 'Reper ilustrativ',
            'label_note' => 'Consola din demonstrație este un exemplu generic, nu o piesă produsă pentru un client. Reperul real va fi înlocuit după aprobarea fabricii.',
            'stages' => [
                ['title' => 'Desen și proiectare', 'sees' => 'Conturul 2D se suprapune peste piesa 3D. Selectați o caracteristică pentru a o vedea pe piesă.', 'learns' => 'Ce trimiteți pentru evaluare: desen cotat (PDF), model 3D (STEP), material, grosime și volum.'],
                ['title' => 'Construcția sculei', 'sees' => 'Vedere explodată: poansoane, placă activă, coloane de ghidare și placă de dezbrăcare. Apropiați ansamblul în ordinea corectă.', 'learns' => 'Proiectarea și execuția ștanței progresive fac parte din ofertă, ca investiție unică separată de prețul pe piesă.'],
                ['title' => 'Ștanțare progresivă', 'sees' => 'Banda avansează cu un pas după fiecare deschidere a presei. Stațiile lucrează simultan; reperul evidențiat trece prin perforare, decupare și îndoire până la separare.', 'learns' => 'Geometria, volumul anual și mărimea lotului decid dacă ștanțarea progresivă este procesul potrivit.'],
                ['title' => 'Finisare și control', 'sees' => 'Dacă finisajul o cere, piesa merge la zincare electrolitică la ELGAROM. Comparați suprafața înainte și după, apoi exemplul de control documentat.', 'learns' => 'Cine execută finisajul și ce specificați în cerere: tipul acoperirii și cerințele de protecție anticorozivă.'],
            ],
            'features' => [
                'hole' => 'Găuri perforate', 'slot' => 'Decupare (fantă)', 'bend' => 'Îndoire la 90°', 'outline' => 'Contur exterior',
            ],
            'parts' => ['punch' => 'Poansoane', 'die' => 'Placă activă', 'guide' => 'Coloane de ghidare', 'stripper' => 'Placă de dezbrăcare'],
            'ops' => ['pilot' => 'Pilotare', 'pierce' => 'Perforare', 'notch' => 'Decupare', 'bend' => 'Îndoire', 'cutoff' => 'Separare'],
            'finish' => ['before' => 'Oțel nefinisat', 'after' => 'Zincat electrolitic și pasivat', 'control' => 'Exemplu de fișă de control (ilustrativ)', 'control_rows' => ['Cota critică', 'Poziția găurilor', 'Unghiul de îndoire', 'Aspectul acoperirii']],
            'cta' => 'Solicită o piesă similară',
        ],
    ],

    'en' => [
        'slug' => 'progressive-stamping',
        'nav' => 'Progressive stamping',
        'title' => 'Progressive die stamping from sheet metal strip',
        'lead' => 'Series metal parts made in a single multi-station tool: the strip advances one pitch with every press stroke and the finished part leaves the last station.',
        'meta_title' => 'Progressive die stamping in Romania – series stamped parts | ARGENTO GROUP',
        'meta_description' => 'Progressive die stamping from strip: which parts suit the process, what to send for a quotation and how the part is validated before series production. Send your drawing for review.',
        'answers' => [
            'parts' => [
                'h' => 'Which parts we can make',
                'body' => "Progressive stamping suits flat or formed parts made from strip: brackets, clips, corner pieces, hooks, plates with holes and cut-outs, parts with shallow draws or stiffening ribs.\n\nThe process pays off when the geometry repeats in series: the tool cost is spread over the volume and every press stroke delivers a part.",
            ],
            'applications' => [
                'h' => 'For which applications',
                'body' => 'Fastening and mounting parts, components for structures and equipment, parts for welded or assembled sub-assemblies.',
                'note' => 'The sectors below are the sectors we target. Demonstrated experience, with projects and customers, is shown separately on the Projects page and only with customer consent.',
            ],
            'limits' => [
                'h' => 'Within which limits',
                'body' => 'Limits (press force, strip thickness and width, part envelope, achievable tolerances) are published here only once confirmed by the process engineer. Until then, every request receives an individual technical answer.',
                'pending' => 'Technical values are being validated.',
            ],
            'verification' => [
                'h' => 'How we verify the part',
                'body' => 'Every new part goes through documented steps before series production:',
                'steps' => [
                    'Review of the drawing and requirements (material, critical tolerances, annual volume).',
                    'Process proposal: strip layout and sequence of operations.',
                    'Quotation with the tooling cost shown separately from the piece price.',
                    'Sample batch, measured and approved by the customer.',
                    'Series production, inspected according to the agreed control plan.',
                ],
            ],
            'intake' => [
                'h' => 'How your part enters review',
                'body' => 'Send the drawing and a few basic data. If you do not know the right process yet, choose “I need a recommendation”: an engineer reviews the request and comes back with questions or a proposal.',
                'files' => 'Accepted files: PDF (dimensioned drawing), STEP/STP (3D model), DXF/DWG (outline). A confidential drawing can be sent later, after a non-disclosure agreement is signed.',
                'checklist' => ['Material and thickness', 'Annual volume and batch size', 'Critical tolerances', 'Finish (for example electrolytic zinc plating)', 'Required delivery date'],
            ],
        ],
        'sectors' => ['Automotive', 'Construction and building services', 'Agricultural machinery', 'Electrical equipment'],
        'demo' => [
            'title' => 'From drawing to finished part',
            'label' => 'Illustrative part',
            'label_note' => 'The bracket in this demonstration is a generic example, not a part produced for a customer. It will be replaced by a real part once approved by the plant.',
            'stages' => [
                ['title' => 'Drawing and design', 'sees' => 'The 2D outline is overlaid on the 3D part. Select a feature to see it on the part.', 'learns' => 'What to send for evaluation: dimensioned drawing (PDF), 3D model (STEP), material, thickness and volume.'],
                ['title' => 'Building the tool', 'sees' => 'Exploded view: punches, die plate, guide pillars and stripper plate. Close the assembly in the correct order.', 'learns' => 'Design and manufacture of the progressive stamping die are part of the quotation, as a one-off investment separate from the piece price.'],
                ['title' => 'Progressive stamping', 'sees' => 'The strip advances one pitch after each press opening. All stations work at the same time; the highlighted part passes through piercing, notching and bending until cut-off.', 'learns' => 'Geometry, annual volume and batch size decide whether progressive stamping is the right process.'],
                ['title' => 'Finishing and inspection', 'sees' => 'If the specified finish requires it, the part goes to electrolytic zinc plating at ELGAROM. Compare the surface before and after, then the example of a documented inspection.', 'learns' => 'Who carries out the finish and what to specify in the request: coating type and corrosion protection requirements.'],
            ],
            'features' => ['hole' => 'Pierced holes', 'slot' => 'Notch (slot)', 'bend' => '90° bend', 'outline' => 'Outer contour'],
            'parts' => ['punch' => 'Punches', 'die' => 'Die plate', 'guide' => 'Guide pillars', 'stripper' => 'Stripper plate'],
            'ops' => ['pilot' => 'Piloting', 'pierce' => 'Piercing', 'notch' => 'Notching', 'bend' => 'Bending', 'cutoff' => 'Cut-off'],
            'finish' => ['before' => 'Bare steel', 'after' => 'Electrolytic zinc plated and passivated', 'control' => 'Example inspection record (illustrative)', 'control_rows' => ['Critical dimension', 'Hole position', 'Bend angle', 'Coating appearance']],
            'cta' => 'Request a similar part',
        ],
    ],

    'de' => [
        'slug' => 'folgeverbundstanzen',
        'nav' => 'Folgeverbundstanzen',
        'title' => 'Stanzen im Folgeverbundwerkzeug aus Blechband',
        'lead' => 'Metallteile in Serie aus einem einzigen Werkzeug mit mehreren Stufen: Das Band rückt bei jedem Pressenhub um einen Vorschub weiter, das fertige Teil verlässt die letzte Stufe.',
        'meta_title' => 'Lohnstanzen in Rumänien – Stanzteile im Folgeverbund | ARGENTO GROUP',
        'meta_description' => 'Stanzen im Folgeverbundwerkzeug aus Band: welche Teile sich eignen, welche Daten Sie für ein Angebot senden und wie das Teil vor der Serie freigegeben wird. Senden Sie uns Ihre Zeichnung.',
        'answers' => [
            'parts' => [
                'h' => 'Welche Teile wir fertigen können',
                'body' => "Das Folgeverbundstanzen eignet sich für ebene oder gebogene Teile aus Band: Halter und Konsolen, Clips, Winkel, Haken, Platten mit Bohrungen und Ausschnitten, Teile mit flachen Ziehungen oder Versteifungssicken.\n\nDas Verfahren lohnt sich, wenn sich die Geometrie in Serie wiederholt: Die Werkzeugkosten verteilen sich auf die Stückzahl, und jeder Pressenhub liefert ein Teil.",
            ],
            'applications' => [
                'h' => 'Für welche Anwendungen',
                'body' => 'Befestigungs- und Montageteile, Komponenten für Konstruktionen und Anlagen, Teile für geschweißte oder montierte Baugruppen.',
                'note' => 'Die folgenden Branchen sind unsere Zielbranchen. Nachgewiesene Erfahrung mit Projekten und Kunden zeigen wir getrennt auf der Seite Projekte, nur mit Zustimmung der Kunden.',
            ],
            'limits' => [
                'h' => 'In welchen Grenzen',
                'body' => 'Grenzwerte (Presskraft, Banddicke und -breite, Teileabmessungen, erreichbare Toleranzen) veröffentlichen wir hier erst nach Bestätigung durch den Verfahrenstechniker. Bis dahin erhält jede Anfrage eine individuelle technische Antwort.',
                'pending' => 'Die technischen Werte werden derzeit validiert.',
            ],
            'verification' => [
                'h' => 'Wie wir das Teil prüfen',
                'body' => 'Jedes neue Teil durchläuft vor der Serienfertigung dokumentierte Schritte:',
                'steps' => [
                    'Prüfung der Zeichnung und Anforderungen (Werkstoff, kritische Toleranzen, Jahresbedarf).',
                    'Verfahrensvorschlag: Streifenbild und Reihenfolge der Arbeitsgänge.',
                    'Angebot mit Werkzeugkosten getrennt vom Stückpreis.',
                    'Musterserie, vermessen und vom Kunden freigegeben.',
                    'Serienfertigung mit Prüfung nach dem vereinbarten Prüfplan.',
                ],
            ],
            'intake' => [
                'h' => 'Wie Ihr Teil in die Prüfung kommt',
                'body' => 'Senden Sie die Zeichnung und einige Basisdaten. Wenn Sie das passende Verfahren noch nicht kennen, wählen Sie „Ich brauche eine Empfehlung“: Ein Ingenieur prüft die Anfrage und meldet sich mit Rückfragen oder einem Vorschlag.',
                'files' => 'Akzeptierte Dateien: PDF (bemaßte Zeichnung), STEP/STP (3D-Modell), DXF/DWG (Kontur). Eine vertrauliche Zeichnung kann später nach Unterzeichnung einer Geheimhaltungsvereinbarung gesendet werden.',
                'checklist' => ['Werkstoff und Blechdicke', 'Jahresbedarf und Losgröße', 'Kritische Toleranzen', 'Oberfläche (z. B. galvanische Verzinkung)', 'Gewünschter Liefertermin'],
            ],
        ],
        'sectors' => ['Automobilindustrie', 'Bau und Gebäudetechnik', 'Landmaschinen', 'Elektrotechnik'],
        'demo' => [
            'title' => 'Von der Zeichnung zum fertigen Teil',
            'label' => 'Beispielteil',
            'label_note' => 'Die Konsole in dieser Darstellung ist ein allgemeines Beispiel und kein für einen Kunden gefertigtes Teil. Sie wird nach Freigabe durch das Werk durch ein reales Teil ersetzt.',
            'stages' => [
                ['title' => 'Zeichnung und Konstruktion', 'sees' => 'Die 2D-Kontur liegt über dem 3D-Teil. Wählen Sie ein Merkmal, um es am Teil zu sehen.', 'learns' => 'Was Sie zur Bewertung senden: bemaßte Zeichnung (PDF), 3D-Modell (STEP), Werkstoff, Dicke und Stückzahl.'],
                ['title' => 'Werkzeugbau', 'sees' => 'Explosionsdarstellung: Stempel, Schneidplatte, Führungssäulen und Abstreiferplatte. Schließen Sie die Baugruppe in der richtigen Reihenfolge.', 'learns' => 'Konstruktion und Bau des Folgeverbundwerkzeugs sind Teil des Angebots, als einmalige Investition getrennt vom Stückpreis.'],
                ['title' => 'Folgeverbundstanzen', 'sees' => 'Das Band rückt nach jedem Öffnen der Presse um einen Vorschub weiter. Alle Stufen arbeiten gleichzeitig; das markierte Teil durchläuft Lochen, Ausklinken und Biegen bis zum Abtrennen.', 'learns' => 'Geometrie, Jahresbedarf und Losgröße entscheiden, ob das Folgeverbundstanzen das richtige Verfahren ist.'],
                ['title' => 'Oberfläche und Prüfung', 'sees' => 'Wenn die Oberfläche es verlangt, geht das Teil zur galvanischen Verzinkung bei ELGAROM. Vergleichen Sie die Oberfläche vorher und nachher, danach das Beispiel einer dokumentierten Prüfung.', 'learns' => 'Wer die Oberfläche ausführt und was Sie in der Anfrage angeben: Art der Beschichtung und Anforderungen an den Korrosionsschutz.'],
            ],
            'features' => ['hole' => 'Gelochte Bohrungen', 'slot' => 'Ausklinkung (Schlitz)', 'bend' => 'Biegung 90°', 'outline' => 'Außenkontur'],
            'parts' => ['punch' => 'Stempel', 'die' => 'Schneidplatte', 'guide' => 'Führungssäulen', 'stripper' => 'Abstreiferplatte'],
            'ops' => ['pilot' => 'Suchen', 'pierce' => 'Lochen', 'notch' => 'Ausklinken', 'bend' => 'Biegen', 'cutoff' => 'Abtrennen'],
            'finish' => ['before' => 'Blanker Stahl', 'after' => 'Galvanisch verzinkt und passiviert', 'control' => 'Beispiel eines Prüfprotokolls (illustrativ)', 'control_rows' => ['Kritisches Maß', 'Lochposition', 'Biegewinkel', 'Aussehen der Beschichtung']],
            'cta' => 'Ähnliches Teil anfragen',
        ],
    ],

    'hu' => [
        'slug' => 'progressziv-sajtolas',
        'nav' => 'Progresszív sajtolás',
        'title' => 'Progresszív sajtolás lemezszalagból',
        'lead' => 'Sorozatgyártású fém alkatrészek egyetlen, többállomásos szerszámban: a szalag minden préslöketnél egy lépéssel előrehalad, a kész alkatrész az utolsó állomáson válik le.',
        'meta_title' => 'Progresszív sajtolás Romániában – sorozatgyártott sajtolt alkatrészek | ARGENTO GROUP',
        'meta_description' => 'Progresszív sajtolás szalagból: milyen alkatrészekhez illik, milyen adatokat küldjön ajánlatkéréshez, és hogyan validáljuk az alkatrészt a sorozatgyártás előtt. Küldje el a rajzot.',
        'answers' => [
            'parts' => [
                'h' => 'Milyen alkatrészeket gyárthatunk',
                'body' => "A progresszív sajtolás szalagból készülő sík vagy hajlított alkatrészekhez illik: tartók és konzolok, kapcsok, sarokelemek, kampók, furatokkal és kivágásokkal ellátott lemezek, sekély mélyhúzású vagy merevítő bordás alkatrészek.\n\nAz eljárás akkor éri meg, ha a geometria sorozatban ismétlődik: a szerszám költsége megoszlik a mennyiségen, és minden préslöket egy alkatrészt ad.",
            ],
            'applications' => [
                'h' => 'Milyen alkalmazásokhoz',
                'body' => 'Rögzítő- és szerelési elemek, szerkezetek és berendezések alkatrészei, hegesztett vagy szerelt részegységek elemei.',
                'note' => 'Az alábbi ágazatok a célágazataink. A bizonyított tapasztalatot, projektekkel és ügyfelekkel, külön mutatjuk be a Projektek oldalon, kizárólag az ügyfelek hozzájárulásával.',
            ],
            'limits' => [
                'h' => 'Milyen határok között',
                'body' => 'A határértékeket (préserő, szalagvastagság és -szélesség, alkatrészméret, elérhető tűrések) csak a technológus jóváhagyása után tesszük közzé itt. Addig minden megkeresés egyedi műszaki választ kap.',
                'pending' => 'A műszaki értékek validálása folyamatban van.',
            ],
            'verification' => [
                'h' => 'Hogyan ellenőrizzük az alkatrészt',
                'body' => 'Minden új alkatrész dokumentált lépéseken megy át a sorozatgyártás előtt:',
                'steps' => [
                    'A rajz és a követelmények elemzése (anyag, kritikus tűrések, éves mennyiség).',
                    'Technológiai javaslat: szalagterv és a műveletek sorrendje.',
                    'Ajánlat, amelyben a szerszám költsége külön szerepel a darabártól.',
                    'Mintasorozat, bemérve és az ügyfél által jóváhagyva.',
                    'Sorozatgyártás az egyeztetett ellenőrzési terv szerint.',
                ],
            ],
            'intake' => [
                'h' => 'Hogyan kerül az alkatrész elemzésre',
                'body' => 'Küldje el a rajzot és néhány alapadatot. Ha még nem tudja, melyik eljárás a megfelelő, válassza a „Javaslatra van szükségem” lehetőséget: egy mérnök áttekinti a megkeresést, és kérdésekkel vagy javaslattal jelentkezik.',
                'files' => 'Elfogadott fájlok: PDF (méretezett rajz), STEP/STP (3D modell), DXF/DWG (kontúr). Bizalmas rajz később, titoktartási megállapodás aláírása után is küldhető.',
                'checklist' => ['Anyag és vastagság', 'Éves mennyiség és sorozatnagyság', 'Kritikus tűrések', 'Felületkezelés (például galvanikus horganyzás)', 'Kívánt határidő'],
            ],
        ],
        'sectors' => ['Autóipar', 'Építőipar és épületgépészet', 'Mezőgazdasági gépek', 'Villamos berendezések'],
        'demo' => [
            'title' => 'A rajztól a kész alkatrészig',
            'label' => 'Szemléltető alkatrész',
            'label_note' => 'A bemutatóban látható konzol általános példa, nem ügyfél számára gyártott alkatrész. A gyár jóváhagyása után valós alkatrészre cseréljük.',
            'stages' => [
                ['title' => 'Rajz és tervezés', 'sees' => 'A 2D kontúr a 3D alkatrészre vetül. Válasszon ki egy jellemzőt, hogy lássa az alkatrészen.', 'learns' => 'Mit küldjön az értékeléshez: méretezett rajz (PDF), 3D modell (STEP), anyag, vastagság és mennyiség.'],
                ['title' => 'A szerszám felépítése', 'sees' => 'Robbantott nézet: bélyegek, vágólap, vezetőoszlopok és lehúzólap. Zárja össze a szerszámot a helyes sorrendben.', 'learns' => 'A progresszív sajtolószerszám tervezése és gyártása az ajánlat része, egyszeri beruházásként, a darabártól elkülönítve.'],
                ['title' => 'Progresszív sajtolás', 'sees' => 'A szalag minden présnyitás után egy lépéssel előrehalad. Minden állomás egyszerre dolgozik; a kiemelt alkatrész lyukasztáson, kivágáson és hajlításon halad át a leválasztásig.', 'learns' => 'A geometria, az éves mennyiség és a sorozatnagyság dönti el, hogy a progresszív sajtolás a megfelelő eljárás-e.'],
                ['title' => 'Felületkezelés és ellenőrzés', 'sees' => 'Ha a felületkezelés megköveteli, az alkatrész galvanikus horganyzásra kerül az ELGAROM-hoz. Hasonlítsa össze a felületet előtte és utána, majd egy dokumentált ellenőrzés példáját.', 'learns' => 'Ki végzi a felületkezelést, és mit adjon meg a megkeresésben: a bevonat típusát és a korrózióvédelmi követelményeket.'],
            ],
            'features' => ['hole' => 'Lyukasztott furatok', 'slot' => 'Kivágás (horony)', 'bend' => '90°-os hajlítás', 'outline' => 'Külső kontúr'],
            'parts' => ['punch' => 'Bélyegek', 'die' => 'Vágólap', 'guide' => 'Vezetőoszlopok', 'stripper' => 'Lehúzólap'],
            'ops' => ['pilot' => 'Pozicionálás', 'pierce' => 'Lyukasztás', 'notch' => 'Kivágás', 'bend' => 'Hajlítás', 'cutoff' => 'Leválasztás'],
            'finish' => ['before' => 'Kezeletlen acél', 'after' => 'Galvanikusan horganyzott és passzivált', 'control' => 'Ellenőrzési jegyzőkönyv példája (szemléltető)', 'control_rows' => ['Kritikus méret', 'Furatpozíció', 'Hajlítási szög', 'A bevonat megjelenése']],
            'cta' => 'Hasonló alkatrészt kérek',
        ],
    ],

    'bg' => [
        'slug' => 'progresivno-shtantsovane',
        'nav' => 'Прогресивно щанцоване',
        'title' => 'Прогресивно щанцоване от ламаринена лента',
        'lead' => 'Серийни метални детайли, изработени в един инструмент с няколко позиции: лентата напредва с една стъпка при всеки ход на пресата, а готовият детайл излиза от последната позиция.',
        'meta_title' => 'Прогресивно щанцоване в Румъния – серийни щанцовани детайли | ARGENTO GROUP',
        'meta_description' => 'Прогресивно щанцоване от лента: кои детайли са подходящи, какви данни да изпратите за оферта и как детайлът се валидира преди серийното производство. Изпратете чертежа си.',
        'answers' => [
            'parts' => [
                'h' => 'Какви детайли можем да произвеждаме',
                'body' => "Прогресивното щанцоване е подходящо за плоски или огънати детайли от лента: стойки и конзоли, скоби, ъгли, куки, пластини с отвори и изрязвания, детайли с плитко изтегляне или ребра за усилване.\n\nПроцесът е изгоден, когато геометрията се повтаря в серия: цената на инструмента се разпределя върху обема, а всеки ход на пресата дава един детайл.",
            ],
            'applications' => [
                'h' => 'За какви приложения',
                'body' => 'Детайли за закрепване и монтаж, компоненти за конструкции и оборудване, детайли за заварени или сглобени възли.',
                'note' => 'Секторите по-долу са целевите ни сектори. Доказаният опит, с проекти и клиенти, е представен отделно на страницата Проекти и само със съгласието на клиентите.',
            ],
            'limits' => [
                'h' => 'В какви граници',
                'body' => 'Границите (сила на пресата, дебелина и ширина на лентата, габарит на детайла, постижими допуски) се публикуват тук само след потвърждение от технолога. Дотогава всяко запитване получава индивидуален технически отговор.',
                'pending' => 'Техническите стойности са в процес на валидиране.',
            ],
            'verification' => [
                'h' => 'Как проверяваме детайла',
                'body' => 'Всеки нов детайл преминава през документирани етапи преди серийното производство:',
                'steps' => [
                    'Анализ на чертежа и изискванията (материал, критични допуски, годишен обем).',
                    'Технологично предложение: разкрой на лентата и последователност на операциите.',
                    'Оферта с цената на инструмента отделно от цената на детайл.',
                    'Пробна партида, измерена и одобрена от клиента.',
                    'Серийно производство с контрол по договорения план.',
                ],
            ],
            'intake' => [
                'h' => 'Как детайлът влиза в анализ',
                'body' => 'Изпратете чертежа и няколко основни данни. Ако все още не знаете подходящия процес, изберете „Нуждая се от препоръка“: инженер преглежда запитването и се връща с въпроси или предложение.',
                'files' => 'Приемани файлове: PDF (оразмерен чертеж), STEP/STP (3D модел), DXF/DWG (контур). Поверителен чертеж може да бъде изпратен по-късно, след подписване на споразумение за поверителност.',
                'checklist' => ['Материал и дебелина', 'Годишен обем и размер на партидата', 'Критични допуски', 'Покритие (например електролитно поцинковане)', 'Желан срок'],
            ],
        ],
        'sectors' => ['Автомобилна индустрия', 'Строителство и инсталации', 'Селскостопанска техника', 'Електрическо оборудване'],
        'demo' => [
            'title' => 'От чертежа до готовия детайл',
            'label' => 'Илюстративен детайл',
            'label_note' => 'Конзолата в демонстрацията е общ пример, а не детайл, произведен за клиент. Тя ще бъде заменена с реален детайл след одобрение от завода.',
            'stages' => [
                ['title' => 'Чертеж и проектиране', 'sees' => '2D контурът се наслагва върху 3D детайла. Изберете елемент, за да го видите върху детайла.', 'learns' => 'Какво да изпратите за оценка: оразмерен чертеж (PDF), 3D модел (STEP), материал, дебелина и обем.'],
                ['title' => 'Изработка на инструмента', 'sees' => 'Изглед в разглобено състояние: поансони, матрица, водещи колони и сваляща плоча. Сглобете инструмента в правилния ред.', 'learns' => 'Проектирането и изработката на прогресивната щанца са част от офертата като еднократна инвестиция, отделно от цената на детайл.'],
                ['title' => 'Прогресивно щанцоване', 'sees' => 'Лентата напредва с една стъпка след всяко отваряне на пресата. Всички позиции работят едновременно; маркираният детайл преминава през пробиване, изрязване и огъване до отделянето.', 'learns' => 'Геометрията, годишният обем и размерът на партидата определят дали прогресивното щанцоване е подходящият процес.'],
                ['title' => 'Покритие и контрол', 'sees' => 'Ако покритието го изисква, детайлът отива за електролитно поцинковане в ELGAROM. Сравнете повърхността преди и след, а след това примера за документиран контрол.', 'learns' => 'Кой изпълнява покритието и какво да посочите в запитването: вид на покритието и изисквания за антикорозионна защита.'],
            ],
            'features' => ['hole' => 'Пробити отвори', 'slot' => 'Изрязване (прорез)', 'bend' => 'Огъване на 90°', 'outline' => 'Външен контур'],
            'parts' => ['punch' => 'Поансони', 'die' => 'Матрица', 'guide' => 'Водещи колони', 'stripper' => 'Сваляща плоча'],
            'ops' => ['pilot' => 'Центроване', 'pierce' => 'Пробиване', 'notch' => 'Изрязване', 'bend' => 'Огъване', 'cutoff' => 'Отделяне'],
            'finish' => ['before' => 'Необработена стомана', 'after' => 'Електролитно поцинкована и пасивирана', 'control' => 'Пример за протокол от контрол (илюстративен)', 'control_rows' => ['Критичен размер', 'Позиция на отворите', 'Ъгъл на огъване', 'Външен вид на покритието']],
            'cta' => 'Заявете подобен детайл',
        ],
    ],

    'it' => [
        'slug' => 'tranciatura-progressiva',
        'nav' => 'Tranciatura progressiva',
        'title' => 'Tranciatura in stampo progressivo da nastro di lamiera',
        'lead' => 'Componenti metallici in serie realizzati in un unico stampo a più stazioni: il nastro avanza di un passo a ogni corsa della pressa e il pezzo finito esce dall’ultima stazione.',
        'meta_title' => 'Tranciatura progressiva in Romania – pezzi tranciati in serie | ARGENTO GROUP',
        'meta_description' => 'Tranciatura in stampo progressivo da nastro: quali pezzi sono adatti, quali dati inviare per un’offerta e come il pezzo viene validato prima della serie. Inviateci il vostro disegno.',
        'answers' => [
            'parts' => [
                'h' => 'Quali pezzi possiamo produrre',
                'body' => "La tranciatura progressiva è adatta a pezzi piani o piegati ricavati da nastro: staffe e mensole, clip, angolari, ganci, piastrine con fori e asole, pezzi con imbutiture leggere o nervature di irrigidimento.\n\nIl processo conviene quando la geometria si ripete in serie: il costo dello stampo si ripartisce sul volume e ogni corsa della pressa produce un pezzo.",
            ],
            'applications' => [
                'h' => 'Per quali applicazioni',
                'body' => 'Elementi di fissaggio e montaggio, componenti per strutture e impianti, pezzi per sottogruppi saldati o assemblati.',
                'note' => 'I settori qui sotto sono i settori a cui ci rivolgiamo. L’esperienza dimostrata, con progetti e clienti, è presentata separatamente nella pagina Progetti e solo con il consenso dei clienti.',
            ],
            'limits' => [
                'h' => 'Entro quali limiti',
                'body' => 'I limiti (forza della pressa, spessore e larghezza del nastro, ingombro del pezzo, tolleranze ottenibili) vengono pubblicati qui solo dopo la conferma del tecnologo. Fino ad allora ogni richiesta riceve una risposta tecnica individuale.',
                'pending' => 'I valori tecnici sono in fase di validazione.',
            ],
            'verification' => [
                'h' => 'Come verifichiamo il pezzo',
                'body' => 'Ogni nuovo pezzo attraversa fasi documentate prima della produzione di serie:',
                'steps' => [
                    'Analisi del disegno e dei requisiti (materiale, tolleranze critiche, volume annuo).',
                    'Proposta tecnologica: disposizione del pezzo sul nastro e sequenza delle operazioni.',
                    'Offerta con il costo dello stampo separato dal prezzo al pezzo.',
                    'Campionatura, misurata e approvata dal cliente.',
                    'Produzione di serie, controllata secondo il piano concordato.',
                ],
            ],
            'intake' => [
                'h' => 'Come il pezzo entra in analisi',
                'body' => 'Inviate il disegno e alcuni dati di base. Se non conoscete ancora il processo adatto, scegliete «Ho bisogno di una raccomandazione»: un ingegnere esamina la richiesta e vi ricontatta con domande o una proposta.',
                'files' => 'File accettati: PDF (disegno quotato), STEP/STP (modello 3D), DXF/DWG (contorno). Un disegno riservato può essere inviato in seguito, dopo la firma di un accordo di riservatezza.',
                'checklist' => ['Materiale e spessore', 'Volume annuo e dimensione del lotto', 'Tolleranze critiche', 'Finitura (ad esempio zincatura elettrolitica)', 'Termine richiesto'],
            ],
        ],
        'sectors' => ['Automotive', 'Edilizia e impiantistica', 'Macchine agricole', 'Apparecchiature elettriche'],
        'demo' => [
            'title' => 'Dal disegno al pezzo finito',
            'label' => 'Pezzo illustrativo',
            'label_note' => 'La staffa della dimostrazione è un esempio generico, non un pezzo prodotto per un cliente. Sarà sostituita da un pezzo reale dopo l’approvazione dello stabilimento.',
            'stages' => [
                ['title' => 'Disegno e progettazione', 'sees' => 'Il contorno 2D si sovrappone al pezzo 3D. Selezionate una caratteristica per vederla sul pezzo.', 'learns' => 'Cosa inviare per la valutazione: disegno quotato (PDF), modello 3D (STEP), materiale, spessore e volume.'],
                ['title' => 'Costruzione dello stampo', 'sees' => 'Vista esplosa: punzoni, matrice, colonne di guida e piastra spogliatrice. Chiudete l’assieme nell’ordine corretto.', 'learns' => 'La progettazione e la costruzione dello stampo progressivo fanno parte dell’offerta, come investimento una tantum separato dal prezzo al pezzo.'],
                ['title' => 'Tranciatura progressiva', 'sees' => 'Il nastro avanza di un passo dopo ogni apertura della pressa. Tutte le stazioni lavorano contemporaneamente; il pezzo evidenziato passa per foratura, tranciatura e piegatura fino alla separazione.', 'learns' => 'Geometria, volume annuo e dimensione del lotto stabiliscono se la tranciatura progressiva è il processo giusto.'],
                ['title' => 'Finitura e controllo', 'sees' => 'Se la finitura lo richiede, il pezzo va alla zincatura elettrolitica presso ELGAROM. Confrontate la superficie prima e dopo, poi l’esempio di un controllo documentato.', 'learns' => 'Chi esegue la finitura e cosa specificare nella richiesta: tipo di rivestimento e requisiti di protezione dalla corrosione.'],
            ],
            'features' => ['hole' => 'Fori punzonati', 'slot' => 'Tranciatura (asola)', 'bend' => 'Piega a 90°', 'outline' => 'Contorno esterno'],
            'parts' => ['punch' => 'Punzoni', 'die' => 'Matrice', 'guide' => 'Colonne di guida', 'stripper' => 'Piastra spogliatrice'],
            'ops' => ['pilot' => 'Centraggio', 'pierce' => 'Foratura', 'notch' => 'Tranciatura', 'bend' => 'Piegatura', 'cutoff' => 'Separazione'],
            'finish' => ['before' => 'Acciaio grezzo', 'after' => 'Zincato elettroliticamente e passivato', 'control' => 'Esempio di scheda di controllo (illustrativo)', 'control_rows' => ['Quota critica', 'Posizione dei fori', 'Angolo di piega', 'Aspetto del rivestimento']],
            'cta' => 'Richiedi un pezzo simile',
        ],
    ],

    'fr' => [
        'slug' => 'decoupage-outil-a-suivre',
        'nav' => 'Découpage outil à suivre',
        'title' => 'Découpage-emboutissage en outil à suivre, à partir de bande',
        'lead' => 'Des pièces métalliques de série réalisées dans un seul outil à plusieurs postes : la bande avance d’un pas à chaque course de la presse et la pièce finie sort du dernier poste.',
        'meta_title' => 'Découpage outil à suivre en Roumanie – pièces découpées en série | ARGENTO GROUP',
        'meta_description' => 'Découpage-emboutissage en outil à suivre à partir de bande : quelles pièces s’y prêtent, quelles données envoyer pour un devis et comment la pièce est validée avant la série. Envoyez votre plan.',
        'answers' => [
            'parts' => [
                'h' => 'Quelles pièces nous pouvons produire',
                'body' => "Le découpage en outil à suivre convient aux pièces planes ou pliées obtenues à partir de bande : supports et consoles, clips, équerres, crochets, plaques avec trous et découpes, pièces avec emboutis peu profonds ou nervures de rigidité.\n\nLe procédé devient rentable lorsque la géométrie se répète en série : le coût de l’outil est réparti sur le volume et chaque course de la presse produit une pièce.",
            ],
            'applications' => [
                'h' => 'Pour quelles applications',
                'body' => 'Pièces de fixation et de montage, composants pour structures et équipements, pièces pour sous-ensembles soudés ou assemblés.',
                'note' => 'Les secteurs ci-dessous sont nos secteurs cibles. L’expérience démontrée, avec projets et clients, est présentée séparément sur la page Projets, uniquement avec l’accord des clients.',
            ],
            'limits' => [
                'h' => 'Dans quelles limites',
                'body' => 'Les limites (force de presse, épaisseur et largeur de bande, encombrement de la pièce, tolérances réalisables) ne sont publiées ici qu’après confirmation par le technologue. D’ici là, chaque demande reçoit une réponse technique individuelle.',
                'pending' => 'Les valeurs techniques sont en cours de validation.',
            ],
            'verification' => [
                'h' => 'Comment nous vérifions la pièce',
                'body' => 'Chaque nouvelle pièce passe par des étapes documentées avant la production de série :',
                'steps' => [
                    'Analyse du plan et des exigences (matière, tolérances critiques, volume annuel).',
                    'Proposition de gamme : mise en bande et séquence des opérations.',
                    'Devis avec le coût de l’outil séparé du prix à la pièce.',
                    'Lot d’échantillons, mesuré et validé par le client.',
                    'Production de série, contrôlée selon le plan de surveillance convenu.',
                ],
            ],
            'intake' => [
                'h' => 'Comment votre pièce entre en analyse',
                'body' => 'Envoyez le plan et quelques données de base. Si vous ne connaissez pas encore le procédé adapté, choisissez « J’ai besoin d’une recommandation » : un ingénieur examine la demande et revient vers vous avec des questions ou une proposition.',
                'files' => 'Fichiers acceptés : PDF (plan coté), STEP/STP (modèle 3D), DXF/DWG (contour). Un plan confidentiel peut être envoyé plus tard, après signature d’un accord de confidentialité.',
                'checklist' => ['Matière et épaisseur', 'Volume annuel et taille de lot', 'Tolérances critiques', 'Finition (par exemple zingage électrolytique)', 'Délai souhaité'],
            ],
        ],
        'sectors' => ['Automobile', 'Bâtiment et équipements techniques', 'Machines agricoles', 'Équipements électriques'],
        'demo' => [
            'title' => 'Du plan à la pièce finie',
            'label' => 'Pièce illustrative',
            'label_note' => 'La console de cette démonstration est un exemple générique, pas une pièce produite pour un client. Elle sera remplacée par une pièce réelle après validation par l’usine.',
            'stages' => [
                ['title' => 'Plan et conception', 'sees' => 'Le contour 2D se superpose à la pièce 3D. Sélectionnez une caractéristique pour la voir sur la pièce.', 'learns' => 'Ce qu’il faut envoyer pour l’évaluation : plan coté (PDF), modèle 3D (STEP), matière, épaisseur et volume.'],
                ['title' => 'Construction de l’outil', 'sees' => 'Vue éclatée : poinçons, matrice, colonnes de guidage et dévêtisseur. Refermez l’ensemble dans le bon ordre.', 'learns' => 'La conception et la fabrication de l’outil à suivre font partie du devis, comme investissement unique séparé du prix à la pièce.'],
                ['title' => 'Découpage en outil à suivre', 'sees' => 'La bande avance d’un pas après chaque ouverture de la presse. Tous les postes travaillent simultanément ; la pièce mise en évidence passe par le poinçonnage, le grugeage et le pliage jusqu’à la séparation.', 'learns' => 'La géométrie, le volume annuel et la taille de lot déterminent si le découpage en outil à suivre est le bon procédé.'],
                ['title' => 'Finition et contrôle', 'sees' => 'Si la finition l’exige, la pièce part en zingage électrolytique chez ELGAROM. Comparez la surface avant et après, puis l’exemple d’un contrôle documenté.', 'learns' => 'Qui réalise la finition et ce qu’il faut préciser dans la demande : type de revêtement et exigences de protection contre la corrosion.'],
            ],
            'features' => ['hole' => 'Trous poinçonnés', 'slot' => 'Grugeage (lumière)', 'bend' => 'Pli à 90°', 'outline' => 'Contour extérieur'],
            'parts' => ['punch' => 'Poinçons', 'die' => 'Matrice', 'guide' => 'Colonnes de guidage', 'stripper' => 'Dévêtisseur'],
            'ops' => ['pilot' => 'Pilotage', 'pierce' => 'Poinçonnage', 'notch' => 'Grugeage', 'bend' => 'Pliage', 'cutoff' => 'Séparation'],
            'finish' => ['before' => 'Acier brut', 'after' => 'Zingué électrolytiquement et passivé', 'control' => 'Exemple de fiche de contrôle (illustratif)', 'control_rows' => ['Cote critique', 'Position des trous', 'Angle de pliage', 'Aspect du revêtement']],
            'cta' => 'Demander une pièce similaire',
        ],
    ],
];
