<?php
// ==========================================================
// Tatami Kauss: PHP lietotāju funkcijas (LD 7)
// Navigācija un saturs tiek ielādēti no MySQL datubāzes,
// izsaucot GLABĀJAMĀS PROCEDŪRAS (CALL ...), nevis rakstot SELECT PHP kodā.
// Procedūras: sql/procedures.sql
// ==========================================================


// Izsauc glabājamo procedūru un atgriež visas rezultāta rindas masīvā.
//   $nosaukums  - procedūras nosaukums (tikai no šī faila, nekad no lietotāja)
//   $parametri  - procedūras IN parametri, piem. [3]
// Piemērs: izsaukt_proceduru('getKategorija', [3])  ->  CALL getKategorija(?)
function izsaukt_proceduru($nosaukums, $parametri = [])
{
    global $pdo;

    // Tik daudz jautājumzīmju, cik parametru: CALL getKategorija(?)
    $vietas = implode(', ', array_fill(0, count($parametri), '?'));
    $stmt = $pdo->prepare('CALL ' . $nosaukums . '(' . $vietas . ')');

    // Parametri tiek nodoti atsevišķi (prepared statement), tāpēc SQL injekcija nav iespējama
    $stmt->execute($parametri);

    $rindas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Aizver kursora rezultātu kopu pēc CALL, lai varētu izpildīt nākamo vaicājumu
    $stmt->closeCursor();

    return $rindas;
}


// Atgriež sākumlapas kategorijas ID: CALL getSakumaKategorija()
function sakuma_kategorijas_id()
{
    $rindas = izsaukt_proceduru('getSakumaKategorija');
    return isset($rindas[0]) ? (int)$rindas[0]['id'] : 0;
}


// Vai atvērta vietnes karte (index.php?karte=1)?
function ir_vietnes_karte()
{
    return isset($_GET['karte']);
}


// Nosaka, kura kategorija pieprasīta ar GET parametru page (piem. index.php?page=3).
// Ja parametra nav, atgriež sākumlapas ID. Ja parametrs nav derīgs skaitlis, atgriež false.
// Vietnes kartē neviena kategorija nav aktīva (null).
function aktiva_kategorija_id()
{
    if (ir_vietnes_karte()) {
        return null;
    }
    if (!isset($_GET['page'])) {
        return sakuma_kategorijas_id();
    }

    // Pārvērš GET parametru par veselu skaitli (citādi false)
    $kategorijas_id = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

    if ($kategorijas_id === false || $kategorijas_id === null || $kategorijas_id <= 0) {
        return false;
    }
    return $kategorijas_id;
}


// Izvada navigācijas elementus (<li>): CALL getNavigacija('galvena' / 'papildu')
function navigacija($veids)
{
    $kategorijas = izsaukt_proceduru('getNavigacija', [$veids]);

    if (!empty($kategorijas)) {
        $aktiva = aktiva_kategorija_id();

        foreach ($kategorijas as $rinda) {
            $saite = 'index.php?page=' . (int)$rinda['id'];
            $nosaukums = htmlspecialchars($rinda['nosaukums'], ENT_QUOTES, 'UTF-8');

            if ((int)$rinda['id'] === $aktiva) {
                echo '<li><a href="' . $saite . '" class="active" aria-current="page">' . $nosaukums . '</a></li>' . "\n";
            } else {
                echo '<li><a href="' . $saite . '">' . $nosaukums . '</a></li>' . "\n";
            }
        }
    } else {
        echo '<li>Nav pieejamu kategoriju</li>';
    }
}


// Galvenā izvēlne (veidnēs t1 un t2)
function galvena_izvelne()
{
    navigacija('galvena');
}


// Papildu izvēlne ar rakstiem (veidnē t2)
function papildu_izvelne()
{
    navigacija('papildu');
}


// Datumu no datubāzes (2027-01-24) pārvērš latviskā formā: "24. janvāris"
function datums_teksta($datums)
{
    $menesi = ['janvāris', 'februāris', 'marts', 'aprīlis', 'maijs', 'jūnijs',
               'jūlijs', 'augusts', 'septembris', 'oktobris', 'novembris', 'decembris'];
    $laiks = strtotime($datums);
    return date('j', $laiks) . '. ' . $menesi[date('n', $laiks) - 1];
}


