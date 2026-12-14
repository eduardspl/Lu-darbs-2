# LD 6: navigācija un saturs no MySQL datubāzes

LD 4 vietne (Tatami Kauss) pārveidota tā, ka gan izvēlnes, gan lapu saturs tiek nolasīti no MySQL datubāzes `tatami_kauss` ar PHP (PDO). Mapes `saturs/` un `raksti/` vairs nav vajadzīgas.

## Palaišana (XAMPP)
1. XAMPP Control Panel: palaist **Apache** un **MySQL**.
2. Atvērt http://localhost/phpmyadmin, cilne **Import**, izvēlēties `sql/database.sql`, nospiest **Import**. Tiek izveidota datubāze ar tabulām un datiem.
3. Mapi kopēt uz `C:\xampp\htdocs\LD_6_PHP\` un atvērt http://localhost/LD_6_PHP/

## Struktūra
```
index.php        include db.php, funkcijas.php, config.php un aktīvā veidne; beigās aizver savienojumu
db.php           pieslēguma parametri, PDO savienojums, try/catch, paziņojums par veiksmi vai kļūdu
config.php       $veidne = 'template/t1.php';
funkcijas.php    navigācija un saturs no datubāzes
sql/database.sql datubāzes izveide (CREATE TABLE) un dati (INSERT)
sql/vaicajumi.sql SQL vaicājumi navigācijas un satura izgūšanai
template/        t1.php, t2.php (divas izvēlnes), css/, img/
img/             satura attēli (ceļi glabājas datubāzē)
```

## Datubāzes struktūra
| Tabula | Kam | Galvenie lauki |
|--------|-----|----------------|
| `kategorijas` | navigācija: viens ieraksts = viens izvēlnes punkts un lapa | `id`, `nosaukums` (izvēlnē), `virsraksts` (h1), `apraksts`, `izvelne` ('galvena' / 'papildu'), `seciba` |
| `ieraksti` | lapu saturs: viens ieraksts = viena sadaļa ar h2 | `kategorija_id` (ārējā atslēga), `virsraksts`, `saturs` (HTML), `attels`, `attela_alt`, `attela_paraksts`, `saite`, `seciba`, `created_at`, `updated_at` |
| `turniri` | turnīru kalendārs | `kategorija_id`, `datums`, `nosaukums`, `veids`, `disciplina`, `pilseta`, `vecuma_grupas`, `pieteiksanas_lidz` |

Saites: `ieraksti.kategorija_id` → `kategorijas.id`, `turniri.kategorija_id` → `kategorijas.id` (FOREIGN KEY, ON DELETE CASCADE).

## Funkcijas (`funkcijas.php`)
| Funkcija | Ko dara |
|----------|---------|
| `izvelne($veids)` | `SELECT id, nosaukums FROM kategorijas WHERE izvelne = ? ORDER BY seciba`, izvada `<li>` saites `index.php?page=ID` |
| `galvena_izvelne()`, `papildu_izvelne()` | augšējā izvēlne un rakstu izvēlne (t2 labajā kolonnā) |
| `aktiva_kategorija_id()` | `$_GET['page']` + `filter_var(..., FILTER_VALIDATE_INT)`; bez parametra rāda sākumlapu |
| `content()` | nolasa kategoriju un tās ierakstus ar prepared statements, izvada HTML, `closeCursor()`, `try/catch` |
| `ieraksts($ieraksts)` | vienas sadaļas HTML (ar attēlu divās kolonnās) |
| `turniru_tabula($id)` | turnīru tabula no tabulas `turniri` |
| `tuvakie_turniri($skaits)` | sākumlapā nākamie 3 turnīri (`WHERE datums >= CURDATE() ... LIMIT ?`) |
| `lapas_virsraksts()`, `kajenes_saites()`, `db_statuss()` | `<title>`, kājenes saites, savienojuma paziņojums |

## Drošība
- Visi vaicājumi ar lietotāja datiem izmanto **prepared statements** (`?`), tāpēc `?page=1 OR 1=1` nedarbojas (rāda "nederīga kategorija").
- Teksti no datubāzes izvadīti ar `htmlspecialchars()`. Lauki `saturs` un `apraksts` satur HTML, ko ievada vietnes autors, tāpēc tie izvadīti kā HTML.

## Pārbaude
- Veidnes maiņa: `config.php` → `'template/t2.php'`.
- Jauna lapa: `INSERT INTO kategorijas ...` un `INSERT INTO ieraksti ...` phpMyAdmin; lapa uzreiz parādās izvēlnē, HTML nav jālabo.
