import React from "react";
import { AbsoluteFill, Img, interpolate, staticFile, useCurrentFrame } from "remotion";
import { Chapter, StepScene } from "../steps";
import { C, TEXT, TITLE } from "../theme";
import { Backdrop, Kicker, Title, clamp, fadeUp } from "../ui";

const SITE = "argento-group.com";
const ADMIN = "argento-group.com/admin";

/* ── PARTEA ÎNTÂI: SITE-UL ───────────────────────────────────────── */

export const Harta: React.FC = () => {
  const frame = useCurrentFrame();
  const boxes: [string, string, string][] = [
    ["Tehnologii", "6 procese, fiecare cu pagina lui", "nou/pub-tehnologii.jpg"],
    ["Piese și aplicații", "Colțar, papuci de reazem, fixări fotovoltaice", "nou/nou-piese.jpg"],
    ["Industrii", "Auto, construcții, agricol, electric și altele", "nou/pub-industrii.jpg"],
    ["Capacități și utilaje", "Prese, mașini, gabarite", "nou/pub-capacitati.jpg"],
    ["Calitate și certificări", "Controlul piesei, ISO", "nou/nou-calitate.jpg"],
    ["Grupul", "Grup Simex, FEPO, ELGAROM, conducerea", "nou/nou-grup.jpg"],
    ["Resurse tehnice", "4 ghiduri și un glosar", "nou/nou-resurse.jpg"],
    ["Cerere de ofertă", "Formular în 5 pași, cu fișiere", "nou/nou-oferta.jpg"],
  ];
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ padding: "70px 100px", gap: 34 }}>
        <div style={{ display: "flex", justifyContent: "space-between", alignItems: "flex-end" }}>
          <div style={{ display: "flex", flexDirection: "column", gap: 20 }}>
            <Kicker>Partea întâi · site-ul</Kicker>
            <Title size={96}>CE GĂSEȘTE VIZITATORUL</Title>
          </div>
          <div style={{ fontFamily: TEXT, fontSize: 28, fontWeight: 500, color: C.muted, maxWidth: 620, textAlign: "right", ...fadeUp(frame, 20) }}>
            Opt secțiuni în meniu. Fiecare pagină duce, în final, la cererea de ofertă.
          </div>
        </div>
        <div style={{ display: "grid", gridTemplateColumns: "repeat(4, 1fr)", gap: 26, flex: 1 }}>
          {boxes.map(([t, sub, img], i) => {
            const d = 30 + i * 22;
            const last = i === boxes.length - 1;
            return (
              <div
                key={t}
                style={{
                  ...fadeUp(frame, d),
                  background: last ? C.yellow : "#1b1d1f",
                  border: `1px solid ${last ? C.yellow : "#2c2f32"}`,
                  display: "flex",
                  flexDirection: "column",
                  overflow: "hidden",
                }}
              >
                <div style={{ height: 210, overflow: "hidden", position: "relative" }}>
                  <Img
                    src={staticFile(img)}
                    style={{ width: "100%", position: "absolute", top: interpolate(frame, [d, d + 220], [0, -60], clamp) }}
                  />
                </div>
                <div style={{ padding: "18px 22px 22px" }}>
                  <div style={{ fontFamily: TITLE, fontSize: 46, color: last ? C.black : C.white, lineHeight: 1 }}>{t}</div>
                  <div style={{ fontFamily: TEXT, fontSize: 22, fontWeight: 500, color: last ? C.black : "#b8bcc0", marginTop: 8, lineHeight: 1.3 }}>{sub}</div>
                </div>
              </div>
            );
          })}
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

