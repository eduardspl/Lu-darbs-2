# LD 1.2: esošās HTML vietnes uzlabošana ar CSS

LD 1.1 vietne (Tatami Kauss), kurai pievienots viens ārējs stila fails `style.css`.
**Atvērt:** `index.html` pārlūkā.

## Prasību izpilde
- [x] `style.css` piesaistīts visām 5 lapām ar `<link rel="stylesheet" href="style.css">`
- [x] Nav inline stilu (`style="..."`) un nav `<style>` bloku lapās
- [x] Krāsu palete (CSS mainīgie `:root`):
  - tumši zila `#1b2f4b` (galvene, kājene, virsraksti)
  - krēmkrāsa `#f5f1e8` (fons, kā tatami)
  - balta `#ffffff` (satura bloki)
  - akcents: sarkana `#c62f2f` (saites, pogas, aktīvā lapa)
- [x] Bāzes fonts 17px, `line-height: 1.65`, virsrakstu hierarhija h1 > h2 > h3
- [x] Maksimālais platums: lapai `68rem`, teksta rindai `70ch` (labāka lasāmība)
- [x] Konsekventas atstarpes ar mainīgajiem `--space-xs/s/m/l`
- [x] Kājene vizuāli atdalīta: tumšs fons un sarkana augšējā līnija; studenta dati izcelti
- [x] Responsīvs izkārtojums: `@media` pie 760px un 420px; tabulas ritinās horizontāli

## Aizstāvēšanai: galvenie risinājumi
- **CSS mainīgie** (`--color-primary` u.c.): krāsu maiņa vienā vietā izmaina visu vietni
- **Flexbox**: galvene (logo pa kreisi, izvēlne pa labi), `body` kājenes "pielīmēšanai" lapas apakšā
- **Grid**: sākumlapas kartītes (`auto-fit, minmax`) un divkolonnu bloki ar attēlu
- **`clamp()`**: virsrakstu izmērs pielāgojas ekrāna platumam
- **Klases** (`.active`, `.hero`, `.tag-judo` u.c.): HTML apraksta struktūru, CSS izskatu
- **Pieejamība**: kontrastējošas krāsas, redzams `:focus-visible` rāmis tastatūras lietotājiem
