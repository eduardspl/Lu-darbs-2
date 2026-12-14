<?php
// ==========================================================
// Tatami Kauss: PHP lietotāju funkcijas (LD 4)
// Šeit ir tikai servera puses loģika. HTML dizains ir veidnēs
// mapē template/, kuras šīs funkcijas izsauc vajadzīgajās vietās.
// ==========================================================


// Nolasa visus .html failus no mapes un atgriež masīvu:
// atslēga (piem. "turnīri") => ceļš līdz failam (piem. "saturs/2_turnīri.html").
// Cipars faila nosaukuma sākumā nosaka secību izvēlnē.
function lapu_saraksts($mape)
{
    $faili = glob($mape . '/*.html');
    sort($faili);

    $lapas = [];
    foreach ($faili as $fails) {
        $nosaukums = basename($fails, '.html');   // "2_turnīri"
        $dalas = explode('_', $nosaukums, 2);     // ["2", "turnīri"]
        $atslega = $dalas[1];                     // "turnīri"
        $lapas[$atslega] = $fails;
    }
    return $lapas;
}


// No faila atslēgas izveido skaistu nosaukumu izvēlnei:
// "traumu-profilakse" -> "traumu profilakse" -> "Traumu Profilakse"
function izvelnes_nosaukums($atslega)
{
    $teksts = str_replace(['-', '_'], ' ', $atslega);
    return ucwords($teksts);
}


// Nosaka, kuru lapu lietotājs pieprasīja ar GET parametru.
//   index.php?page=noteikumi        -> lapa no mapes saturs/
//   index.php?raksts=džudo-vēsture  -> raksts no mapes raksti/
//   index.php                       -> pirmā lapa (sākums)
// Atgriež masīvu ar parametru, atslēgu un failu vai null, ja lapa nav atrasta.
function pieprasita_lapa()
{
    global $satura_mape, $rakstu_mape;

    if (isset($_GET['raksts'])) {
        $parametrs = 'raksts';
        $lapas = lapu_saraksts($rakstu_mape);
        $atslega = $_GET['raksts'];
    } else {
        $parametrs = 'page';
        $lapas = lapu_saraksts($satura_mape);
        $atslega = $_GET['page'] ?? array_key_first($lapas);
    }

    // Drošībai: atļautas tikai lapas, kas ir izvēlnē, un fails tiešām eksistē
    if (array_key_exists($atslega, $lapas) && file_exists($lapas[$atslega])) {
        return [
            'parametrs' => $parametrs,
            'atslega' => $atslega,
            'fails' => $lapas[$atslega],
        ];
    }
    return null;
}


// Izvada izvēlnes punktus (<li>) visiem failiem mapē.
// $parametrs ir GET parametra nosaukums saitēs: "page" vai "raksts".
function izvelne($mape, $parametrs)
{
    $aktiva = pieprasita_lapa();

    foreach (lapu_saraksts($mape) as $atslega => $fails) {
        $saite = 'index.php?' . $parametrs . '=' . urlencode($atslega);
        $nosaukums = htmlspecialchars(izvelnes_nosaukums($atslega));

        if ($aktiva !== null && $aktiva['parametrs'] === $parametrs && $aktiva['atslega'] === $atslega) {
            echo '<li><a href="' . $saite . '" class="active" aria-current="page">' . $nosaukums . '</a></li>' . "\n";
        } else {
            echo '<li><a href="' . $saite . '">' . $nosaukums . '</a></li>' . "\n";
        }
    }
}


// Galvenā izvēlne: lapas no mapes saturs/
function galvena_izvelne()
{
    global $satura_mape;
    izvelne($satura_mape, 'page');
}


// Papildu izvēlne: raksti no mapes raksti/ (izmanto veidne t2.php)
function papildu_izvelne()
{
    global $rakstu_mape;
    izvelne($rakstu_mape, 'raksts');
}


// Ievieto pieprasītās lapas saturu veidnē
function saturs()
{
    $lapa = pieprasita_lapa();

    if ($lapa !== null) {
        include($lapa['fails']);
    } else {
        echo '<h1>Kļūda</h1>';
        echo '<p>Lapa netika atrasta. Izvēlies sadaļu izvēlnē vai atgriezies <a href="index.php">sākumlapā</a>.</p>';
    }
}


// Lapas virsraksts pārlūka cilnei (<title>)
function lapas_virsraksts()
{
    global $vietnes_nosaukums;
    $lapa = pieprasita_lapa();

    if ($lapa !== null) {
        $virsraksts = izvelnes_nosaukums($lapa['atslega']);
    } else {
        $virsraksts = 'Lapa nav atrasta';
    }
    echo htmlspecialchars($virsraksts . ' | ' . $vietnes_nosaukums);
}


// Saites kājenē: visas galvenās izvēlnes lapas vienā rindā
function kajenes_saites()
{
    global $satura_mape;
    $saites = [];
    foreach (lapu_saraksts($satura_mape) as $atslega => $fails) {
        $saites[] = '<a href="index.php?page=' . urlencode($atslega) . '">' . htmlspecialchars(izvelnes_nosaukums($atslega)) . '</a>';
    }
    echo implode(' · ', $saites);
}
?>
