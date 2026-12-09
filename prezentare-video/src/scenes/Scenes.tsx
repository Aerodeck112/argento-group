import React from "react";
import { AbsoluteFill, Easing, Img, interpolate, staticFile, useCurrentFrame } from "remotion";
import { C, TEXT, TITLE } from "../theme";
import { Backdrop, Browser, Bullets, Kicker, Phone, Title, clamp, ease, fadeUp } from "../ui";

const Split: React.FC<{ left: React.ReactNode; right: React.ReactNode; light?: boolean }> = ({ left, right, light }) => (
  <AbsoluteFill>
    <Backdrop light={light} />
    <AbsoluteFill style={{ flexDirection: "row", alignItems: "center", padding: "0 110px", gap: 70 }}>
      <div style={{ flex: "0 0 640px", display: "flex", flexDirection: "column", gap: 34 }}>{left}</div>
      <div style={{ flex: 1, display: "flex", justifyContent: "center" }}>{right}</div>
    </AbsoluteFill>
  </AbsoluteFill>
);

const BrowserIn: React.FC<React.ComponentProps<typeof Browser>> = (p) => {
  const frame = useCurrentFrame();
  return (
    <div
      style={{
        opacity: interpolate(frame, [6, 22], [0, 1], clamp),
        translate: interpolate(frame, [6, 34], ["80px 0px", "0px 0px"], { ...clamp, easing: ease }),
      }}
    >
      <Browser {...p} />
    </div>
  );
};

/* 1 ─ Deschidere */
export const Intro: React.FC = () => {
  const frame = useCurrentFrame();
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ justifyContent: "center", alignItems: "center", flexDirection: "column", gap: 40 }}>
        <Img
          src={staticFile("logo-argento-alb.png")}
          style={{
            height: 150,
            opacity: interpolate(frame, [0, 18], [0, 1], clamp),
            scale: interpolate(frame, [0, 40], [0.85, 1], { ...clamp, easing: ease }),
          }}
        />
        <div style={{ width: interpolate(frame, [14, 50], [0, 900], { ...clamp, easing: ease }), height: 6, background: C.yellow }} />
        <div style={{ ...fadeUp(frame, 30), fontFamily: TITLE, fontSize: 130, color: C.white, lineHeight: 1 }}>SITE-UL: ÎNAINTE ȘI ACUM</div>
        <div style={{ ...fadeUp(frame, 48), fontFamily: TEXT, fontSize: 38, fontWeight: 500, color: C.muted }}>
          argento-group.com · prezentarea noii platforme
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* 2 ─ Site-ul vechi: acasă */
export const VechiAcasa: React.FC = () => (
  <Split
    left={
      <>
        <Kicker color={C.muted}>Înainte · Odoo Website</Kicker>
        <Title>CE A FOST</Title>
        <Bullets
          start={30}
          gap={34}
          items={[
            "Un modul de site în aceeași bază Odoo cu ERP-ul, facturarea și CRM-ul",
            "3 limbi: română, engleză, maghiară",
            "Formular de contact generic, fără desene sau fișiere tehnice",
            "Logo-urile furnizorilor prezentate la „Cine ne recomandă”",
          ]}
        />
      </>
    }
    right={<BrowserIn src="vechi/acasa.jpg" url="argento-group.com" width={1040} height={760} imgW={1440} imgH={4703} dim />}
  />
);

