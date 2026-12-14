<?php
// ==========================================================
// Savienojums ar MySQL datubāzi (PDO)
// ==========================================================

// Datubāzes pieslēguma parametri (XAMPP noklusējums)
$host = 'localhost';       // datubāzes servera adrese
$user = 'root';            // MySQL lietotājvārds
$password = '';            // parole (XAMPP pēc noklusējuma tukša)
$db = 'tatami_kauss';      // datubāzes nosaukums

try {
    // Izveido PDO objektu: savienojums ar MySQL/MariaDB datubāzi,
    // rakstzīmju kodējums utf8mb4 (lai latviešu burti saglabājas pareizi).
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $password);

    // Kļūdu gadījumā PDO izmetīs izņēmumu (Exception), ko var noķert ar catch.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Paziņojums par veiksmīgu savienojumu (tiek parādīts vietnes kājenē)
    $db_zinojums = 'Savienojums ar datubāzi “' . $db . '” izveidots veiksmīgi.';
} catch (PDOException $e) {
    // Ja savienojumu neizdevās izveidot, pārtrauc programmu ar kļūdas paziņojumu.
    die('<p>Kļūda: neizdevās pieslēgties datubāzei “' . $db . '”. Pārbaudi, vai XAMPP ir palaists MySQL un vai datubāze ir importēta (sql/database.sql).</p>');
}
?>
