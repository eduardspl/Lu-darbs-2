<?php
// ==========================================================
// Administratora pieslēgšanās (LD 6.1)
// 1) lietotājs ievada lietotājvārdu un paroli;
// 2) PHP pārbauda, vai lietotājs eksistē datubāzē;
// 3) password_verify() pārbauda paroli;
// 4) ja dati pareizi, tiek izveidota sesija;
// 5) lietotājs tiek novirzīts uz index.php.
// ==========================================================
require_once 'auth.php';   // session_start()
require_once 'db.php';

// Ja administrators jau pieslēdzies, uzreiz uz vietni
if (ir_admins()) {
    header('Location: index.php');
    exit();
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        // Meklē lietotāju datubāzē (prepared statement)
        $sql = 'SELECT id, username, password, role FROM users WHERE username = :username';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // Pārbauda paroli: password_verify salīdzina ievadīto paroli ar hash datubāzē
        if ($user && password_verify($password, $user['password'])) {

            // Jauns sesijas ID pēc pieslēgšanās (aizsardzība pret sesijas pārņemšanu)
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            zinojums('Sveiks, ' . $user['username'] . '! Tu esi pieslēdzies.');
            header('Location: index.php');
            exit();
        } else {
            $error = 'Nepareizs lietotājvārds vai parole!';
        }
    } catch (PDOException $e) {
        $error = 'Radās datubāzes kļūda!';
    }
}
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autorizācija | Tatami Kauss</title>
    <link rel="stylesheet" href="template/css/admin.css">
</head>
<body class="login-body">
    <div class="login-box">
        <a href="index.php" class="login-logo">
            <img src="template/img/logo.svg" alt="" width="56" height="56">
            <span>Tatami Kauss</span>
        </a>
        <h1>Administratora pieslēgšanās</h1>

        <?php paradit_zinojumu(); ?>
        <?php if (isset($_GET['iziets'])): ?>
            <p class="zinojums zinojums-info">Tu esi izgājis no sistēmas.</p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Lietotājvārds:</label>
            <input type="text" id="username" name="username" required autocomplete="username"
                   value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">

            <label for="password">Parole:</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            <button type="submit">Pieslēgties</button>
        </form>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <p class="maza"><a href="index.php">← Atpakaļ uz vietni</a></p>
    </div>
</body>
</html>
