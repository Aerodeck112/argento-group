# Prezentare video: site-ul și panoul ARGENTO GROUP

Proiect Remotion (React). Rezultatul e un MP4 de circa 5 minute și jumătate, 1920 × 1080, cu muzică.

## Structura

| Partea | Scene |
|---|---|
| Înainte | site-ul vechi (Odoo), paginile vechi |
| Partea întâi: site-ul | ce este, harta secțiunilor, tehnologii, piese, resurse, cererea de ofertă pas cu pas, limbi, mobil |
| Partea a doua: panoul de lucru | panoul principal, de la cerere la ofertă (calculator, tarife, aprobări, PDF), conținut, Google și AI, siguranță |
| Partea a treia: clienți noi | cum găsim firmele (căutare, dovezi, scor, contacte), cum le propunem colaborarea (campanii, aprobare, reguli pe țară, dezabonare, simulare) |
| Partea a patra: ce urmează | ce e gata de activat și ce putem adăuga |

Ordinea și durata scenelor sunt în `src/timeline.json`. Textele sunt în `src/scenes/Scenes.tsx` și `src/scenes/Parti.tsx`.

## Imagini

- `public/vechi/`: capturile site-ului vechi, din `arhiva/2026-12-08-captura-publica/capturi`.
- `public/nou/`, `public/form/`: capturile site-ului nou, de pe serverul de dezvoltare.
- `public/panou/`, `public/admin/`: capturile panoului, cu datele demonstrative (firmele și cererile din ele nu sunt reale).

După ce schimbați imaginile, actualizați dimensiunile din `src/sizes.json`:

```bash
python3 -c "from PIL import Image; import glob, json; json.dump({f[7:]: list(Image.open(f).size) for f in sorted(glob.glob('public/*/*.jpg'))}, open('src/sizes.json', 'w'), indent=0)"
```

## Muzica

Fundalul muzical e original: îl compune `scripts/muzica.py` (numpy), după `src/timeline.json`. Accentele cad pe capitole, iar „whoosh”-urile pe tranziții. Nu există drepturi de terți. Generare:

```bash
python3 scripts/muzica.py
```

```bash
ffmpeg -y -i public/audio/muzica-brut.wav -af "highpass=f=28,lowpass=f=12000,treble=g=-3:f=6000,loudnorm=I=-16:TP=-1.5:LRA=9" public/audio/muzica.wav
```

## Previzualizare și randare

```bash
npm i
npx remotion studio
```

```bash
npx remotion render Prezentare out/argento-group-site-si-panou.mp4 --crf=20 --audio-codec=aac
```

Cifrele afișate vin din `docs/SEO-RAPORT.md`, `docs/migrare/PARITATE.md` și din suita de teste a platformei.
