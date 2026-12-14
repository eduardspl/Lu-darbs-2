<?php
// ==========================================================
// Tatami Kauss: PHP lietotāju funkcijas (LD 6.1)
// Navigācija un saturs tiek nolasīti no MySQL datubāzes
// (tabulas kategorijas, ieraksti, turniri), izmantojot PDO.
// ==========================================================


// Atgriež sākumlapas kategorijas ID: pirmā kategorija galvenajā izvēlnē.
function sakuma_kategorijas_id()
{
    global $pdo;
    $sql = "SELECT id FROM kategorijas WHERE izvelne = 'galvena' ORDER BY seciba LIMIT 1";
    $rezultats = $pdo->query($sql);
    return (int)$rezultats->fetchColumn();
}


// Nosaka, kura kategorija pieprasīta ar GET parametru page (piem. index.php?page=3).
// Ja parametra nav, atgriež sākumlapas ID. Ja parametrs nav derīgs skaitlis, atgriež false.
function aktiva_kategorija_id()
{
    if (!isset($_GET['page'])) {
        return sakuma_kategorijas_id();
    }

    // Pārvērš GET parametru par veselu skaitli (citādi false)
    $kategorijas_id = filter_var($_GET['page'], FILTER_VALIDATE_INT);

    if ($kategorijas_id === false || $kategorijas_id <= 0) {
        return false;
    }
    return $kategorijas_id;
}


// Izvada izvēlnes punktus (<li>) no tabulas kategorijas.
// $veids: 'galvena' (augšējā izvēlne) vai 'papildu' (raksti labajā kolonnā).
function izvelne($veids)
{
    global $pdo;

    // SQL vaicājums: kategoriju ID un nosaukumi izvēlnes secībā
    $stmt = $pdo->prepare("SELECT id, nosaukums FROM kategorijas WHERE izvelne = ? ORDER BY seciba");
    $stmt->execute([$veids]);

    if ($stmt->rowCount() > 0) {
        $aktiva = aktiva_kategorija_id();

        // Nolasa katru ierakstu un izvada saiti
        while ($rinda = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $saite = 'index.php?page=' . (int)$rinda['id'];
            $nosaukums = htmlspecialchars($rinda['nosaukums'], ENT_QUOTES, 'UTF-8');

            if ((int)$rinda['id'] === $aktiva) {
                echo '<li><a href="' . $saite . '" class="active" aria-current="page">' . $nosaukums . '</a></li>' . "\n";
            } else {
                echo '<li><a href="' . $saite . '">' . $nosaukums . '</a></li>' . "\n";
            }
        }
    } else {
        echo '<li>Nav pieejamu sadaļu</li>';
    }
    $stmt->closeCursor();
}


// Galvenā izvēlne (veidnēs t1 un t2)
function galvena_izvelne()
{
    izvelne('galvena');
}


// Papildu izvēlne ar rakstiem (veidnē t2)
function papildu_izvelne()
{
    izvelne('papildu');
}


// Datumu no datubāzes (2027-01-24) pārvērš latviskā formā: "24. janvāris"
function datums_teksta($datums)
{
    $menesi = ['janvāris', 'februāris', 'marts', 'aprīlis', 'maijs', 'jūnijs',
               'jūlijs', 'augusts', 'septembris', 'oktobris', 'novembris', 'decembris'];
    $laiks = strtotime($datums);
    return date('j', $laiks) . '. ' . $menesi[date('n', $laiks) - 1];
}


// Turnīru tabula no tabulas turniri (rāda lapā, kurai piesaistīti turnīri)
function turniru_tabula($kategorijas_id)
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT id, datums, nosaukums, veids, disciplina, pilseta, vecuma_grupas, pieteiksanas_lidz
         FROM turniri
         WHERE kategorija_id = ?
         ORDER BY datums"
    );
    $stmt->execute([$kategorijas_id]);

    if ($stmt->rowCount() === 0) {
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

    while ($t = $stmt->fetch(PDO::FETCH_ASSOC)) {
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
    $stmt->closeCursor();
}


// Tuvākie turnīri sākumlapā: nākamie $skaits turnīri no šodienas
function tuvakie_turniri($skaits)
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT t.datums, t.nosaukums, t.disciplina, t.pilseta, t.kategorija_id
         FROM turniri t
         WHERE t.datums >= CURDATE()
         ORDER BY t.datums
         LIMIT ?"
    );
    $stmt->bindValue(1, $skaits, PDO::PARAM_INT);
    $stmt->execute();

    echo '<section>';
    echo '<h2>Tuvākie turnīri</h2>';

    if ($stmt->rowCount() > 0) {
        $kalendara_id = null;
        echo '<ol class="upcoming">';
        while ($t = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $kalendara_id = (int)$t['kategorija_id'];
            echo '<li><strong>' . datums_teksta($t['datums']) . '</strong> — '
                . htmlspecialchars($t['nosaukums'], ENT_QUOTES, 'UTF-8') . ', '
                . htmlspecialchars($t['disciplina'], ENT_QUOTES, 'UTF-8')
                . ' (' . htmlspecialchars($t['pilseta'], ENT_QUOTES, 'UTF-8') . ')</li>';
        }
        echo '</ol>';
        echo '<p>Pilns saraksts un pieteikšanās termiņi ir <a href="index.php?page=' . $kalendara_id . '">turnīru kalendārā</a>.</p>';
    } else {
        echo '<p>Tuvākajā laikā turnīri nav plānoti.</p>';
    }

    echo '</section>';
    $stmt->closeCursor();
}


