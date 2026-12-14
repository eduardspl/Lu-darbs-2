<?php
// ===== Mainīgie (2.–6. uzdevums) =====
$vards = "Eduards";
$uzvards = "Plostnieks";
$programma = "E-bizness vadība";
$kurss = "trešā";
$pilseta = "Rīgā";
$hobijs = "džudo un Brazīlijas džiu-džitsu";

$a = 7;
$b = 3;
$c = $a + $b;

$programmas_nosaukums = "E-bizness vadības";

// ===== 7. Indeksēts masīvs: hobiji =====
$hobiji = ["džudo", "Brazīlijas džiu-džitsu", "spēka treniņi"];

// ===== 8. Indeksēts masīvs: augļi (ko apēst pirms turnīra) =====
$augli = ["ābols", "banāns", "bumbieris"];

// ===== 9. Indeksēts masīvs: turnīra dalībnieki =====
$dalibnieki = ["Jānis", "Anna", "Mārtiņš"];

// ===== 10. Asociatīvs masīvs: produkts => cena =====
$cenas = [
    "Džudo kimono" => 65.00,
    "Josta" => 8.50,
    "Mutes aizsargs" => 12.00,
];

// ===== 11. Daudzdimensionāls masīvs: kluba veikala produkti =====
$produkti = [
    ["nosaukums" => "Džudo kimono", "disciplina" => "Džudo", "cena" => 65.00],
    ["nosaukums" => "BJJ kimono", "disciplina" => "BJJ", "cena" => 89.00],
    ["nosaukums" => "Rashguard krekls", "disciplina" => "BJJ", "cena" => 35.00],
    ["nosaukums" => "Josta", "disciplina" => "Džudo / BJJ", "cena" => 8.50],
    ["nosaukums" => "Mutes aizsargs", "disciplina" => "Džudo / BJJ", "cena" => 12.00],
];
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PHP pamati: mainīgie, masīvi un cikli Tatami Kauss vietnē.">
    <title>PHP pamati | Tatami Kauss</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Galvene: vienāda visās lapās -->
    <header class="site-header">
        <div class="header-inner">
            <a href="index.html" class="brand">
                <img src="img/logo.svg" alt="Tatami Kauss logotips" width="56" height="56">
                <span class="brand-text">
                    <span class="brand-name">Tatami Kauss</span>
                    <span class="brand-tagline">Džudo un džiu-džitsu turnīri Latvijā</span>
                </span>
            </a>
            <nav class="main-nav" aria-label="Galvenā navigācija">
                <ul>
                    <li><a href="index.html">Sākums</a></li>
                    <li><a href="turniri.html">Turnīri</a></li>
                    <li><a href="noteikumi.html">Noteikumi</a></li>
                    <li><a href="sagatavosanas.html">Sagatavošanās</a></li>
                    <li><a href="par-mums.html">Par mums</a></li>
                    <li><a href="php-pamati.php" class="active" aria-current="page">PHP pamati</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="content">
        <h1>PHP pamati: mainīgie, masīvi, cikli</h1>
        <p class="lead">Laboratorijas darbs Nr.2. Visu šīs lapas saturu ģenerē PHP, izmantojot mainīgos, masīvus un ciklus.</p>

        <section class="uzdevums">
            <h2>1. Pirmais PHP teksts</h2>
            <p><?php echo "Sveiki, pasaule!"; ?></p>
        </section>

        <section class="uzdevums">
            <h2>2. Par autoru</h2>
            <p><?php echo "Mani sauc " . $vards . " " . $uzvards . " un es studēju “" . $programma . "” programmā."; ?></p>
        </section>

        <section class="uzdevums">
            <h2>3. Kurss</h2>
            <p><?php echo "Esmu " . $kurss . " kursa students."; ?></p>
        </section>

        <section class="uzdevums">
            <h2>4. Pilsēta un hobijs</h2>
            <p><?php echo "Es dzīvoju " . $pilseta . " un mani interesē " . $hobijs . "."; ?></p>
        </section>

        <section class="uzdevums">
            <h2>5. Saskaitīšana</h2>
            <p><?php echo $a . " + " . $b . " = " . $c; ?></p>
        </section>

        <section class="uzdevums">
            <h2>6. Teksts divās rindās ar vienu echo</h2>
            <p><?php echo "Sveiki, " . $programmas_nosaukums . " studenti!<br>Laipni lūgti PHP pasaulē."; ?></p>
        </section>

        <section class="uzdevums">
            <h2>7. Mani hobiji (indeksēts masīvs)</h2>
            <?php
            for ($i = 0; $i < count($hobiji); $i++) {
                echo "<p>Mans hobijs ir: " . $hobiji[$i] . "</p>";
            }
            ?>
        </section>

        <section class="uzdevums">
            <h2>8. Ko apēst pirms cīņas (otrais masīva elements)</h2>
            <p><?php echo $augli[1]; ?></p>
        </section>

        <section class="uzdevums">
            <h2>9. Sveicam turnīra dalībniekus (foreach)</h2>
            <?php
            foreach ($dalibnieki as $dalibnieks) {
                echo "<p>Sveiki, " . $dalibnieks . "!</p>";
            }
            ?>
        </section>

        <section class="uzdevums">
            <h2>10. Ekipējuma cenas (asociatīvs masīvs)</h2>
            <?php
            foreach ($cenas as $produkts => $cena) {
                echo "<p>" . $produkts . " maksā " . number_format($cena, 2) . " EUR</p>";
            }
            ?>
        </section>

        <section class="uzdevums">
            <h2>11. Kluba veikals (daudzdimensionāls masīvs)</h2>
            <div class="table-wrap">
                <table>
                    <caption>Produkti un cenas</caption>
                    <thead>
                        <tr>
                            <th scope="col">Produkts</th>
                            <th scope="col">Disciplīna</th>
                            <th scope="col">Cena (EUR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produkti as $produkts) { ?>
                            <tr>
                                <td><?php echo $produkts["nosaukums"]; ?></td>
                                <td><?php echo $produkts["disciplina"]; ?></td>
                                <td><?php echo number_format($produkts["cena"], 2); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Kājene: studenta dati, vienāda visās lapās -->
    <footer class="site-footer">
        <p class="student"><?php echo $vards . " " . $uzvards; ?> · Studenta apliecības nr.: ep24054</p>
        <p>Satura pārvaldes sistēmas, laboratorijas darbs · Tatami Kauss ir izdomāts mācību projekts.</p>
        <p><a href="index.html">Sākums</a> · <a href="turniri.html">Turnīri</a> · <a href="noteikumi.html">Noteikumi</a> · <a href="sagatavosanas.html">Sagatavošanās</a> · <a href="par-mums.html">Par mums</a> · <a href="php-pamati.php">PHP pamati</a></p>
    </footer>
</body>
</html>
