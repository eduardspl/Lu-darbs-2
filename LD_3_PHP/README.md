# LD 3: datu nodošana serverim ar GET metodi

LD 1 vietne (Tatami Kauss) pārveidota par dinamisku vietni: visas lapas atver viens fails `index.php`, bet saturs tiek ņemts no mapes `saturs/` pēc GET parametra `page`.
**Atvērt (XAMPP):** mape `C:\xampp\htdocs\LD_3_PHP\`, adrese http://localhost/LD_3_PHP/

## Struktūra
```
index.php        šablons: galvene + izvēlne, satura daļa (include), kājene
style.css, img/  no LD 1.2
saturs/          tikai lapu saturs, bez <html>, <head>, <body>, galvenes un kājenes
  1_sākums.html
  2_turnīri.html
  3_noteikumi.html
  4_sagatavošanās.html
  5_par-mums.html
```

## Kā tas strādā
1. `glob("saturs/*.html")` atrod visus satura failus; `sort()` sakārto pēc cipara nosaukuma sākumā.
2. `basename($fails, ".html")` dod `2_turnīri`; `explode("_", ..., 2)` atdala secības ciparu, atslēga ir `turnīri`.
3. Izvēlnes nosaukums: `str_replace(["-", "_"], " ", ...)` un `ucwords()`, piemēram `par-mums` -> `Par Mums`.
4. Izvēlnes saites: `index.php?page=atslēga`; virsraksts izvadīts ar `htmlspecialchars()`, adrese ar `urlencode()`.
5. `$_GET["page"] ?? pirmā lapa`: ja parametra nav, rāda sākumlapu.
6. Drošība: atļautas tikai atslēgas, kas ir izvēlnē (`array_key_exists`), un fails pārbaudīts ar `file_exists()`. Citādi kļūdas ziņojums un HTTP 404, tāpēc `?page=../index` neko neatver.
7. `include` ievieto izvēlētā faila saturu `<main>` daļā.

**Papildu uzdevums izpildīts:** jaunu lapu pievieno, vienkārši ieliekot mapē `saturs/` failu, piemēram `6_kontakti.html`; tā automātiski parādās izvēlnē.
