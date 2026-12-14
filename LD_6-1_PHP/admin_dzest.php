<?php
// ==========================================================
// Satura dzēšana no datubāzes (LD 6.1)
// Pieņem tikai POST pieprasījumu ar CSRF kodu no administratora.
// ==========================================================
require_once 'auth.php';
prasit_adminu();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit();
}
parbaudit_csrf();

// Atļautie ierakstu tipi un to tabulas (tabulas nosaukums nekad netiek ņemts no lietotāja)
$tabulas = [
    'ieraksts' => ['tabula' => 'ieraksti', 'zinojums' => 'Sadaļa izdzēsta no datubāzes.', 'enkurs' => 'ieraksti'],
    'kategorija' => ['tabula' => 'kategorijas', 'zinojums' => 'Kategorija un visas tās sadaļas izdzēstas no datubāzes.', 'enkurs' => 'kategorijas'],
    'turnirs' => ['tabula' => 'turniri', 'zinojums' => 'Turnīrs izdzēsts no datubāzes.', 'enkurs' => 'turniri'],
];

$tips = $_POST['tips'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!isset($tabulas[$tips]) || !$id) {
    zinojums('Nederīgs dzēšanas pieprasījums.', 'kluda');
    header('Location: admin.php');
    exit();
}

try {
    // DELETE ar prepared statement
    $stmt = $pdo->prepare('DELETE FROM ' . $tabulas[$tips]['tabula'] . ' WHERE id = ?');
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        zinojums($tabulas[$tips]['zinojums']);
    } else {
        zinojums('Ieraksts nav atrasts (iespējams, jau izdzēsts).', 'kluda');
    }
} catch (PDOException $e) {
    zinojums('Kļūda dzēšanas laikā.', 'kluda');
}

header('Location: admin.php#' . $tabulas[$tips]['enkurs']);
exit();