export const Tehnologii: React.FC = () => (
  <StepScene
    kicker="Tehnologii"
    title="FIECARE PROCES, EXPLICAT TEHNIC"
    steps={[
      { text: "Șase procese: proiectare ștanțe, ștanțare progresivă, piese în serie, zincare, CNC, electroeroziune", src: "nou/pub-tehnologii.jpg", y: 0, url: `${SITE}/tehnologii` },
      { text: "Demonstrația ștanțării progresive: desenul, ștanța, banda, piesa finită", src: "nou/nou-stantare.jpg", y: 0.17, url: `${SITE}/tehnologii/stantare-progresiva` },
      { text: "Pentru fiecare proces: ce piese, pentru ce aplicații, în ce limite, cum se verifică piesa", src: "nou/nou-stantare.jpg", y: 0.43, y2: 0.56, url: `${SITE}/tehnologii/stantare-progresiva` },
      { text: "Fotografii reale din hală și de pe linia de zincare", src: "nou/nou-zincare.jpg", y: 0.57, url: `${SITE}/tehnologii/zincare-electrolitica` },
    ]}
  />
);

export const Piese: React.FC = () => (
  <StepScene
    kicker="Piese și aplicații"
    title="PRODUSELE, CU COTE ȘI FOTOGRAFII"
    steps={[
      { text: "Colțarul metalic: unde se folosește, cum se fabrică, ce influențează prețul", src: "nou/pub-coltar.jpg", y: 0, y2: 0.1, url: `${SITE}/piese-si-aplicatii/coltar-metalic` },
      { text: "Papucii de reazem: codurile de articol și cotele fiecărei serii, în tabele", src: "nou/nou-papuci.jpg", y: 0.2, y2: 0.42, url: `${SITE}/piese-si-aplicatii/papuci-de-reazem` },
      { text: "Elemente de fixare pentru panouri fotovoltaice, cu galerie de producție", src: "nou/nou-fixari.jpg", y: 0.36, url: `${SITE}/piese-si-aplicatii/fixari-fotovoltaice` },
    ]}
  />
);

export const Resurse: React.FC = () => (
  <StepScene
    kicker="Resurse tehnice"
    title="RĂSPUNSURI LA CE CAUTĂ INGINERII"
    steps={[
      { text: "Patru ghiduri: costul ștanței, pregătirea desenului, specificarea zincării, ștanțare sau laser", src: "nou/nou-resurse.jpg", y: 0.08, url: `${SITE}/resurse-tehnice` },
      { text: "Ghidurile explică pe înțelesul cumpărătorului, cu formule și exemple, și aduc vizite din Google", src: "nou/pub-ghid.jpg", y: 0, y2: 0.3, url: `${SITE}/resurse-tehnice/costul-stantei-si-seria` },
      { text: "Glosar de termeni tehnici, în toate cele 7 limbi", src: "nou/nou-resurse.jpg", y: 0.3, y2: 0.45, url: `${SITE}/resurse-tehnice#glosar` },
    ]}
  />
);

export const Cerere: React.FC = () => (
  <StepScene
    kicker="Cerere de ofertă"
    title="CUM CERE CLIENTUL O OFERTĂ"
    titleSize={80}
    textSize={27}
    steps={[
      { text: "Reperul: „am un desen” sau „am nevoie de proiectare”, procesul și descrierea piesei", src: "form/rfq-1.jpg", url: `${SITE}/solicita-oferta` },
      { text: "Date tehnice: material, grosime, gabarit, toleranțe, volum. Ce nu știe, lasă gol", src: "form/rfq-2.jpg", url: `${SITE}/solicita-oferta` },
      { text: "Fișiere: PDF, STEP, DXF și altele. Desenul confidențial poate veni după un acord NDA", src: "form/rfq-3.jpg", url: `${SITE}/solicita-oferta` },
      { text: "Contact și livrare: cine e, unde se livrează", src: "form/rfq-4.jpg", url: `${SITE}/solicita-oferta` },
      { text: "Verificare: clientul vede tot rezumatul înainte să trimită", src: "form/rfq-5.jpg", url: `${SITE}/solicita-oferta` },
      { text: "Primește imediat un număr de cerere; un inginer al grupului o preia", src: "form/rfq-5.jpg", url: `${SITE}/solicita-oferta` },
    ]}
  />
);

