"""
Compune fundalul muzical al prezentării (original, generat prin program; fără drepturi de terți).
Citește src/timeline.json ca accentele (impact la capitole, „whoosh” la tranziții) să cadă pe cadrele video.
Ieșire: public/audio/muzica.wav (44,1 kHz, stereo). Rulare: python3 scripts/muzica.py
"""
import json
import wave
from pathlib import Path

import numpy as np

ROOT = Path(__file__).resolve().parent.parent
tl = json.loads((ROOT / "src/timeline.json").read_text())
FPS, TR = tl["fps"], tl["transition"]
SR = 44100
rng = np.random.default_rng(7)

starts, pos = [], 0
for i, s in enumerate(tl["scenes"]):
    starts.append((s["id"], pos / FPS, s))
    pos += s["frames"] - (TR if i < len(tl["scenes"]) - 1 else 0)
TOTAL = pos / FPS
N = int(TOTAL * SR) + SR
L = np.zeros(N)
R = np.zeros(N)
REV = np.zeros((2, N))  # magistrala de reverb (pad, arpegiu)

BPM = 96
BEAT = 60 / BPM
BAR = 4 * BEAT


def at(sec):
    return int(sec * SR)


def add(sig, sec, pan=0.0, rev=0.0, gain=1.0):
    i = at(sec)
    if i >= N:
        return
    sig = sig[: N - i] * gain
    l, r = np.cos((pan + 1) * np.pi / 4), np.sin((pan + 1) * np.pi / 4)
    L[i : i + len(sig)] += sig * l
    R[i : i + len(sig)] += sig * r
    if rev:
        REV[0, i : i + len(sig)] += sig * l * rev
        REV[1, i : i + len(sig)] += sig * r * rev


def hz(m):
    return 440.0 * 2 ** ((m - 69) / 12)


def env(n, a, d_rel, total):
    e = np.ones(n)
    na, nr = max(1, int(a * SR)), max(1, int(d_rel * SR))
    e[:na] = np.linspace(0, 1, na)
    e[-nr:] *= np.linspace(1, 0, nr)
    return e


# ── secțiuni (după cronologia video) ───────────────────────────────
t_acum = next(t for i, t, s in starts if i == "acum")
t_panou = next(t for i, t, s in starts if i == "cap-panou")
t_clienti = next(t for i, t, s in starts if i == "cap-clienti")
t_viitor = next(t for i, t, s in starts if i == "cap-viitor")
t_outro = next(t for i, t, s in starts if i == "outro")

A, F, C_, G, Dm, Em = [57, 60, 64], [53, 57, 60], [48, 52, 55], [55, 59, 62], [50, 53, 57], [52, 55, 59]


def progression(t):
    if t < t_acum:
        return [A, A, F, F]
    if t < t_panou:
        return [A, F, C_, G]
    if t < t_viitor:
        return [F, G, Em, A] if t >= t_clienti else [Dm, F, A, G]
    return [C_, G, A, F]


def energy(t):
    """0 = doar pad; 1 = arpegiu; 2 = + bas și hi-hat; 3 = + tobă mare."""
    if t < 6:
        return 0
    if t < t_acum:
        return 1 if t < 20 else 2
    if t > t_outro + 2:
        return 1
    return 3


# ── instrumente ────────────────────────────────────────────────────
def pad(notes, dur):
    n = int(dur * SR)
    t = np.arange(n) / SR
    out_l, out_r = np.zeros(n), np.zeros(n)
    for m in notes + [notes[0] - 12]:
        for k, det in enumerate((-0.07, 0.0, 0.07)):
            f = hz(m) * 2 ** (det / 12)
            s = np.zeros(n)
            for h in range(1, 9):
                s += np.sin(2 * np.pi * f * h * t + rng.random() * 6.28) / h * np.exp(-h * 0.35)
            (out_l if k == 0 else out_r if k == 2 else out_l)[:] += s * (1 if k != 1 else 0.5)
            if k == 1:
                out_r += s * 0.5
    e = env(n, 0.9, 1.2, dur) * (1 + 0.08 * np.sin(2 * np.pi * 0.25 * t))
    return out_l * e * 0.022, out_r * e * 0.022


def pluck(m, dur=0.42):
    n = int(dur * SR)
    t = np.arange(n) / SR
    f = hz(m)
    s = np.sin(2 * np.pi * f * t) + 0.35 * np.sin(4 * np.pi * f * t) + 0.12 * np.sin(6 * np.pi * f * t)
    return s * np.exp(-t * 11) * np.minimum(1, t * 400)


def bass(m, dur):
    n = int(dur * SR)
    t = np.arange(n) / SR
    f = hz(m)
    s = np.sin(2 * np.pi * f * t) + 0.45 * np.sin(4 * np.pi * f * t) + 0.18 * np.sin(6 * np.pi * f * t)
    return np.tanh(1.4 * s) * np.exp(-t * 3.2) * np.minimum(1, t * 300)


def kick():
    n = int(0.45 * SR)
    t = np.arange(n) / SR
    f = 48 + 100 * np.exp(-t * 32)
    ph = 2 * np.pi * np.cumsum(f) / SR
    return np.sin(ph) * np.exp(-t * 7.5) + rng.standard_normal(n) * np.exp(-t * 400) * 0.15


