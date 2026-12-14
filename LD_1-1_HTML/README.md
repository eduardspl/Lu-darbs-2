# LD 1.1: daudzlapu statiska HTML vietne

**Tēma:** Tatami Kauss, džudo un džiu-džitsu turnīru portāls (izdomāts).
**Atvērt:** `index.html` pārlūkā.

## Lapas
| Fails | Saturs |
|---|---|
| `index.html` | Sākumlapa: ievads, sadaļu pārskats, tuvākie turnīri, džudo un BJJ atšķirības |
| `turniri.html` | Turnīru kalendārs (tabula), pieteikšanās soļi, vecuma grupas |
| `noteikumi.html` | Džudo un BJJ punktu sistēma, svara kategorijas, jostas un cīņas laiks |
| `sagatavosanas.html` | Padomi pirms turnīra, svēršanās, ko ņemt līdzi, sacensību diena |
| `par-mums.html` | Projekta mērķis, mērķauditorija, ārējās saites, kontakti |

## Prasību izpilde
- [x] Vismaz 4 HTML lapas (ir 5)
- [x] Navigācija: no katras lapas uz sākumu un visām pārējām lapām (`<nav>` galvenē + saites kājenē)
- [x] Vienāda `<header>` un `<footer>` visās lapās
- [x] Kājenē vārds, uzvārds un studenta apliecības numurs
- [x] Katrā lapā `<h1>`, `<h2>`, `<p>`, `<a>`
- [x] Saraksti `<ul>` un `<ol>`, attēli `<img>` (ar `alt` tekstu)
- [x] Bez CSS, bez JavaScript, bez `style` atribūtiem
- [x] Saturs jēgpilns, bez "Lorem ipsum"

## Aizstāvēšanai: izmantotie elementi
- `<!DOCTYPE html>`, `<html lang="lv">`, `<meta charset="UTF-8">`: HTML5 dokuments latviešu valodā ar UTF-8 kodējumu (garumzīmēm)
- Semantiskā struktūra: `<header>`, `<nav>`, `<main>`, `<section>`, `<footer>` (struktūrai neizmanto tabulas)
- `<table>` ar `<caption>`, `<thead>`, `<tbody>`, `<th scope="col">`: tikai tabulārajiem datiem (turnīri, svara kategorijas)
- `<figure>` un `<figcaption>`: attēls ar parakstu
- `<a href="#dzudo">` un `id="dzudo"`: saite uz vietu tajā pašā lapā
- `mailto:`: e-pasta saite; `aria-current="page"` atzīmē aktīvo lapu ekrāna lasītājiem
- Attēli ir SVG vektorgrafika, ko var palielināt bez kvalitātes zuduma