/* ── PARTEA A DOUA: PANOUL DE LUCRU ─────────────────────────────── */

export const CapPanou: React.FC = () => <Chapter n="A DOUA" title="PANOUL DE LUCRU" sub="Ce vede echipa ARGENTO GROUP după autentificare: cereri, oferte, clienți noi, conținut." />;

export const Panou: React.FC = () => (
  <StepScene
    kicker="Panoul principal"
    title="TOT CE E DE FĂCUT, PE UN ECRAN"
    demo
    steps={[
      { text: "Cereri noi, oferte în lucru, oferte trimise, comenzi câștigate", src: "panou/panou.jpg", y: 0.08, url: ADMIN },
      { text: "Ultimele cereri și ce informații mai trebuie completate", src: "panou/panou.jpg", y: 0.45, url: ADMIN },
      { text: "Meniul din stânga: cereri, oferte, tarife, conținut, prospectare, Google, sistem", src: "panou/panou.jpg", y: 0, url: ADMIN },
    ]}
  />
);

export const Oferta: React.FC = () => (
  <StepScene
    kicker="De la cerere la ofertă"
    title="OFERTA, CALCULATĂ ȘI APROBATĂ"
    demo
    textSize={28}
    steps={[
      { text: "Cererea ajunge în panou cu clientul, piesele și fișierele; se alege responsabilul", src: "panou/cerere.jpg", y: 0, url: `${ADMIN}/cereri/1` },
      { text: "Lipsesc date? Clarificările pleacă la client în limba lui, din câteva bife", src: "panou/oferta.jpg", y: 0.08, url: `${ADMIN}/cereri/1/oferte/1` },
      { text: "Calculatorul: inginerul completează procesul, materialul, pasul benzii, timpul de ciclu, ștanța", src: "panou/oferta.jpg", y: 0, y2: 0.22, url: `${ADMIN}/cereri/1/oferte/1` },
      { text: "Tarifele sunt pe versiuni: ore de presă, CNC, proiectare, zincare, materiale, transport", src: "panou/tarif.jpg", y: 0, y2: 0.2, url: `${ADMIN}/tarife` },
      { text: "Aprobare tehnică și comercială, apoi PDF în limba clientului; reviziile rămân în istoric", src: "panou/oferta.jpg", y: 0, url: `${ADMIN}/cereri/1/oferte/1` },
    ]}
  />
);

export const CapClienti: React.FC = () => <Chapter n="A TREIA" title="CLIENȚI NOI" sub="Cum găsește platforma firmele care au nevoie de piesele noastre și cum le propunem colaborarea." />;

export const Prospectare: React.FC = () => (
  <StepScene
    kicker="Cum găsim clienți"
    title="FIRME POTRIVITE, CU DOVEZI"
    demo
    textSize={27}
    steps={[
      { text: "Definim căutarea: țara, industria, procesele noastre și profilul clientului dorit", src: "panou/cautari.jpg", y: 0, y2: 0.25, url: `${ADMIN}/prospectare/cautari` },
      { text: "Platforma citește doar paginile publice ale firmelor, cu respectarea regulilor fiecărui site", src: "panou/cautari.jpg", y: 0.02, url: `${ADMIN}/prospectare/cautari` },
      { text: "Caută produse metalice pe care le putem executa: fiecare dovadă are citatul și sursa", src: "panou/prospect.jpg", y: 0.12, url: `${ADMIN}/prospectare/1` },
      { text: "Scor de la 0 la 100, cu motivul fiecărui punct: proces, cerere activă, industrie, piață, contact", src: "panou/prospect.jpg", y: 0, url: `${ADMIN}/prospectare/1` },
      { text: "Contactele publicate de firmă: adresa de achiziții, formular sau portal de furnizori", src: "panou/prospect.jpg", y: 0.2, url: `${ADMIN}/prospectare/1` },
      { text: "Lista firmelor: le calificăm, alegem responsabilul și le adăugăm într-o campanie", src: "panou/prospectare.jpg", y: 0, url: `${ADMIN}/prospectare` },
    ]}
  />
);

