import { loadFont } from "@remotion/fonts";
import { staticFile } from "remotion";

export const C = {
  yellow: "#FFC40E",
  black: "#0F1011",
  ink: "#1A1C1E",
  gray: "#E9ECEF",
  white: "#FFFFFF",
  muted: "#9AA0A6",
};

export const TITLE = "Bebas Neue";
export const TEXT = "Montserrat";

const LATIN =
  "U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD";
const LATIN_EXT =
  "U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF";

export const fontsReady = Promise.all([
  loadFont({ family: TITLE, url: staticFile("fonts/bebas-latin.woff2"), unicodeRange: LATIN }),
  loadFont({ family: TITLE, url: staticFile("fonts/bebas-latin-ext.woff2"), unicodeRange: LATIN_EXT }),
  loadFont({ family: TEXT, url: staticFile("fonts/montserrat-latin.woff2"), weight: "100 900", unicodeRange: LATIN }),
  loadFont({ family: TEXT, url: staticFile("fonts/montserrat-latin-ext.woff2"), weight: "100 900", unicodeRange: LATIN_EXT }),
]);
