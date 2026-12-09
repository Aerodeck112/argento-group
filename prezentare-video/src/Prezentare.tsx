import React from "react";
import { linearTiming, TransitionPresentation, TransitionSeries } from "@remotion/transitions";
import { fade } from "@remotion/transitions/fade";
import { slide } from "@remotion/transitions/slide";
import { wipe } from "@remotion/transitions/wipe";
import { Acum, Admin, Cerere, Cifre, Intro, Limbi, Mobil, NouAcasa, Outro, Paritate, Tehnologii, VechiAcasa, VechiPagini } from "./scenes/Scenes";

export const T = 15; // durata unei tranziții, în cadre

export const SCENES: [string, React.FC, number][] = [
  ["Deschidere", Intro, 150],
  ["Ce a fost", VechiAcasa, 390],
  ["Paginile vechi", VechiPagini, 300],
  ["Acum", Acum, 75],
  ["Ce este", NouAcasa, 390],
  ["Tehnologii", Tehnologii, 360],
  ["Cerere de ofertă", Cerere, 360],
  ["Limbi", Limbi, 300],
  ["Mobil", Mobil, 300],
  ["Administrare", Admin, 420],
  ["Cifre", Cifre, 300],
  ["Paritate", Paritate, 360],
  ["Încheiere", Outro, 180],
];

export const TOTAL = SCENES.reduce((s, [, , d]) => s + d, 0) - T * (SCENES.length - 1);

// eslint-disable-next-line @typescript-eslint/no-explicit-any
const presentation = (i: number): TransitionPresentation<any> => {
  if (i === 2 || i === 3) return fade(); // intrarea în „ACUM” are propriul efect
  if (i % 3 === 0) return wipe({ direction: "from-left" });
  if (i % 3 === 1) return slide({ direction: "from-right" });
  return fade();
};

export const Prezentare: React.FC = () => (
  <TransitionSeries>
    {SCENES.flatMap(([name, Scene, d], i) => {
      const seq = (
        <TransitionSeries.Sequence key={name} name={name} durationInFrames={d}>
          <Scene />
        </TransitionSeries.Sequence>
      );
      return i === 0
        ? [seq]
        : [<TransitionSeries.Transition key={name + "-t"} presentation={presentation(i)} timing={linearTiming({ durationInFrames: T })} />, seq];
    })}
  </TransitionSeries>
);