export const Campanii: React.FC = () => (
  <StepScene
    kicker="Cum propunem colaborarea"
    title="MESAJE PERSONALE, NU SPAM"
    demo
    textSize={26}
    steps={[
      { text: "Campania are o țară și o limbă: de exemplu Germania, în germană", src: "panou/campanii.jpg", y: 0, url: `${ADMIN}/campanii` },
      { text: "Mesajul pornește de la un produs văzut pe site-ul firmei și de la ce face grupul", src: "panou/campanie.jpg", y: 0.3, url: `${ADMIN}/campanii/1` },
      { text: "Cu AI activat, textul e reformulat natural, cu aceleași fapte", src: "panou/campanie.jpg", y: 0.38, url: `${ADMIN}/campanii/1` },
      { text: "Un om aprobă campania și fiecare mesaj; trimiterea are un plafon zilnic", src: "panou/campanie.jpg", y: 0, url: `${ADMIN}/campanii/1` },
      { text: "Înainte de fiecare trimitere: regula țării, lista de excludere, pauza minimă între mesaje", src: "panou/reguli.jpg", y: 0, url: `${ADMIN}/prospectare/reguli` },
      { text: "Fiecare mesaj are link de dezabonare; cine refuză intră automat pe lista de excludere", src: "panou/excluderi.jpg", y: 0, url: `${ADMIN}/prospectare/excluderi` },
      { text: "Acum totul rulează în simulare: nu pleacă nimic până nu activați trimiterea reală", src: "panou/campanii.jpg", y: 0.02, url: `${ADMIN}/campanii` },
    ]}
  />
);

export const Continut: React.FC = () => (
  <StepScene
    kicker="Conținut, fără programator"
    title="SITE-UL SE ADMINISTREAZĂ DIN PANOU"
    titleSize={80}
    steps={[
      { text: "Fiecare pagină, în 7 limbi: texte, secțiuni, SEO, cu ciornă și previzualizare", src: "panou/pagina.jpg", y: 0, y2: 0.2, url: `${ADMIN}/pagini` },
      { text: "Lista paginilor, pe limbi, cu starea fiecăreia", src: "admin/admin-pagini.jpg", y: 0, url: `${ADMIN}/pagini` },
      { text: "Biblioteca media: fotografiile se optimizează automat, cu text alternativ", src: "panou/media.jpg", y: 0, y2: 0.15, url: `${ADMIN}/media` },
      { text: "Registrul afirmațiilor: o cifră tehnică apare pe site doar aprobată, cu sursă și responsabil", src: "admin/admin-afirmatii.jpg", y: 0, url: `${ADMIN}/continut/claims` },
    ]}
  />
);

export const Google: React.FC = () => (
  <StepScene
    kicker="Google și asistent AI"
    title="MĂSURĂM ȘI RĂSPUNDEM"
    steps={[
      { text: "Analytics, Tag Manager și conversiile Google Ads, doar cu acordul vizitatorului", src: "panou/google.jpg", y: 0, url: `${ADMIN}/google` },
      { text: "După conectare, datele din Search Console și Analytics se văd direct în panou", src: "panou/google.jpg", y: 0.3, y2: 0.45, url: `${ADMIN}/google` },
      { text: "Asistent AI pentru vizitatori: răspunde din informațiile grupului, cu buget plafonat", src: "panou/ai.jpg", y: 0, url: `${ADMIN}/asistent` },
    ]}
  />
);