// Turnīru tabula: CALL getTurniriByKategorija(id)
function turniru_tabula($kategorijas_id)
{
    $turniri = izsaukt_proceduru('getTurniriByKategorija', [$kategorijas_id]);

    if (empty($turniri)) {
        return; // šai lapai turnīru nav
    }

    echo '<section>';
    echo '<h2>Gaidāmās sacensības</h2>';
    echo '<div class="table-wrap"><table>';
    echo '<caption>Turnīri no datubāzes, sakārtoti pēc datuma</caption>';
    echo '<thead><tr>';
    echo '<th scope="col">Datums</th><th scope="col">Turnīrs</th><th scope="col">Disciplīna</th>';
    echo '<th scope="col">Pilsēta</th><th scope="col">Vecuma grupas</th><th scope="col">Pieteikšanās līdz</th>';
    if (ir_admins()) {
        echo '<th scope="col">Darbības</th>';
    }
    echo '</tr></thead><tbody>';

    foreach ($turniri as $t) {
        echo '<tr>';
        echo '<td>' . date('d.m.Y.', strtotime($t['datums'])) . '</td>';
        echo '<td>' . htmlspecialchars($t['nosaukums'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td><span class="tag tag-' . ($t['veids'] === 'bjj' ? 'bjj' : 'judo') . '">'
            . htmlspecialchars($t['disciplina'], ENT_QUOTES, 'UTF-8') . '</span></td>';
        echo '<td>' . htmlspecialchars($t['pilseta'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($t['vecuma_grupas'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . date('d.m.Y.', strtotime($t['pieteiksanas_lidz'])) . '</td>';
        if (ir_admins()) {
            echo '<td><a href="admin_turnirs.php?id=' . (int)$t['id'] . '">✎ Rediģēt</a></td>';
        }
        echo '</tr>';
    }

    echo '</tbody></table></div>';
    if (ir_admins()) {
        echo '<p class="admin-riki"><a href="admin_turnirs.php">+ Pievienot turnīru</a></p>';
    }
    echo '</section>';
}


// Tuvākie turnīri sākumlapā: CALL getTuvakieTurniri(skaits)
function tuvakie_turniri($skaits)
{
    $turniri = izsaukt_proceduru('getTuvakieTurniri', [$skaits]);

    echo '<section>';
    echo '<h2>Tuvākie turnīri</h2>';

    if (!empty($turniri)) {
        echo '<ol class="upcoming">';
        foreach ($turniri as $t) {
            echo '<li><strong>' . datums_teksta($t['datums']) . '</strong> — '
                . htmlspecialchars($t['nosaukums'], ENT_QUOTES, 'UTF-8') . ', '
                . htmlspecialchars($t['disciplina'], ENT_QUOTES, 'UTF-8')
                . ' (' . htmlspecialchars($t['pilseta'], ENT_QUOTES, 'UTF-8') . ')</li>';
        }
        echo '</ol>';
        echo '<p>Pilns saraksts un pieteikšanās termiņi ir <a href="index.php?page=' . (int)$turniri[0]['kategorija_id'] . '">turnīru kalendārā</a>.</p>';
    } else {
        echo '<p>Tuvākajā laikā turnīri nav plānoti.</p>';
    }

    echo '</section>';
}


// Viena ieraksta (lapas sadaļas) izvadīšana HTML formā
function ieraksts($ieraksts)
{
    $virsraksts = htmlspecialchars($ieraksts['virsraksts'], ENT_QUOTES, 'UTF-8');
    $ir_attels = !empty($ieraksts['attels']);

    // id="ieraksts-5" ļauj saitēm atvērt konkrētu sadaļu (piem. no vietnes kartes)
    $enkurs = 'ieraksts-' . (int)$ieraksts['id'];

    // Ja ierakstam ir attēls, sadaļa ir divās kolonnās: teksts + attēls
    if ($ir_attels) {
        echo '<section id="' . $enkurs . '" class="two-col"><div>';
    } else {
        echo '<section id="' . $enkurs . '">';
    }

    echo '<h2>' . $virsraksts . '</h2>';

    // Rediģēšanas saite redzama TIKAI pieslēgtam administratoram
    if (ir_admins()) {
        echo '<p class="admin-riki"><a href="admin_ieraksts.php?id=' . (int)$ieraksts['id'] . '">✎ Rediģēt sadaļu</a></p>';
    }

    // Saturs datubāzē glabājas kā HTML (to ievada administrators), tāpēc to izvada bez pārveidošanas
    echo $ieraksts['saturs'];

    // Saite sadaļas beigās (ja ir)
    if (!empty($ieraksts['saite'])) {
        echo '<p><a href="' . htmlspecialchars($ieraksts['saite'], ENT_QUOTES, 'UTF-8') . '">'
            . htmlspecialchars($ieraksts['saites_teksts'] ?? 'Lasīt vairāk', ENT_QUOTES, 'UTF-8') . '</a></p>';
    }

    if ($ir_attels) {
        echo '</div>';
        echo '<figure class="figure figure-small">';
        echo '<img src="' . htmlspecialchars($ieraksts['attels'], ENT_QUOTES, 'UTF-8') . '" alt="'
            . htmlspecialchars($ieraksts['attela_alt'] ?? '', ENT_QUOTES, 'UTF-8') . '" width="240">';
        if (!empty($ieraksts['attela_paraksts'])) {
            echo '<figcaption>' . htmlspecialchars($ieraksts['attela_paraksts'], ENT_QUOTES, 'UTF-8') . '</figcaption>';
        }
        echo '</figure>';
    }

    echo '</section>';
}


// Vietnes karte: visi navigācijas elementi un ar tiem saistītais saturs
// vienā sarakstā: CALL getNavigacijaArSaturu()
function vietnes_karte()
{
    $rindas = izsaukt_proceduru('getNavigacijaArSaturu');

    echo '<h1>Vietnes karte</h1>';
    echo '<p class="lead">Visas vietnes lapas un to sadaļas. Saraksts tiek iegūts ar vienu glabājamās procedūras izsaukumu <code>CALL getNavigacijaArSaturu()</code>.</p>';

    $virsraksti = ['galvena' => 'Galvenā izvēlne', 'papildu' => 'Raksti'];
    $izvelne = null;
    $kategorija = null;

    foreach ($rindas as $r) {
        // Jauna izvēlne (galvenā / raksti)
        if ($r['izvelne'] !== $izvelne) {
            if ($kategorija !== null) {
                echo '</ul></li></ul></section>';
                $kategorija = null;
            }
            $izvelne = $r['izvelne'];
            echo '<section><h2>' . $virsraksti[$izvelne] . '</h2><ul>';
        }
        // Jauns izvēlnes punkts
        if ($r['kategorijas_id'] !== $kategorija) {
            if ($kategorija !== null) {
                echo '</ul></li>';
            }
            $kategorija = $r['kategorijas_id'];
            echo '<li><a href="index.php?page=' . (int)$kategorija . '"><strong>'
                . htmlspecialchars($r['izvelnes_punkts'], ENT_QUOTES, 'UTF-8') . '</strong></a><ul>';
        }
        // Sadaļa (ja kategorijai ir saturs)
        if ($r['ieraksta_id'] !== null) {
            echo '<li><a href="index.php?page=' . (int)$kategorija . '#ieraksts-' . (int)$r['ieraksta_id'] . '">'
                . htmlspecialchars($r['sadala'], ENT_QUOTES, 'UTF-8') . '</a></li>';
        }
    }
    if ($kategorija !== null) {
        echo '</ul></li></ul></section>';
    }
}


// Lapas satura attēlošana atbilstoši izvēlētajai kategorijai (glabājamās procedūras)
function content()
{
    // Paziņojums pēc pieslēgšanās vai saglabāšanas (ja ir)
    paradit_zinojumu();

    try {
        if (ir_vietnes_karte()) {
            vietnes_karte();
            return;
        }

        // 1. Saņem kategorijas ID no URL parametra $_GET['page']
        $kategorijas_id = aktiva_kategorija_id();

        if ($kategorijas_id === false) {
            echo '<h1>Kļūda</h1><p>Nederīgs kategorijas ID. Izvēlies sadaļu izvēlnē.</p>';
            return;
        }

        // 2. Kategorijas dati: CALL getKategorija(id)
        $kategorija = izsaukt_proceduru('getKategorija', [$kategorijas_id]);

        if (empty($kategorija)) {
            echo '<h1>Kļūda</h1><p>Izvēlētā kategorija nav atrasta. Atgriezies <a href="index.php">sākumlapā</a>.</p>';
            return;
        }
        $kategorija = $kategorija[0];

        // 3. Lapas virsraksts un ievads
        echo '<h1>' . htmlspecialchars($kategorija['virsraksts'], ENT_QUOTES, 'UTF-8') . '</h1>';
        if (!empty($kategorija['apraksts'])) {
            echo '<p class="lead">' . $kategorija['apraksts'] . '</p>';
        }

        // Administratora rīki šai lapai (neautorizētam lietotājam netiek rādīti)
        if (ir_admins()) {
            echo '<p class="admin-riki admin-riki-lapa">'
                . '<a href="admin_kategorija.php?id=' . (int)$kategorija['id'] . '">✎ Rediģēt lapu</a>'
                . '<a href="admin_ieraksts.php?kategorija_id=' . (int)$kategorija['id'] . '">+ Pievienot sadaļu</a>'
                . '<a href="admin.php">Visa satura pārvaldība</a>'
                . '</p>';
        }

        // 4. Ja kategorijai piesaistīti turnīri, parāda turnīru tabulu
        turniru_tabula($kategorijas_id);

        // 5. Ar kategoriju saistītais saturs: CALL getIerakstiByKategorija(id)
        $ieraksti = izsaukt_proceduru('getIerakstiByKategorija', [$kategorijas_id]);

        if (!empty($ieraksti)) {
            foreach ($ieraksti as $rinda) {
                ieraksts($rinda);
            }
        } else {
            echo '<p>Šai sadaļai vēl nav pievienota satura.</p>';
        }

        // 6. Sākumlapā papildus parāda tuvākos turnīrus
        if ((int)$kategorija['id'] === sakuma_kategorijas_id()) {
            tuvakie_turniri(3);
        }
    } catch (PDOException $e) {
        // Lietotājam parāda drošu kļūdas paziņojumu (bez tehniskām detaļām)
        echo '<p>Kļūda datu nolasīšanā. Pārbaudi, vai datubāzē ir izveidotas procedūras (sql/procedures.sql).</p>';
    }
}


// Lapas virsraksts pārlūka cilnei (<title>): CALL getKategorija(id)
function lapas_virsraksts()
{
    global $vietnes_nosaukums;

    $virsraksts = 'Lapa nav atrasta';

    if (ir_vietnes_karte()) {
        $virsraksts = 'Vietnes karte';
    } else {
        $kategorijas_id = aktiva_kategorija_id();
        if ($kategorijas_id !== false) {
            $kategorija = izsaukt_proceduru('getKategorija', [$kategorijas_id]);
            if (!empty($kategorija)) {
                $virsraksts = $kategorija[0]['nosaukums'];
            }
        }
    }
    echo htmlspecialchars($virsraksts . ' | ' . $vietnes_nosaukums, ENT_QUOTES, 'UTF-8');
}


// Saites kājenē: CALL getNavigacija('galvena') + vietnes karte
function kajenes_saites()
{
    $saites = [];
    foreach (izsaukt_proceduru('getNavigacija', ['galvena']) as $rinda) {
        $saites[] = '<a href="index.php?page=' . (int)$rinda['id'] . '">'
            . htmlspecialchars($rinda['nosaukums'], ENT_QUOTES, 'UTF-8') . '</a>';
    }
    $saites[] = '<a href="index.php?karte=1">Vietnes karte</a>';
    echo implode(' · ', $saites);
}


// Pieslēgšanās josla kājenē: kas pieslēdzies un saites uz administrēšanu
// (neautorizētam lietotājam tikai saite uz pieslēgšanos)
function lietotaja_josla()
{
    if (ir_admins()) {
        echo 'Pieslēdzies: <strong>' . e($_SESSION['username']) . '</strong> (administrators) · '
            . '<a href="admin.php">Satura pārvaldība</a> · <a href="logout.php">Iziet</a>';
    } elseif (ir_pieslegts()) {
        echo 'Pieslēdzies: <strong>' . e($_SESSION['username']) . '</strong> · <a href="logout.php">Iziet</a>';
    } else {
        echo '<a href="login.php">Administratora pieslēgšanās</a>';
    }
}


// Datubāzes savienojuma paziņojums (no db.php)
function db_statuss()
{
    global $db_zinojums;
    echo htmlspecialchars($db_zinojums, ENT_QUOTES, 'UTF-8');
}
?>
