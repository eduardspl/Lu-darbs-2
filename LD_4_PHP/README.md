# LD 4: PHP lietotāju funkcijas, vietnes veidnes

LD 3 vietne (Tatami Kauss) sadalīta: PHP loģika ir lietotāju funkcijās (`funkcijas.php`), dizains ir veidnēs (`template/`), un aktīvo veidni nosaka `config.php`.
**Atvērt (XAMPP):** mape `C:\xampp\htdocs\LD_4_PHP\`, adrese http://localhost/LD_4_PHP/

## Struktūra
```
index.php          include config.php, funkcijas.php un aktīvo veidni
config.php         $veidne = 'template/t1.php';  (aktīvā veidne) + mapju nosaukumi
funkcijas.php      PHP lietotāju funkcijas
saturs/            galvenās izvēlnes lapas (1_sākums.html ... 5_par-mums.html)
raksti/            papildu izvēlnes raksti (1_džudo-vēsture.html, 2_kā-krist-droši.html, 3_traumu-profilakse.html)
img/               satura attēli
template/
  t1.php           1. veidne: klasiskais dizains, viena izvēlne galvenē
  t2.php           2. veidne: izvēlne augšējā joslā + papildu izvēlne labajā kolonnā
  css/style.css    t1 stils
  css/style2.css   t2 stils (cita krāsu palete un divu kolonnu izkārtojums)
  img/logo.svg     logotips (dizaina daļa)
```

## Lietotāju funkcijas (`funkcijas.php`)
| Funkcija | Ko dara |
|----------|---------|
| `lapu_saraksts($mape)` | `glob()` nolasa mapes .html failus, atgriež masīvu atslēga => fails |
| `izvelnes_nosaukums($atslega)` | `str_replace()` + `ucwords()`: `par-mums` -> `Par Mums` |
| `pieprasita_lapa()` | nolasa `$_GET['page']` vai `$_GET['raksts']`, pārbauda ar `array_key_exists()` un `file_exists()` |
| `izvelne($mape, $parametrs)` | izvada izvēlnes `<li>` punktus, aktīvajai lapai `class="active"` |
| `galvena_izvelne()` | izvēlne no mapes `saturs/` (saites `?page=`) |
| `papildu_izvelne()` | izvēlne no mapes `raksti/` (saites `?raksts=`), dinamiski pēc failiem |
| `saturs()` | ar `include` ievieto pieprasīto lapu vai kļūdas ziņojumu |
| `lapas_virsraksts()` | teksts `<title>` tagam |
| `kajenes_saites()` | saites kājenē |

Veidnēs ir tikai HTML un funkciju izsaukumi, piemēram `<?php saturs(); ?>`.

## Veidnes maiņa (testēšana)
`config.php` nomaini rindu uz `$veidne = 'template/t2.php';` un pārlādē lapu: tas pats saturs parādās citā dizainā, ar papildu izvēlni "Raksti" labajā kolonnā.
Jaunu rakstu pievieno, ieliekot mapē `raksti/` failu, piemēram `4_svara-kategorijas.html`; tas automātiski parādās papildu izvēlnē.
