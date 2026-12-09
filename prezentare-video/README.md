# Prezentare video: site-ul ARGENTO GROUP, înainte și acum

Proiect Remotion (React). Rezultatul e un MP4 de circa 2 minute, 1920 × 1080, fără sunet.

Sursele imaginilor:
- `public/vechi/`: capturile site-ului vechi, din `arhiva/2026-12-08-captura-publica/capturi`.
- `public/nou/` și `public/admin/`: capturile platformei noi, pe serverul de dezvoltare, cu datele demonstrative.

## Comenzi

Previzualizare (Remotion Studio):

```bash
npm i
npx remotion studio
```

Randare:

```bash
npx remotion render Prezentare out/argento-group-site-inainte-si-acum.mp4
```

Textele scenelor sunt în `src/scenes/Scenes.tsx`, iar ordinea și durata lor în `src/Prezentare.tsx`. Cifrele afișate vin din `docs/SEO-RAPORT.md`, `docs/migrare/PARITATE.md` și din suita de teste a platformei.
