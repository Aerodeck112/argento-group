import React from "react";
import { Composition, Folder } from "remotion";
import { Prezentare, SCENES, TOTAL } from "./Prezentare";
import { fontsReady } from "./theme";

export const RemotionRoot: React.FC = () => (
  <>
    <Composition
      id="Prezentare"
      component={Prezentare}
      width={1920}
      height={1080}
      fps={30}
      durationInFrames={TOTAL}
      calculateMetadata={async () => {
        await fontsReady;
        return {};
      }}
    />
    <Folder name="Scene">
      {SCENES.map(([name, Scene, d], i) => (
        <Composition
          key={name}
          id={`Scena-${String(i + 1).padStart(2, "0")}`}
          component={Scene}
          width={1920}
          height={1080}
          fps={30}
          durationInFrames={d}
          calculateMetadata={async () => {
            await fontsReady;
            return {};
          }}
        />
      ))}
    </Folder>
  </>
);
