import React from "react";
import { linearTiming, TransitionPresentation, TransitionSeries } from "@remotion/transitions";
import { fade } from "@remotion/transitions/fade";
import { slide } from "@remotion/transitions/slide";
import { wipe } from "@remotion/transitions/wipe";
import { Audio } from "@remotion/media";
import { interpolate, staticFile, useVideoConfig } from "remotion";
import timeline from "./timeline.json";
import { Acum, Cifre, Intro, Limbi, Mobil, NouAcasa, Outro, Paritate, VechiAcasa, VechiPagini } from "./scenes/Scenes";
import {
  Campanii, CapClienti, CapPanou, CapViitor, Cerere, Continut, Google, Harta, Oferta, Panou, Piese, Prospectare, Resurse, Siguranta, Tehnologii, Viitor,
} from "./scenes/Parti";

export const COMPONENTS: Record<string, React.FC> = {
  intro: Intro, "vechi-acasa": VechiAcasa, "vechi-pagini": VechiPagini, acum: Acum, "ce-este": NouAcasa, harta: Harta,
  tehnologii: Tehnologii, piese: Piese, resurse: Resurse, cerere: Cerere, limbi: Limbi, mobil: Mobil,
  "cap-panou": CapPanou, panou: Panou, oferta: Oferta, "cap-clienti": CapClienti, prospectare: Prospectare, campanii: Campanii,
  continut: Continut, google: Google, siguranta: Siguranta, cifre: Cifre, paritate: Paritate, "cap-viitor": CapViitor, viitor: Viitor, outro: Outro,
};

export const T = timeline.transition;
export const SCENES = timeline.scenes;
export const TOTAL = SCENES.reduce((s, x) => s + x.frames, 0) - T * (SCENES.length - 1);

// eslint-disable-next-line @typescript-eslint/no-explicit-any
const presentation = (id: string, i: number): TransitionPresentation<any> => {
  if (id === "acum" || id.startsWith("cap-")) return fade(); // cartea de capitol are propriul efect
  if (i % 3 === 0) return wipe({ direction: "from-left" });
  if (i % 3 === 1) return slide({ direction: "from-right" });
  return fade();
};

export const Prezentare: React.FC = () => {
  const { durationInFrames, fps } = useVideoConfig();
  return (
    <>
      <TransitionSeries>
        {SCENES.flatMap((s, i) => {
          const Scene = COMPONENTS[s.id];
          const seq = (
            <TransitionSeries.Sequence key={s.id} name={s.name} durationInFrames={s.frames}>
              <Scene />
            </TransitionSeries.Sequence>
          );
          return i === 0
            ? [seq]
            : [<TransitionSeries.Transition key={s.id + "-t"} presentation={presentation(s.id, i)} timing={linearTiming({ durationInFrames: T })} />, seq];
        })}
      </TransitionSeries>
      <Audio
        src={staticFile("audio/muzica.wav")}
        volume={(f) => interpolate(f, [0, fps, durationInFrames - 2 * fps, durationInFrames], [0, 0.85, 0.85, 0], { extrapolateLeft: "clamp", extrapolateRight: "clamp" })}
      />
    </>
  );
};
