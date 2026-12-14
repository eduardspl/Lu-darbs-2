<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Džudo un džiu-džitsu turnīru kalendārs, noteikumi un padomi sacensību dalībniekiem Latvijā.">
    <title><?php lapas_virsraksts(); ?></title>
    <link rel="stylesheet" href="template/css/style.css">
</head>
<body>
    <!-- Veidne t1: klasiskā Tatami Kauss veidne ar vienu izvēlni galvenē -->
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="brand">
                <img src="template/img/logo.svg" alt="Tatami Kauss logotips" width="56" height="56">
                <span class="brand-text">
                    <span class="brand-name">Tatami Kauss</span>
                    <span class="brand-tagline">Džudo un džiu-džitsu turnīri Latvijā</span>
                </span>
            </a>
            <nav class="main-nav" aria-label="Galvenā navigācija">
                <ul>
                    <?php galvena_izvelne(); ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="content">
        <?php content(); ?>
    </main>

    <footer class="site-footer">
        <p class="student">Eduards Plostnieks · Studenta apliecības nr.: ep24054</p>
        <p>Satura pārvaldes sistēmas, laboratorijas darbs Nr. 6.1 · Veidne t1 · Tatami Kauss ir izdomāts mācību projekts.</p>
        <p><?php kajenes_saites(); ?></p>
        <p class="db-status"><?php db_statuss(); ?></p>
        <p class="lietotajs"><?php lietotaja_josla(); ?></p>
    </footer>
</body>
</html>