def hat(open_=False):
    n = int((0.25 if open_ else 0.07) * SR)
    t = np.arange(n) / SR
    x = rng.standard_normal(n + 2)
    x = x[2:] - 2 * x[1:-1] + x[:-2]  # filtru trece-sus grosier
    return x * np.exp(-t * (14 if open_ else 70)) * 0.25


def clap():
    n = int(0.3 * SR)
    t = np.arange(n) / SR
    x = rng.standard_normal(n + 1)
    x = x[1:] - x[:-1]
    e = np.exp(-t * 16) * (1 + 0.6 * (t < 0.012) + 0.4 * ((t > 0.02) & (t < 0.03)))
    return x * e * 0.22


def impact():
    n = int(2.6 * SR)
    t = np.arange(n) / SR
    f = 38 + 60 * np.exp(-t * 6)
    low = np.sin(2 * np.pi * np.cumsum(f) / SR) * np.exp(-t * 1.6)
    noise = rng.standard_normal(n)
    noise = np.convolve(noise, np.ones(30) / 30, mode="same") * np.exp(-t * 3) * 0.9
    return low * 0.9 + noise * 0.5


def riser(dur=1.6):
    n = int(dur * SR)
    t = np.arange(n) / SR
    x = rng.standard_normal(n + 1)
    x = x[1:] - x[:-1]
    sweep = np.sin(2 * np.pi * np.cumsum(300 + 2500 * (t / dur) ** 2) / SR) * 0.15
    return (x * 0.18 + sweep) * (t / dur) ** 2.2


def whoosh(dur=0.7):
    n = int(dur * SR)
    t = np.arange(n) / SR
    x = rng.standard_normal(n)
    k = 12
    x = np.convolve(x, np.ones(k) / k, mode="same")
    bell = np.sin(np.pi * t / dur) ** 2
    return x * bell * 0.55


# ── compoziția ─────────────────────────────────────────────────────
ARP = [0, 1, 2, 3, 2, 1, 2, 3, 0, 2, 1, 3, 2, 3, 1, 2]
t = 0.0
bar_i = 0
while t < TOTAL + BAR:
    prog = progression(t)
    chord = prog[bar_i // 2 % 4]
    lvl = energy(t)
    # pad: un acord pe 2 măsuri
    if bar_i % 2 == 0:
        pl, pr = pad(chord, 2 * BAR + 0.8)
        i = at(t)
        if i < N:
            m = min(len(pl), N - i)
            L[i : i + m] += pl[:m]
            R[i : i + m] += pr[:m]
            REV[0, i : i + m] += pl[:m] * 0.5
            REV[1, i : i + m] += pr[:m] * 0.5
    tones = [chord[0] + 12, chord[1] + 12, chord[2] + 12, chord[0] + 24]
    for b in range(4):
        tb = t + b * BEAT
        if lvl >= 1:
            for s16 in range(4):
                step = b * 4 + s16
                note = tones[ARP[step]]
                vel = 0.10 if s16 == 0 else 0.065
                if lvl == 1:
                    vel *= 0.8
                add(pluck(note), tb + s16 * BEAT / 4, pan=0.35 * np.sin(step), rev=0.6, gain=vel)
        if lvl >= 2:
            add(bass(chord[0] - 12, BEAT * 0.9), tb, gain=0.16)
            add(bass(chord[0] - 12, BEAT * 0.4), tb + BEAT * 0.75, gain=0.08)
            add(hat(), tb + BEAT / 2, pan=0.25, gain=0.35)
            add(hat(), tb + BEAT / 4 * 3, pan=-0.2, gain=0.15)
        if lvl >= 3:
            add(kick(), tb, gain=0.42)
            if b in (1, 3):
                add(clap(), tb, pan=0.05, rev=0.25, gain=0.55)
            if b == 3 and bar_i % 4 == 3:
                add(hat(True), tb + BEAT / 2, pan=0.3, gain=0.4)
    t += BAR
    bar_i += 1

# accente: impact la „ACUM” și la capitole, whoosh la celelalte tranziții
for sid, ts, s in starts[1:]:
    mid = ts + TR / FPS / 2
    if s.get("accent"):
        add(riser(), mid - 1.6, rev=0.3, gain=0.5)
        add(impact(), mid, rev=0.4, gain=0.6)
    else:
        add(whoosh(), mid - 0.35, pan=-0.3, gain=0.35)
        add(whoosh(), mid - 0.3, pan=0.3, gain=0.35)

# final: acord lung de tonică
pl, pr = pad([57, 60, 64, 69], 7.0)
i = at(TOTAL - 7.5)
L[i : i + len(pl)] += pl * 1.4
R[i : i + len(pr)] += pr * 1.4

# reverb simplu: ecouri multiple pe magistrala de reverb
for d, g in ((0.031, 0.5), (0.047, 0.45), (0.071, 0.4), (0.113, 0.33), (0.173, 0.27), (0.251, 0.2), (0.367, 0.14)):
    k = at(d)
    L[k:] += REV[1, :-k] * g
    R[k:] += REV[0, :-k] * g

mix = np.stack([L, R])[:, : int(TOTAL * SR)]
mix = np.tanh(mix * 1.3) / 1.3
mix /= np.max(np.abs(mix)) / 0.89
pcm = (mix.T * 32767).astype("<i2")
out = ROOT / "public/audio/muzica-brut.wav"
with wave.open(str(out), "wb") as w:
    w.setnchannels(2)
    w.setsampwidth(2)
    w.setframerate(SR)
    w.writeframes(pcm.tobytes())
print(f"{out} {TOTAL:.1f} s")
