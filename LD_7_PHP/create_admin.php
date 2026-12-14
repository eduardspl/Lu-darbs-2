<?php
// ==========================================================
// Administratora lietotāja izveide (LD 6.1)
// Atver vienreiz: http://localhost/LD_6-1_PHP/create_admin.php
// Īstā vietnē pēc administratora izveides šo failu dzēš.
// ==========================================================
require_once 'db.php';

// Administratora dati
$username = 'admin';
$password = 'admin123';

$zinojums = '';
$veiksmigi = false;

try {
    // Pārbauda, vai šāds lietotājs jau eksistē
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
    $stmt->execute([':username' => $username]);

    if ($stmt->fetch()) {
        $zinojums = 'Administrators “' . $username . '” jau eksistē. Jauns lietotājs netika izveidots.';
    } else {
        // Paroles hash izveidošana: datubāzē glabājas nevis parole, bet tās hash
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Lietotāja pievienošana
        $sql = 'INSERT INTO users (username, password, role) VALUES (:username, :password, :role)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $hashed_password,
            ':role' => 'admin',
        ]);

        $zinojums = 'Administrators veiksmīgi izveidots!';
        $veiksmigi = true;
    }
} catch (PDOException $e) {
    $zinojums = 'Kļūda, pievienojot administratoru!';
}
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administratora izveide | Tatami Kauss</title>
    <link rel="stylesheet" href="template/css/admin.css">
</head>
<body class="login-body">
    <div class="login-box">
        <h1>Administratora izveide</h1>

        <p class="ai-pazinojums">Šī lapa ir ģenerēta ar mākslīgā intelekta (AI) palīdzību.</p>

        <p class="zinojums <?php echo $veiksmigi ? 'zinojums-ok' : 'zinojums-info'; ?>"><?php echo htmlspecialchars($zinojums, ENT_QUOTES, 'UTF-8'); ?></p>

        <?php if ($veiksmigi): ?>
            <p>Lietotājvārds: <strong><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></strong><br>
               Parole: <strong><?php echo htmlspecialchars($password, ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <?php endif; ?>

        <p><a class="poga" href="login.php">Uz pieslēgšanās lapu</a></p>
        <p class="maza"><a href="index.php">← Atpakaļ uz vietni</a></p>
    </div>
</body>
</html>