export const Siguranta: React.FC = () => (
  <StepScene
    kicker="Siguranță"
    title="CINE, CE ȘI CÂND"
    demo
    steps={[
      { text: "Utilizatori cu roluri: administrator, editor, vânzări, doar vizualizare. Autentificare în doi pași", src: "panou/utilizatori.jpg", y: 0, url: `${ADMIN}/utilizatori` },
      { text: "Verificarea securității serverului și sesiunile active", src: "panou/securitate.jpg", y: 0, url: `${ADMIN}/securitate` },
      { text: "Jurnalul de audit: fiecare autentificare, modificare și descărcare", src: "panou/jurnal.jpg", y: 0, url: `${ADMIN}/jurnal` },
      { text: "Backup din panou și actualizări semnate digital, fără programator pe server", src: "panou/backup.jpg", y: 0, url: `${ADMIN}/backup` },
    ]}
  />
);

/* ── PARTEA A PATRA: CE URMEAZĂ ─────────────────────────────────── */

export const CapViitor: React.FC = () => <Chapter n="A PATRA" title="CE MAI PUTEM FACE" sub="Unele funcții există deja și așteaptă doar o cheie sau o decizie. Altele le putem adăuga." />;

export const Viitor: React.FC = () => {
  const frame = useCurrentFrame();
  const ready = [
    "Asistentul AI pe site, pentru vizitatori",
    "Trimiterea reală a campaniilor, după validarea regulilor pe țară",
    "Căutarea automată de firme cu un motor de căutare",
    "Rapoartele Google în panou: Search Console, Analytics, Ads",
  ];
  const add = [
    "Studii de caz cu proiecte reale și fotografii din hală",
    "Pagini pe industrii și țări, din harta de căutări",
    "Portal pentru clienți: cereri, oferte, certificate de descărcat",
    "Legătura cu Odoo: cererile și ofertele acceptate ajung în CRM",
    "Reamintiri automate pentru ofertele fără răspuns",
    "Notificări pe telefon la fiecare cerere nouă",
  ];
  const Col: React.FC<{ head: string; sub: string; items: string[]; from: number; yellow?: boolean }> = ({ head, sub, items, from, yellow }) => (
    <div style={{ flex: 1, display: "flex", flexDirection: "column", gap: 20 }}>
      <div style={{ ...fadeUp(frame, from - 16), borderTop: `8px solid ${yellow ? C.yellow : C.white}`, paddingTop: 18 }}>
        <div style={{ fontFamily: TITLE, fontSize: 76, color: yellow ? C.yellow : C.white, lineHeight: 1 }}>{head}</div>
        <div style={{ fontFamily: TEXT, fontSize: 28, fontWeight: 500, color: C.muted, marginTop: 8 }}>{sub}</div>
      </div>
      {items.map((t, i) => {
        const d = from + i * 34;
        return (
          <div key={t} style={{ display: "flex", gap: 18, alignItems: "flex-start", ...fadeUp(frame, d) }}>
            <div
              style={{
                flex: "0 0 36px",
                height: 36,
                marginTop: 2,
                display: "flex",
                alignItems: "center",
                justifyContent: "center",
                background: yellow ? C.yellow : "transparent",
                border: `2px solid ${yellow ? C.yellow : C.white}`,
                color: yellow ? C.black : C.white,
                fontFamily: TITLE,
                fontSize: 28,
              }}
            >
              {yellow ? "✓" : "+"}
            </div>
            <div style={{ fontFamily: TEXT, fontSize: 32, fontWeight: 500, color: C.white, lineHeight: 1.28 }}>{t}</div>
          </div>
        );
      })}
    </div>
  );
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ padding: "64px 110px", gap: 44 }}>
        <div style={{ display: "flex", flexDirection: "column", gap: 20 }}>
          <Kicker>Pașii următori</Kicker>
          <Title size={100}>SITE ȘI PANOU: CE URMEAZĂ</Title>
        </div>
        <div style={{ display: "flex", gap: 90 }}>
          <Col head="GATA DE ACTIVAT" sub="Există deja în platformă; cer doar o cheie sau o decizie" items={ready} from={40} yellow />
          <Col head="PUTEM ADĂUGA" sub="Propuneri pentru etapa următoare" items={add} from={40 + ready.length * 34 + 30} />
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

