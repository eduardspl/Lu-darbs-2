# Satura pārvaldes sistēmas — laboratorijas darbi

| Mape | Darbs |
|------|-------|
| `LD_1-1_HTML` | HTML lapas |
| `LD_1-2_CSS` | HTML lapas ar CSS stiliem |
| `LD_2_PHP` | PHP pamati: Tatami Kauss vietne + `php-pamati.php` (+ `info.php` vides pārbaudei) |
| `LD_3_PHP` | Dinamiska vietne ar GET metodi: `index.php?page=...` + mape `saturs/`, izvēlne no failiem |
| `LD_4_PHP` | Lietotāju funkcijas (`funkcijas.php`), `config.php` un divas veidnes `template/t1.php`, `t2.php` |
| `LD_6_PHP` | Navigācija un saturs no MySQL datubāzes (PDO), `sql/database.sql` + `sql/vaicajumi.sql` |
| `LD_6-1_PHP` | Autentifikācija: `users` tabula, `login.php` (sesijas, `password_verify`), administrēšana (pievienot / rediģēt / dzēst saturu) |
| `LD_7_PHP` | Navigācija un saturs no MySQL glabājamām procedūrām (`CALL getNavigacija(...)` u.c.), `sql/procedures.sql` |

PHP darbus (`LD_2_PHP` … `LD_7_PHP`) palaiž ar XAMPP: mapi kopē uz `C:\xampp\htdocs\` un atver `http://localhost/MAPES_NOSAUKUMS/`.
LD 6, 6.1 un 7 vajag arī datubāzi: phpMyAdmin importēt `sql/database.sql` no attiecīgās mapes (pēc tam LD 6.1 / 7 atvērt `create_admin.php`, pieslēgšanās: admin / admin123).
