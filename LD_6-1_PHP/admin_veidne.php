<?php
// ==========================================================
// Administrēšanas lapu kopīgais izkārtojums (LD 6.1)
// ==========================================================


// Lapas augšdaļa: <head>, josla ar izvēlni un virsraksts
function admin_galva($virsraksts)
{
    ?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($virsraksts); ?> | Tatami Kauss administrēšana</title>
    <link rel="stylesheet" href="template/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <a href="admin.php" class="admin-brand">
            <img src="template/img/logo.svg" alt="" width="36" height="36">
            <span>Tatami Kauss · Administrēšana</span>
        </a>
        <nav class="admin-nav" aria-label="Administrēšanas izvēlne">
            <a href="admin.php">Saturs</a>
            <a href="index.php">Skatīt vietni</a>
            <span class="admin-user">Pieslēdzies: <strong><?php echo e($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="admin-logout">Iziet</a>
        </nav>
    </header>
    <main class="admin-main">
        <h1><?php echo e($virsraksts); ?></h1>
        <?php paradit_zinojumu(); ?>
    <?php
}


// Lapas apakšdaļa
function admin_kaja()
{
    ?>
    </main>
    <footer class="admin-footer">
        <p>Satura pārvaldes sistēmas, laboratorijas darbs Nr. 6.1 · Eduards Plostnieks</p>
    </footer>
</body>
</html>
    <?php
}


// Dzēšanas poga: maza POST forma ar CSRF kodu un apstiprinājuma jautājumu
function dzesanas_poga($tips, $id, $jautajums)
{
    ?>
    <form method="POST" action="admin_dzest.php" class="inline-form"
          onsubmit="return confirm('<?php echo e(addslashes($jautajums)); ?>');">
        <?php csrf_lauks(); ?>
        <input type="hidden" name="tips" value="<?php echo e($tips); ?>">
        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
        <button type="submit" class="poga-maza poga-dzest">Dzēst</button>
    </form>
    <?php
}


// Kļūdu saraksts formai
function paradit_kludas($kludas)
{
    if (!empty($kludas)) {
        echo '<div class="zinojums zinojums-kluda" role="alert"><p>Lūdzu, izlabo:</p><ul>';
        foreach ($kludas as $kluda) {
            echo '<li>' . e($kluda) . '</li>';
        }
        echo '</ul></div>';
    }
}


// Tukšu tekstu pārvērš par NULL (neobligātiem laukiem datubāzē)
function vai_null($teksts)
{
    $teksts = trim($teksts);
    return $teksts === '' ? null : $teksts;
}
?>
