<?php
// ==========================================================
// Tatami Kauss: vietnes ieejas punkts (LD 6)
// ==========================================================
include('db.php');          // savienojums ar datubāzi ($pdo)
include('funkcijas.php');   // lietotāju funkcijas
include('config.php');      // konfigurācija ($veidne)
include($veidne);           // aktīvā veidne

// Aizver datubāzes savienojumu, kad lapa ir izveidota
$pdo = null;
?>