/* 3 ─ Site-ul vechi: alte pagini */
export const VechiPagini: React.FC = () => {
  const frame = useCurrentFrame();
  const pages = [
    ["vechi/despre-noi.jpg", "Despre noi"],
    ["vechi/matrite-personalizate.jpg", "Matrițe personalizate"],
    ["vechi/papuc-de-reazem-sarcini-grele.jpg", "Papuc de reazem"],
    ["vechi/contactus.jpg", "Contact"],
  ];
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ padding: "90px 110px", gap: 50 }}>
        <div style={{ display: "flex", flexDirection: "column", gap: 24 }}>
          <Kicker color={C.muted}>Înainte · paginile</Kicker>
          <Title size={100}>PAGINI DE PREZENTARE ȘI UN FORMULAR DE CONTACT</Title>
        </div>
        <div style={{ display: "flex", gap: 34, flex: 1 }}>
          {pages.map(([src, label], i) => {
            const d = 26 + i * 10;
            return (
              <div key={src} style={{ flex: 1, display: "flex", flexDirection: "column", gap: 16, ...fadeUp(frame, d) }}>
                <div style={{ flex: 1, borderRadius: 12, overflow: "hidden", position: "relative", boxShadow: "0 30px 60px rgba(0,0,0,.5)" }}>
                  <Img
                    src={staticFile(src)}
                    style={{
                      width: "100%",
                      position: "absolute",
                      top: interpolate(frame, [40, 280], [0, -90], { ...clamp, easing: Easing.inOut(Easing.cubic) }),
                      filter: "saturate(0.75)",
                    }}
                  />
                </div>
                <div style={{ fontFamily: TEXT, fontWeight: 600, fontSize: 28, color: C.muted }}>{label}</div>
              </div>
            );
          })}
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* 4 ─ Trecerea */
export const Acum: React.FC = () => {
  const frame = useCurrentFrame();
  return (
    <AbsoluteFill style={{ background: C.black }}>
      <AbsoluteFill
        style={{
          background: C.yellow,
          clipPath: `inset(0 ${interpolate(frame, [0, 24], [100, 0], { ...clamp, easing: ease })}% 0 0)`,
          justifyContent: "center",
          alignItems: "center",
        }}
      >
        <div style={{ fontFamily: TITLE, fontSize: 360, color: C.black, lineHeight: 1, ...fadeUp(frame, 14) }}>ACUM</div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* 5 ─ Site-ul nou: acasă */
export const NouAcasa: React.FC = () => (
  <Split
    left={
      <>
        <Kicker>Acum · platforma nouă</Kicker>
        <Title>CE ESTE</Title>
        <Bullets
          start={30}
          gap={34}
          items={[
            "Platformă proprie, separată de ERP-ul cu facturarea și CRM-ul",
            "7 limbi: română, engleză, germană, maghiară, bulgară, italiană, franceză",
            "203 pagini publicate, legate între ele pe fiecare limbă",
            "Scrisă pentru inginerul și achizitorul care au un reper de fabricat",
          ]}
        />
      </>
    }
    right={<BrowserIn src="nou/nou-acasa.jpg" url="argento-group.com" width={1040} height={760} imgW={1440} imgH={5293} />}
  />
);

/* 6 ─ Tehnologii */
export const Tehnologii: React.FC = () => (
  <Split
    left={
      <>
        <Kicker>Tehnologii</Kicker>
        <Title size={104}>FIECARE PROCES, EXPLICAT TEHNIC</Title>
        <Bullets
          start={34}
          gap={32}
          items={[
            "6 pagini de tehnologie: ce piese, pentru ce aplicații, în ce limite, cum se verifică",
            "Demonstrația ștanțării progresive, etapă cu etapă",
            "Ilustrații animate acolo unde nu există fotografii",
            "Fotografiile reale ale grupului, preluate de pe site-ul vechi",
          ]}
        />
      </>
    }
    right={<BrowserIn src="nou/nou-stantare.jpg" url="argento-group.com/tehnologii/stantare-progresiva" width={1040} height={760} imgW={1440} imgH={5791} scrollTo={0.2} />}
  />
);

/* 7 ─ Cererea de ofertă */
export const Cerere: React.FC = () => (
  <Split
    left={
      <>
        <Kicker>Cerere de ofertă</Kicker>
        <Title size={104}>DE LA DESEN LA OFERTĂ, ÎN CÂȚIVA PAȘI</Title>
        <Bullets
          start={34}
          gap={32}
          items={[
            "Două intrări: „am un desen” sau „am nevoie de proiectare”",
            "Fișiere STEP, DXF și PDF atașate direct la cerere",
            "Cererea ajunge la compania responsabilă din grup",
            "Confirmare automată, în limba clientului",
          ]}
        />
      </>
    }
    right={<BrowserIn src="nou/nou-oferta.jpg" url="argento-group.com/solicita-oferta" width={1040} height={760} imgW={1440} imgH={2320} scrollTo={0.35} />}
  />
);

/* 8 ─ Limbi */
export const Limbi: React.FC = () => {
  const frame = useCurrentFrame();
  const langs = ["RO", "EN", "DE", "HU", "BG", "IT", "FR"];
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ padding: "90px 110px", gap: 46 }}>
        <div style={{ display: "flex", justifyContent: "space-between", alignItems: "flex-end" }}>
          <div style={{ display: "flex", flexDirection: "column", gap: 24 }}>
            <Kicker>Piața europeană</Kicker>
            <Title size={110}>ȘAPTE LIMBI, ACELAȘI SITE</Title>
          </div>
          <div style={{ display: "flex", gap: 14 }}>
            {langs.map((l, i) => (
              <div
                key={l}
                style={{
                  fontFamily: TITLE,
                  fontSize: 54,
                  width: 92,
                  height: 92,
                  display: "flex",
                  alignItems: "center",
                  justifyContent: "center",
                  border: `3px solid ${C.yellow}`,
                  color: i === 0 ? C.black : C.yellow,
                  background: i === 0 ? C.yellow : "transparent",
                  scale: interpolate(frame, [20 + i * 6, 34 + i * 6], [0, 1], { ...clamp, easing: Easing.bezier(0.34, 1.56, 0.64, 1) }),
                }}
              >
                {l}
              </div>
            ))}
          </div>
        </div>
        <div style={{ display: "flex", gap: 50, justifyContent: "center" }}>
          <div style={fadeUp(frame, 40)}>
            <Browser src="nou/nou-en.jpg" url="argento-group.com/en" width={800} height={600} imgW={1440} imgH={5431} scrollTo={0.3} scrollStart={60} />
          </div>
          <div style={fadeUp(frame, 52)}>
            <Browser src="nou/nou-de.jpg" url="argento-group.com/de" width={800} height={600} imgW={1440} imgH={5660} scrollTo={0.3} scrollStart={70} />
          </div>
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* 9 ─ Mobil */
export const Mobil: React.FC = () => {
  const frame = useCurrentFrame();
  return (
    <Split
      left={
        <>
          <Kicker>Pe telefon</Kicker>
          <Title size={110}>GÂNDIT ÎNTÂI PENTRU MOBIL</Title>
          <Bullets
            start={34}
            gap={32}
            items={[
              "Meniu, cerere de ofertă și pagini tehnice ușor de folosit pe telefon",
              "Cărțile de vizită din codurile QR tipărite funcționează în continuare",
            ]}
          />
        </>
      }
      right={
        <div style={{ display: "flex", gap: 24, alignItems: "center" }}>
          {["nou/mobil-acasa.jpg", "nou/mobil-stantare.jpg", "nou/mobil-card.jpg"].map((s, i) => (
            <div key={s} style={{ ...fadeUp(frame, 14 + i * 10), marginTop: i === 1 ? -50 : 50 }}>
              <Phone src={s} height={540} />
            </div>
          ))}
        </div>
      }
    />
  );
};

/* 10 ─ Administrare */
export const Admin: React.FC = () => {
  const frame = useCurrentFrame();
  const tiles = [
    ["admin/admin-cereri.jpg", "Cereri de ofertă, cu responsabil și export"],
    ["admin/admin-oferte.jpg", "Oferte cu calculator, revizii și PDF"],
    ["admin/admin-tarife.jpg", "Tarife versionate, cu aprobare"],
    ["admin/admin-prospectare.jpg", "Prospectare cu dovezi și scor explicat"],
    ["admin/admin-afirmatii.jpg", "Registrul afirmațiilor tehnice"],
    ["admin/admin-actualizari.jpg", "Actualizări semnate digital"],
  ];
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ padding: "80px 110px", gap: 40 }}>
        <div style={{ display: "flex", flexDirection: "column", gap: 22 }}>
          <Kicker>În spatele site-ului</Kicker>
          <Title size={104}>UN PANOU DE LUCRU, NU DOAR UN SITE</Title>
        </div>
        <div style={{ display: "grid", gridTemplateColumns: "repeat(3, 1fr)", gap: 30, flex: 1 }}>
          {tiles.map(([src, label], i) => {
            const d = 28 + i * 12;
            return (
              <div key={src} style={{ display: "flex", flexDirection: "column", gap: 12, ...fadeUp(frame, d) }}>
                <div style={{ borderRadius: 10, overflow: "hidden", boxShadow: "0 24px 50px rgba(0,0,0,.5)", aspectRatio: "16 / 9" }}>
                  <Img
                    src={staticFile(src)}
                    style={{
                      width: "100%",
                      scale: interpolate(frame, [d, d + 200], [1, 1.08], clamp),
                      transformOrigin: "30% 20%",
                    }}
                  />
                </div>
                <div style={{ display: "flex", alignItems: "center", gap: 12 }}>
                  <div style={{ width: 10, height: 10, background: C.yellow, rotate: "45deg" }} />
                  <div style={{ fontFamily: TEXT, fontWeight: 600, fontSize: 27, color: C.white }}>{label}</div>
                </div>
              </div>
            );
          })}
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* 11 ─ Cifre */
export const Cifre: React.FC = () => {
  const frame = useCurrentFrame();
  const stats: [number, string, string][] = [
    [100, "", "Lighthouse SEO, pe mobil și desktop"],
    [100, "", "Lighthouse accesibilitate"],
    [98, "+", "Lighthouse performanță"],
    [7, "", "limbi"],
    [203, "", "pagini publicate"],
    [77, "", "teste automate pentru site și administrare"],
  ];
  return (
    <AbsoluteFill>
      <Backdrop light />
      <AbsoluteFill style={{ padding: "90px 110px", gap: 60 }}>
        <div style={{ display: "flex", flexDirection: "column", gap: 22 }}>
          <Kicker color={C.black}>Măsurat</Kicker>
          <Title color={C.black} size={110}>REZULTATE, NU PROMISIUNI</Title>
        </div>
        <div style={{ display: "grid", gridTemplateColumns: "repeat(3, 1fr)", gap: 40, flex: 1 }}>
          {stats.map(([n, suf, label], i) => {
            const d = 24 + i * 10;
            const v = Math.round(interpolate(frame, [d, d + 40], [0, n], { ...clamp, easing: Easing.out(Easing.cubic) }));
            return (
              <div key={label} style={{ ...fadeUp(frame, d), background: C.white, padding: "34px 40px", borderTop: `8px solid ${C.yellow}` }}>
                <div style={{ fontFamily: TITLE, fontSize: 150, lineHeight: 1, color: C.black }}>
                  {v}
                  {suf}
                </div>
                <div style={{ fontFamily: TEXT, fontWeight: 600, fontSize: 30, color: "#41464b", marginTop: 10 }}>{label}</div>
              </div>
            );
          })}
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* 12 ─ Paritate */
export const Paritate: React.FC = () => (
  <Split
    left={
      <>
        <Kicker>Migrarea</Kicker>
        <Title size={120}>NIMIC PIERDUT</Title>
        <Bullets
          start={30}
          gap={32}
          items={[
            "766 de adrese și fișiere ale site-ului vechi, verificate una câte una",
            "Adresele vechi trimit automat la paginile noi (redirecționări 301)",
            "Conținutul real a fost preluat și tradus în 7 limbi",
            "Afirmațiile fără documente stau în registru până la aprobare",
          ]}
        />
      </>
    }
    right={<BrowserIn src="nou/nou-fixari.jpg" url="argento-group.com/piese-si-aplicatii/fixari-fotovoltaice" width={1040} height={760} imgW={1440} imgH={3419} scrollTo={0.75} />}
  />
);

/* 13 ─ Încheiere */
export const Outro: React.FC = () => {
  const frame = useCurrentFrame();
  return (
    <AbsoluteFill style={{ background: C.yellow, justifyContent: "center", alignItems: "center", flexDirection: "column", gap: 30 }}>
      <div style={{ fontFamily: TITLE, fontSize: 200, color: C.black, lineHeight: 0.9, ...fadeUp(frame, 6) }}>ARGENTO GROUP</div>
      <div style={{ fontFamily: TEXT, fontWeight: 600, fontSize: 44, color: C.black, ...fadeUp(frame, 20) }}>
        Componente metalice, de la desen la serie
      </div>
      <div style={{ width: interpolate(frame, [26, 60], [0, 700], { ...clamp, easing: ease }), height: 6, background: C.black, marginTop: 10 }} />
      <div style={{ fontFamily: TEXT, fontWeight: 700, fontSize: 34, color: C.black, letterSpacing: "0.06em", ...fadeUp(frame, 34) }}>
        argento-group.com
      </div>
      <div style={{ position: "absolute", bottom: 70, fontFamily: TEXT, fontWeight: 700, fontSize: 22, letterSpacing: "0.25em", color: C.black, opacity: interpolate(frame, [50, 70], [0, 0.7], clamp) }}>
        POWERED BY VITIM
      </div>
    </AbsoluteFill>
  );
};
