import React from "react";
import { Composition, Folder } from "remotion";
import { COMPONENTS, Prezentare, SCENES, TOTAL } from "./Prezentare";
import { fontsReady } from "./theme";

const ready = async () => {
  await fontsReady;
  return {};
};

export const RemotionRoot: React.FC = () => (
  <>
    <Composition id="Prezentare" component={Prezentare} width={1920} height={1080} fps={30} durationInFrames={TOTAL} calculateMetadata={ready} />
    <Folder name="Scene">
      {SCENES.map((s, i) => (
        <Composition
          key={s.id}
          id={`Scena-${String(i + 1).padStart(2, "0")}-${s.id}`}
          component={COMPONENTS[s.id]}
          width={1920}
          height={1080}
          fps={30}
          durationInFrames={s.frames}
          calculateMetadata={ready}
        />
      ))}
    </Folder>
  </>
);
