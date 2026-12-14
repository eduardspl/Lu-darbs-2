# LD 7: navigācija un saturs no MySQL glabājamām procedūrām

LD 6.1 vietne (Tatami Kauss, ar pieslēgšanos un administrēšanu) pārveidota tā, ka vietnes navigāciju un saturu PHP iegūst, **izsaucot glabājamās procedūras** (`CALL ...`). Failā `funkcijas.php` vairs nav neviena SELECT vaicājuma.

## Palaišana (XAMPP)
1. Palaist **Apache** un **MySQL**.
2. phpMyAdmin → **Import** → `sql/database.sql`. Tiek izveidotas tabulas, dati **un procedūras** (redzamas datubāzes `tatami_kauss` cilnē **Routines**).
   Ja datubāze jau ir no LD 6 / 6.1, pietiek importēt tikai `sql/procedures.sql` (lietotāji un saturs saglabājas).
3. Ja datubāze importēta no jauna: atvērt `create_admin.php` (admin / admin123).
4. Atvērt http://localhost/LD_7_PHP/

## Glabājamās procedūras (`sql/procedures.sql`)
| Procedūra | Parametri | Atgriež | PHP funkcija |
|-----------|-----------|---------|--------------|
| `getNavigacija` | `IN p_izvelne VARCHAR(10)` | izvēlnes punkti (id, nosaukums) | `navigacija()`, `kajenes_saites()` |
| `getSakumaKategorija` | — | sākumlapas id | `sakuma_kategorijas_id()` |
| `getKategorija` | `IN p_kategorijas_id INT` | lapas nosaukums, virsraksts, ievads | `content()`, `lapas_virsraksts()` |
| `getIerakstiByKategorija` | `IN p_kategorijas_id INT` | ar kategoriju saistītās sadaļas | `content()` |
| `getTurniriByKategorija` | `IN p_kategorijas_id INT` | lapas turnīri | `turniru_tabula()` |
| `getTuvakieTurniri` | `IN p_skaits INT` | nākamie turnīri no šodienas | `tuvakie_turniri()` |
| `getNavigacijaArSaturu` | — | navigācijas elementi + to saturs (LEFT JOIN) | `vietnes_karte()` (`index.php?karte=1`) |

Piemērs:
```sql
DELIMITER $$
CREATE PROCEDURE getIerakstiByKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts
    FROM ieraksti
    WHERE kategorija_id = p_kategorijas_id
    ORDER BY seciba;
END$$
DELIMITER ;
```

## Pārbaude MySQL vidē (2.b)
`sql/parbaude.sql`: phpMyAdmin → cilne **SQL** → ielīmēt → **Go**. Piemēram:
```sql
CALL getNavigacija('galvena');     -- 5 izvēlnes punkti
CALL getIerakstiByKategorija(3);   -- 4 sadaļas lapā "Noteikumi"
CALL getNavigacijaArSaturu();      -- izvēlne kopā ar saturu
```

## PHP puse (`funkcijas.php`)
Visi izsaukumi iet caur vienu funkciju:
```php
function izsaukt_proceduru($nosaukums, $parametri = [])
{
    global $pdo;
    $vietas = implode(', ', array_fill(0, count($parametri), '?'));
    $stmt = $pdo->prepare('CALL ' . $nosaukums . '(' . $vietas . ')');  // CALL getKategorija(?)
    $stmt->execute($parametri);
    $rindas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();   // aizver rezultātu kopu pēc CALL
    return $rindas;
}
```
- **Navigācija** (`<ul><li>`): `navigacija('galvena')` → `CALL getNavigacija('galvena')`; veidnē t2 arī `navigacija('papildu')`.
- **Saturs**, kad izvēlēta sadaļa (`index.php?page=3`): `content()` → `CALL getKategorija(3)` + `CALL getIerakstiByKategorija(3)` (+ turnīri).
- Procedūras nosaukums vienmēr ir no koda, parametri tiek nodoti caur `?`, tāpēc `?page=1 OR 1=1` nedarbojas.

## Kas palicis no iepriekšējiem darbiem
Veidnes t1/t2 (`config.php`), pieslēgšanās (`login.php`, `admin` / `admin123`), satura administrēšana (`admin.php`), CSRF aizsardzība.
