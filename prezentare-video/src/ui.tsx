import React from "react";
import { AbsoluteFill, Easing, Img, interpolate, staticFile, useCurrentFrame, useVideoConfig } from "remotion";
import { C, TEXT, TITLE } from "./theme";

const ease = Easing.bezier(0.16, 1, 0.3, 1);
const clamp = { extrapolateLeft: "clamp", extrapolateRight: "clamp" } as const;

/** Fond închis cu grilă tehnică discretă și o linie galbenă care traversează cadrul. */
export const Backdrop: React.FC<{ light?: boolean }> = ({ light }) => {
  const frame = useCurrentFrame();
  const bg = light ? C.gray : C.black;
  const line = light ? "rgba(15,16,17,0.06)" : "rgba(255,255,255,0.05)";
  return (
    <AbsoluteFill
      style={{
        backgroundColor: bg,
        backgroundImage: `linear-gradient(${line} 1px, transparent 1px), linear-gradient(90deg, ${line} 1px, transparent 1px)`,
        backgroundSize: "60px 60px",
        backgroundPosition: `${-frame * 0.4}px ${-frame * 0.2}px`,
      }}
    />
  );
};

export const Kicker: React.FC<{ children: React.ReactNode; delay?: number; color?: string }> = ({ children, delay = 0, color = C.yellow }) => {
  const frame = useCurrentFrame();
  return (
    <div
      style={{
        display: "flex",
        alignItems: "center",
        gap: 18,
        fontFamily: TEXT,
        fontWeight: 700,
        fontSize: 26,
        letterSpacing: "0.18em",
        textTransform: "uppercase",
        color,
        opacity: interpolate(frame, [delay, delay + 12], [0, 1], clamp),
      }}
    >
      <div style={{ width: interpolate(frame, [delay, delay + 18], [0, 56], { ...clamp, easing: ease }), height: 4, background: color }} />
      {children}
    </div>
  );
};

export const Title: React.FC<{ children: React.ReactNode; delay?: number; size?: number; color?: string }> = ({ children, delay = 4, size = 118, color = C.white }) => {
  const frame = useCurrentFrame();
  return (
    <div style={{ overflow: "hidden", paddingTop: 8 }}>
      <div
        style={{
          fontFamily: TITLE,
          fontSize: size,
          lineHeight: 0.95,
          color,
          translate: interpolate(frame, [delay, delay + 22], ["0px 110%", "0px 0%"], { ...clamp, easing: ease }),
        }}
      >
        {children}
      </div>
    </div>
  );
};

export const Bullets: React.FC<{ items: string[]; start?: number; gap?: number; color?: string; size?: number }> = ({ items, start = 24, gap = 26, color = C.white, size = 36 }) => {
  const frame = useCurrentFrame();
  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 26 }}>
      {items.map((t, i) => {
        const d = start + i * gap;
        return (
          <div
            key={t}
            style={{
              display: "flex",
              gap: 22,
              alignItems: "flex-start",
              opacity: interpolate(frame, [d, d + 14], [0, 1], clamp),
              translate: interpolate(frame, [d, d + 20], ["-30px 0px", "0px 0px"], { ...clamp, easing: ease }),
            }}
          >
            <div style={{ marginTop: size * 0.42, width: 14, height: 14, flex: "0 0 14px", background: C.yellow, rotate: "45deg" }} />
            <div style={{ fontFamily: TEXT, fontWeight: 500, fontSize: size, lineHeight: 1.3, color }}>{t}</div>
          </div>
        );
      })}
    </div>
  );
};

/** Fereastră de browser care derulează o captură de pagină întreagă. */
export const Browser: React.FC<{
  src: string;
  url: string;
  width: number;
  height: number;
  imgW: number;
  imgH: number;
  scrollFrom?: number;
  scrollTo?: number; // fracție din înălțimea derulabilă
  scrollStart?: number;
  scrollEnd?: number;
  dim?: boolean;
}> = ({ src, url, width, height, imgW, imgH, scrollFrom = 0, scrollTo = 1, scrollStart = 20, scrollEnd, dim }) => {
  const frame = useCurrentFrame();
  const { durationInFrames } = useVideoConfig();
  const bar = 46;
  const scale = width / imgW;
  const max = Math.max(0, imgH * scale - (height - bar));
  const end = scrollEnd ?? durationInFrames - 20;
  const y = interpolate(frame, [scrollStart, end], [scrollFrom * max, scrollTo * max], { ...clamp, easing: Easing.inOut(Easing.cubic) });
  return (
    <div
      style={{
        width,
        height,
        borderRadius: 14,
        overflow: "hidden",
        background: "#fff",
        boxShadow: "0 40px 90px rgba(0,0,0,0.55), 0 0 0 1px rgba(255,255,255,0.08)",
        position: "relative",
      }}
    >
      <div style={{ height: bar, background: "#202124", display: "flex", alignItems: "center", gap: 10, padding: "0 18px" }}>
        {["#ff5f57", "#febc2e", "#28c840"].map((c) => (
          <div key={c} style={{ width: 13, height: 13, borderRadius: 7, background: c }} />
        ))}
        <div
          style={{
            marginLeft: 18,
            flex: 1,
            height: 28,
            borderRadius: 14,
            background: "#303134",
            color: "#c9ccd1",
            fontFamily: TEXT,
            fontSize: 16,
            display: "flex",
            alignItems: "center",
            padding: "0 16px",
          }}
        >
          {url}
        </div>
      </div>
      <div style={{ position: "absolute", top: bar, left: 0, width, height: height - bar, overflow: "hidden" }}>
        <Img src={staticFile(src)} style={{ width, position: "absolute", top: -y, left: 0, filter: dim ? "saturate(0.75)" : undefined }} />
      </div>
    </div>
  );
};

/** Telefon cu o captură de ecran. */
export const Phone: React.FC<{ src: string; height?: number; scrollPx?: number }> = ({ src, height = 760, scrollPx = 0 }) => {
  const frame = useCurrentFrame();
  const { durationInFrames } = useVideoConfig();
  const w = height * (1170 / 1992);
  const y = interpolate(frame, [20, durationInFrames - 20], [0, scrollPx], { ...clamp, easing: Easing.inOut(Easing.cubic) });
  return (
    <div
      style={{
        width: w + 28,
        height: height + 28,
        borderRadius: 58,
        background: "#111",
        padding: 14,
        boxShadow: "0 40px 90px rgba(0,0,0,0.6), 0 0 0 2px #333",
      }}
    >
      <div style={{ width: w, height, borderRadius: 46, overflow: "hidden", position: "relative", background: "#fff" }}>
        <Img src={staticFile(src)} style={{ width: w, position: "absolute", top: -y, left: 0 }} />
      </div>
    </div>
  );
};

export const fadeUp = (frame: number, d: number) => ({
  opacity: interpolate(frame, [d, d + 16], [0, 1], clamp),
  translate: interpolate(frame, [d, d + 24], ["0px 50px", "0px 0px"], { ...clamp, easing: ease }),
});

export { ease, clamp };