// Viena ieraksta (lapas sadaļas) izvadīšana HTML formā
function ieraksts($ieraksts)
{
    $virsraksts = htmlspecialchars($ieraksts['virsraksts'], ENT_QUOTES, 'UTF-8');
    $ir_attels = !empty($ieraksts['attels']);

    // id="ieraksts-5" ļauj saitēm atvērt konkrētu sadaļu (piem. no administrēšanas)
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

    // Saturs datubāzē glabājas kā HTML (to ievada vietnes autors), tāpēc to izvada bez pārveidošanas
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


// Lapas satura attēlošana no datubāzes atbilstoši izvēlētajai kategorijai
function content()
{
    // Izmanto globālo PDO savienojumu no db.php
    global $pdo;

    // Paziņojums pēc pieslēgšanās vai saglabāšanas (ja ir)
    paradit_zinojumu();

    try {
        // 1. Saņem kategorijas ID no URL parametra $_GET['page']
        $kategorijas_id = aktiva_kategorija_id();

        if ($kategorijas_id === false) {
            echo '<h1>Kļūda</h1><p>Norādīta nederīga kategorija. Izvēlies sadaļu izvēlnē.</p>';
            return;
        }

        // 2. Nolasa kategorijas virsrakstu un aprakstu (prepared statement pret SQL injekcijām)
        $stmt_kat = $pdo->prepare("SELECT id, virsraksts, apraksts FROM kategorijas WHERE id = ?");
        $stmt_kat->execute([$kategorijas_id]);
        $kategorija = $stmt_kat->fetch(PDO::FETCH_ASSOC);
        $stmt_kat->closeCursor();

        if (!$kategorija) {
            echo '<h1>Kļūda</h1><p>Izvēlētā kategorija nav atrasta. Atgriezies <a href="index.php">sākumlapā</a>.</p>';
            return;
        }

        // 3. Izvada lapas virsrakstu un ievadu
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

        // 5. Nolasa visus šīs kategorijas ierakstus un izvada tos
        $stmt_ier = $pdo->prepare(
            "SELECT id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts
             FROM ieraksti
             WHERE kategorija_id = ?
             ORDER BY seciba"
        );
        $stmt_ier->execute([$kategorijas_id]);

        if ($stmt_ier->rowCount() > 0) {
            while ($rinda = $stmt_ier->fetch(PDO::FETCH_ASSOC)) {
                ieraksts($rinda);
            }
        } else {
            echo '<p>Šai sadaļai vēl nav pievienota satura.</p>';
        }
        $stmt_ier->closeCursor();

        // 6. Sākumlapā papildus parāda tuvākos turnīrus
        if ((int)$kategorija['id'] === sakuma_kategorijas_id()) {
            tuvakie_turniri(3);
        }
    } catch (PDOException $e) {
        // Lietotājam parāda drošu kļūdas paziņojumu (bez tehniskām detaļām)
        echo '<p>Kļūda datu nolasīšanā. Lūdzu, mēģini vēlreiz.</p>';
    }
}


// Lapas virsraksts pārlūka cilnei (<title>): kategorijas nosaukums no datubāzes
function lapas_virsraksts()
{
    global $pdo, $vietnes_nosaukums;

    $virsraksts = 'Lapa nav atrasta';
    $kategorijas_id = aktiva_kategorija_id();

    if ($kategorijas_id !== false) {
        $stmt = $pdo->prepare("SELECT nosaukums FROM kategorijas WHERE id = ?");
        $stmt->execute([$kategorijas_id]);
        $nosaukums = $stmt->fetchColumn();
        if ($nosaukums !== false) {
            $virsraksts = $nosaukums;
        }
        $stmt->closeCursor();
    }
    echo htmlspecialchars($virsraksts . ' | ' . $vietnes_nosaukums, ENT_QUOTES, 'UTF-8');
}


// Saites kājenē: galvenās izvēlnes kategorijas vienā rindā
function kajenes_saites()
{
    global $pdo;
    $saites = [];
    $rezultats = $pdo->query("SELECT id, nosaukums FROM kategorijas WHERE izvelne = 'galvena' ORDER BY seciba");
    while ($rinda = $rezultats->fetch(PDO::FETCH_ASSOC)) {
        $saites[] = '<a href="index.php?page=' . (int)$rinda['id'] . '">'
            . htmlspecialchars($rinda['nosaukums'], ENT_QUOTES, 'UTF-8') . '</a>';
    }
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
