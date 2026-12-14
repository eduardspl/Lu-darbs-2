# LD 6.1: autentifikācija, izmantojot MySQL datubāzi

LD 6 vietne (Tatami Kauss) papildināta ar administratora pieslēgšanos (PHP sesijas, `password_hash()` / `password_verify()`) un satura pārvaldību datubāzē.

| Mērķis | Kā izpildīts |
|--------|--------------|
| 1. Ikviens var apskatīt saturu | `index.php` atveras bez pieslēgšanās |
| 2. Tikai admin var pieslēgties administrēšanai | `login.php` + loma `role = 'admin'`; funkcija `prasit_adminu()` katras admin lapas sākumā |
| 3. Tikai autorizētais lietotājs var rediģēt, pievienot, dzēst | `admin.php`, `admin_ieraksts.php`, `admin_kategorija.php`, `admin_turnirs.php`, `admin_dzest.php` |
| 4. Neautorizētam nav rediģēšanas iespēju | rediģēšanas saites vietnē rāda tikai `if (ir_admins())`; admin lapas novirza uz `login.php` |

## Palaišana (XAMPP)
1. Palaist **Apache** un **MySQL**.
2. phpMyAdmin → **Import** → `sql/database.sql` (izveido datubāzi `tatami_kauss` ar tabulām `kategorijas`, `ieraksti`, `turniri`, `users`).
3. Atvērt http://localhost/LD_6-1_PHP/create_admin.php: izveido administratoru.
4. Pieslēgties: http://localhost/LD_6-1_PHP/login.php, lietotājs **admin**, parole **admin123**.

## Faili
```
index.php            include auth.php (sesija), db.php, funkcijas.php, config.php, veidne
db.php               PDO savienojums; ERRMODE_EXCEPTION, DEFAULT_FETCH_MODE = FETCH_ASSOC
auth.php             session_start(), ir_pieslegts(), ir_admins(), prasit_adminu(), CSRF kods, paziņojumi
create_admin.php     izveido lietotāju admin ar password_hash(); lapā paziņojums par AI
login.php            forma; SELECT ... WHERE username = :username; password_verify(); session_regenerate_id(); $_SESSION; -> index.php
logout.php           notīra sesiju un sīkdatni, session_destroy()
admin.php            satura pārvaldība: kategorijas, sadaļas, turnīri (saraksti ar pogām)
admin_kategorija.php kategorijas pievienošana / rediģēšana (INSERT / UPDATE)
admin_ieraksts.php   sadaļas pievienošana / rediģēšana (INSERT / UPDATE)
admin_turnirs.php    turnīra pievienošana / rediģēšana (INSERT / UPDATE)
admin_dzest.php      dzēšana (DELETE), tikai POST ar CSRF kodu
admin_veidne.php     administrēšanas lapu galva, kāja, dzēšanas poga
template/css/admin.css  pieslēgšanās un administrēšanas lapu stils
sql/database.sql     visas tabulas un dati, arī users
```

## Kā strādā pieslēgšanās
1. `login.php` saņem `$_POST['username']` un `$_POST['password']`.
2. Prepared statement atrod lietotāju: `SELECT id, username, password, role FROM users WHERE username = :username`.
3. `password_verify($password, $user['password'])` salīdzina ievadīto paroli ar hash (datubāzē glabājas `$2y$...`, nevis parole).
4. Ja pareizi: `session_regenerate_id(true)`, `$_SESSION['user_id']`, `['username']`, `['role']`, novirzīšana uz `index.php`.
5. Katra admin lapa sākas ar `prasit_adminu()`: ja `$_SESSION['role'] !== 'admin'`, `header('Location: login.php'); exit();`.

## Drošība
- Paroles: `password_hash()` (bcrypt), nekad atklātā tekstā.
- SQL injekcijas: visi vaicājumi ar lietotāja datiem ir prepared statements.
- XSS: teksti izvadīti ar `htmlspecialchars()` (funkcija `e()`).
- CSRF: visām formām slēpts kods `csrf`, pārbaude ar `hash_equals()`; dzēšana tikai ar POST.
- Sesija: `cookie_httponly`, `SameSite=Lax`, jauns sesijas ID pēc pieslēgšanās, pilna sesijas dzēšana pie iziešanas.
- Formu pārbaudes: obligātie lauki, datumi, attēli tikai no mapes `img/`, saites tikai `index.php`, `http(s)://`, `mailto:`.

## Demonstrācijai
1. Atver vietni kā viesis: rediģēšanas pogu nav, kājenē tikai "Administratora pieslēgšanās".
2. Pieslēdzies kā admin: katrā lapā parādās "✎ Rediģēt lapu", "+ Pievienot sadaļu", pie sadaļām "✎ Rediģēt".
3. Izlabo kādu sadaļu, saglabā: izmaiņa uzreiz redzama vietnē (un datubāzē laukā `updated_at`).
4. Iziet: atkal rediģēšanas iespēju nav, `admin.php` novirza uz `login.php`.
