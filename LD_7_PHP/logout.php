<?php
// ==========================================================
// Iziešana no sistēmas: sesijas dzēšana (LD 6.1)
// ==========================================================
require_once 'auth.php';

// Notīra sesijas datus
$_SESSION = [];

// Izdzēš sesijas sīkdatni pārlūkā
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// Iznīcina sesiju serverī
session_destroy();

header('Location: login.php?iziets=1');
exit();
