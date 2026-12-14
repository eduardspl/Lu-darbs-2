<?php
// ==========================================================
// Tatami Kauss: dinamiska vietne (LD 3, GET metode)
// Visas lapas atver šis viens fails: index.php?page=...
// ==========================================================

$satura_mape = "saturs";

// ----- Papildu uzdevums: izvēlni veido no failiem mapē saturs/ -----
// glob() atrod visus .html failus, piemēram "saturs/2_turnīri.html".
// Cipars nosaukuma sākumā nosaka secību izvēlnē.
$faili = glob($satura_mape . "/*.html");
sort($faili);

$lapas = []; // atslēga (piem. "turnīri") => ceļš līdz failam

foreach ($faili as $fails) {
    $nosaukums = basename($fails, ".html");   // "2_turnīri"
    $dalas = explode("_", $nosaukums, 2);     // ["2", "turnīri"]
    $atslega = $dalas[1];                     // "turnīri"
    $lapas[$atslega] = $fails;
}

// Funkcija: no faila atslēgas izveido skaistu nosaukumu izvēlnei
// "par-mums" -> "par mums" -> "Par Mums"
function izvelnes_nosaukums($atslega)
{
    $teksts = str_replace(["-", "_"], " ", $atslega);
    return ucwords($teksts);
}

// ----- Kura lapa pieprasīta? (GET parametrs page) -----
// Ja parametra nav, rāda pirmo lapu (sākumlapu).
$pirma_lapa = array_key_first($lapas);
$page = $_GET["page"] ?? $pirma_lapa;

// Drošībai: atļautas tikai lapas, kas ir izvēlnē, un fails tiešām eksistē
$lapa_atrasta = array_key_exists($page, $lapas) && file_exists($lapas[$page]);

if ($lapa_atrasta) {
    $virsraksts = izvelnes_nosaukums($page);
} else {
    http_response_code(404);
    $virsraksts = "Lapa nav atrasta";
}
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Džudo un džiu-džitsu turnīru kalendārs, noteikumi un padomi sacensību dalībniekiem Latvijā.">
    <title><?php echo htmlspecialchars($virsraksts); ?> | Tatami Kauss</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Augšējā daļa: galvene un izvēlne -->
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="brand">
                <img src="img/logo.svg" alt="Tatami Kauss logotips" width="56" height="56">
                <span class="brand-text">
                    <span class="brand-name">Tatami Kauss</span>
                    <span class="brand-tagline">Džudo un džiu-džitsu turnīri Latvijā</span>
                </span>
            </a>
            <nav class="main-nav" aria-label="Galvenā navigācija">
                <ul>
                    <?php foreach ($lapas as $atslega => $fails) { ?>
                        <?php if ($atslega === $page) { ?>
                            <li><a href="index.php?page=<?php echo urlencode($atslega); ?>" class="active" aria-current="page"><?php echo htmlspecialchars(izvelnes_nosaukums($atslega)); ?></a></li>
                        <?php } else { ?>
                            <li><a href="index.php?page=<?php echo urlencode($atslega); ?>"><?php echo htmlspecialchars(izvelnes_nosaukums($atslega)); ?></a></li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Satura daļa: šeit ievieto izvēlētās lapas failu no mapes saturs/ -->
    <main class="content">
        <?php
        if ($lapa_atrasta) {
            include $lapas[$page];
        } else {
            echo "<h1>Kļūda</h1>";
            echo "<p>Lapa netika atrasta. Izvēlies sadaļu izvēlnē vai atgriezies <a href=\"index.php\">sākumlapā</a>.</p>";
        }
        ?>
    </main>

    <!-- Apakšējā daļa: kājene ar studenta datiem -->
    <footer class="site-footer">
        <p class="student">Eduards Plostnieks · Studenta apliecības nr.: ep24054</p>
        <p>Satura pārvaldes sistēmas, laboratorijas darbs Nr. 3 · Tatami Kauss ir izdomāts mācību projekts.</p>
        <p>
            <?php
            $saites = [];
            foreach ($lapas as $atslega => $fails) {
                $saites[] = "<a href=\"index.php?page=" . urlencode($atslega) . "\">" . htmlspecialchars(izvelnes_nosaukums($atslega)) . "</a>";
            }
            echo implode(" · ", $saites);
            ?>
        </p>
    </footer>
</body>
</html>
