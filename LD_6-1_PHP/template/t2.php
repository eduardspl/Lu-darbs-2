<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Džudo un džiu-džitsu turnīru kalendārs, noteikumi un raksti sacensību dalībniekiem Latvijā.">
    <title><?php lapas_virsraksts(); ?></title>
    <link rel="stylesheet" href="template/css/style2.css">
</head>
<body>
    <!-- Veidne t2: divas izvēlnes - augšējā joslā un labajā kolonnā -->
    <header class="t2-header">
        <a href="index.php" class="t2-brand">
            <img src="template/img/logo.svg" alt="Tatami Kauss logotips" width="48" height="48">
            <span>Tatami Kauss</span>
        </a>
        <nav class="t2-nav" aria-label="Galvenā navigācija">
            <ul>
                <?php galvena_izvelne(); ?>
            </ul>
        </nav>
    </header>

    <div class="t2-layout">
        <main class="t2-content">
            <?php content(); ?>
        </main>

        <aside class="t2-sidebar">
            <h2>Raksti</h2>
            <nav aria-label="Papildu izvēlne: raksti">
                <ul>
                    <?php papildu_izvelne(); ?>
                </ul>
            </nav>
        </aside>
    </div>

    <footer class="t2-footer">
        <p class="student">Eduards Plostnieks · Studenta apliecības nr.: ep24054</p>
        <p>Satura pārvaldes sistēmas, laboratorijas darbs Nr. 6.1 · Veidne t2 · Tatami Kauss ir izdomāts mācību projekts.</p>
        <p><?php kajenes_saites(); ?></p>
        <p class="db-status"><?php db_statuss(); ?></p>
        <p class="lietotajs"><?php lietotaja_josla(); ?></p>
    </footer>
</body>
</html>
