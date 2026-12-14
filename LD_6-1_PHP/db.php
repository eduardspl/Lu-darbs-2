<?php
// ==========================================================
// Savienojums ar MySQL datubāzi (PDO)
// ==========================================================

// Datubāzes pieslēguma parametri (XAMPP noklusējums)
$host = 'localhost';       // datubāzes servera adrese
$db_user = 'root';         // MySQL lietotājvārds
$db_password = '';         // MySQL parole (XAMPP pēc noklusējuma tukša)
$db = 'tatami_kauss';      // datubāzes nosaukums

try {
    // Izveido PDO objektu: savienojums ar MySQL/MariaDB datubāzi,
    // rakstzīmju kodējums utf8mb4 (lai latviešu burti saglabājas pareizi).
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $db_user, $db_password);

    // Kļūdu gadījumā PDO izmetīs izņēmumu (Exception), ko var noķert ar catch.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Rezultātus pēc noklusējuma atgriež kā asociatīvu masīvu
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Paziņojums par veiksmīgu savienojumu (tiek parādīts vietnes kājenē)
    $db_zinojums = 'Savienojums ar datubāzi “' . $db . '” izveidots veiksmīgi.';
} catch (PDOException $e) {
    // Ja savienojumu neizdevās izveidot, pārtrauc programmu ar kļūdas paziņojumu.
    die('<p>Kļūda: neizdevās pieslēgties datubāzei “' . $db . '”. Pārbaudi, vai XAMPP ir palaists MySQL un vai datubāze ir importēta (sql/database.sql).</p>');
}
?>
