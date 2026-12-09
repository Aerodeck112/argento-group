import React from "react";
import { AbsoluteFill, Easing, Img, interpolate, staticFile, useCurrentFrame, useVideoConfig } from "remotion";
import sizes from "./sizes.json";
import { C, TEXT, TITLE } from "./theme";
import { Backdrop, Kicker, Title, clamp, ease, fadeUp } from "./ui";

export type Step = { text: string; src: string; y?: number; y2?: number; url: string };

const size = (src: string) => (sizes as Record<string, number[]>)[src] ?? [1440, 900];

/**
 * Scenă explicativă: pașii apar pe rând în stânga (pasul curent evidențiat),
 * iar în dreapta browserul arată captura pasului, derulată la porțiunea relevantă.
 */
export const StepScene: React.FC<{
  kicker: string;
  title: string;
  steps: Step[];
  titleSize?: number;
  demo?: boolean;
  intro?: number;
  textSize?: number;
}> = ({ kicker, title, steps, titleSize = 84, demo, intro = 34, textSize = 30 }) => {
  const frame = useCurrentFrame();
  const { durationInFrames } = useVideoConfig();
  const tail = 18;
  const dur = (durationInFrames - intro - tail) / steps.length;
  const start = (i: number) => intro + i * dur;
  const active = Math.max(0, Math.min(steps.length - 1, Math.floor((frame - intro) / dur)));
  const W = 1080;
  const H = 760;
  const bar = 46;
  return (
    <AbsoluteFill>
      <Backdrop />
      <AbsoluteFill style={{ flexDirection: "row", alignItems: "center", padding: "0 90px", gap: 60 }}>
        <div style={{ flex: "0 0 640px", display: "flex", flexDirection: "column", gap: 26 }}>
          <Kicker>{kicker}</Kicker>
          <Title size={titleSize}>{title}</Title>
          <div style={{ display: "flex", flexDirection: "column", gap: 18, marginTop: 8 }}>
            {steps.map((s, i) => {
              const st = start(i);
              const on = i === active && frame >= st;
              return (
                <div
                  key={i}
                  style={{
                    display: "flex",
                    gap: 20,
                    alignItems: "flex-start",
                    opacity: interpolate(frame, [st - 6, st + 8], [0, 1], clamp) * (on ? 1 : 0.55),
                    translate: interpolate(frame, [st - 6, st + 16], ["-24px 0px", "0px 0px"], { ...clamp, easing: ease }),
                  }}
                >
                  <div
                    style={{
                      flex: "0 0 48px",
                      height: 48,
                      display: "flex",
                      alignItems: "center",
                      justifyContent: "center",
                      fontFamily: TITLE,
                      fontSize: 34,
                      background: on ? C.yellow : "transparent",
                      color: on ? C.black : C.muted,
                      border: `2px solid ${on ? C.yellow : "#3a3d40"}`,
                    }}
                  >
                    {i + 1}
                  </div>
                  <div style={{ fontFamily: TEXT, fontWeight: on ? 600 : 500, fontSize: textSize, lineHeight: 1.3, color: on ? C.white : "#b8bcc0", paddingTop: 4 }}>
                    {s.text}
                  </div>
                </div>
              );
            })}
          </div>
        </div>
        <div
          style={{
            flex: 1,
            display: "flex",
            justifyContent: "center",
            opacity: interpolate(frame, [6, 22], [0, 1], clamp),
            translate: interpolate(frame, [6, 34], ["80px 0px", "0px 0px"], { ...clamp, easing: ease }),
          }}
        >
          <div style={{ width: W, height: H, borderRadius: 14, overflow: "hidden", background: "#fff", position: "relative", boxShadow: "0 40px 90px rgba(0,0,0,0.55), 0 0 0 1px rgba(255,255,255,0.08)" }}>
            <div style={{ height: bar, background: "#202124", display: "flex", alignItems: "center", gap: 10, padding: "0 18px" }}>
              {["#ff5f57", "#febc2e", "#28c840"].map((c) => (
                <div key={c} style={{ width: 13, height: 13, borderRadius: 7, background: c }} />
              ))}
              <div style={{ marginLeft: 18, flex: 1, height: 28, borderRadius: 14, background: "#303134", color: "#c9ccd1", fontFamily: TEXT, fontSize: 16, display: "flex", alignItems: "center", padding: "0 16px" }}>
                {steps[active].url}
              </div>
            </div>
            {steps.map((s, i) => {
              const [iw, ih] = size(s.src);
              const scale = W / iw;
              const max = Math.max(0, ih * scale - (H - bar));
              const st = start(i);
              // y / y2: poziția în pagină (fracție din înălțimea capturii) adusă sub bara browserului
              const pos = (f: number) => Math.max(0, Math.min(max, f * ih * scale - 24));
              const y0 = pos(s.y ?? 0);
              const y1 = pos(s.y2 ?? s.y ?? 0);
              const y = interpolate(frame, [st, st + dur], [y0, y1], { ...clamp, easing: Easing.inOut(Easing.cubic) });
              const prev = steps[i - 1];
              const same = prev && prev.src === s.src;
              // aceeași captură ca pasul anterior: doar se derulează, fără fondu
              const opacity = i === 0 ? 1 : interpolate(frame, [st, st + 12], [same ? 1 : 0, 1], clamp) * (frame >= st ? 1 : 0);
              const prevY = same ? pos(prev.y2 ?? prev.y ?? 0) : y0;
              const yy = same ? interpolate(frame, [st, st + 26], [prevY, y0], { ...clamp, easing: Easing.inOut(Easing.cubic) }) + (y - y0) : y;
              return (
                <div key={i} style={{ position: "absolute", top: bar, left: 0, width: W, height: H - bar, overflow: "hidden", opacity }}>
                  <Img src={staticFile(s.src)} style={{ width: W, position: "absolute", top: -yy, left: 0 }} />
                </div>
              );
            })}
            {demo ? (
              <div style={{ position: "absolute", right: 16, bottom: 16, background: C.black, color: C.yellow, fontFamily: TEXT, fontWeight: 700, fontSize: 16, letterSpacing: "0.12em", padding: "8px 14px", textTransform: "uppercase" }}>
                Date demonstrative
              </div>
            ) : null}
          </div>
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/** Carte de capitol pe galben. */
export const Chapter: React.FC<{ n: string; title: string; sub: string }> = ({ n, title, sub }) => {
  const frame = useCurrentFrame();
  return (
    <AbsoluteFill style={{ background: C.black }}>
      <AbsoluteFill
        style={{
          background: C.yellow,
          clipPath: `inset(0 ${interpolate(frame, [0, 20], [100, 0], { ...clamp, easing: ease })}% 0 0)`,
          justifyContent: "center",
          padding: "0 140px",
          gap: 20,
        }}
      >
        <div style={{ fontFamily: TEXT, fontWeight: 700, fontSize: 30, letterSpacing: "0.2em", color: C.black, ...fadeUp(frame, 10) }}>PARTEA {n}</div>
        <div style={{ fontFamily: TITLE, fontSize: 210, lineHeight: 0.9, color: C.black, ...fadeUp(frame, 16) }}>{title}</div>
        <div style={{ fontFamily: TEXT, fontWeight: 600, fontSize: 40, color: C.black, maxWidth: 1400, ...fadeUp(frame, 26) }}>{sub}</div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};
