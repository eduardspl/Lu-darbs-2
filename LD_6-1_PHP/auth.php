<?php
// ==========================================================
// Autentifikācija: sesija un piekļuves pārbaudes (LD 6.1)
// Šo failu iekļauj visās lapās PIRMS jebkāda HTML izvades,
// jo session_start() jāizsauc, pirms pārlūkam kaut kas nosūtīts.
// ==========================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,   // sesijas sīkdatne nav pieejama JavaScript
        'cookie_samesite' => 'Lax',  // sīkdatne netiek sūtīta no svešām vietnēm
    ]);
}


// Vai lietotājs ir pieslēdzies (jebkura loma)?
function ir_pieslegts()
{
    return isset($_SESSION['user_id']);
}


// Vai pieslēgtais lietotājs ir administrators?
function ir_admins()
{
    return ir_pieslegts() && ($_SESSION['role'] ?? '') === 'admin';
}


// Administrēšanas lapu aizsardzība: ja nav administrators,
// novirza uz pieslēgšanās lapu un pārtrauc skripta izpildi.
function prasit_adminu()
{
    if (!ir_admins()) {
        if (ir_pieslegts()) {
            zinojums('Tev nav administratora tiesību. Pieslēdzies kā administrators.', 'kluda');
        }
        header('Location: login.php');
        exit();
    }
}


// Īsāks htmlspecialchars pieraksts drošai izvadei HTML
function e($teksts)
{
    return htmlspecialchars((string)$teksts, ENT_QUOTES, 'UTF-8');
}


// CSRF aizsardzība: katrai sesijai ir slepens kods, ko pievieno visām formām.
// Tā svešas vietnes nevar likt pārlūkam dzēst vai mainīt saturu administratora vārdā.
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_lauks()
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function parbaudit_csrf()
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Nederīgs pieprasījums. Atgriezies un mēģini vēlreiz.');
    }
}


// Vienreizēji paziņojumi (piem. "Ieraksts saglabāts"), kas tiek parādīti nākamajā lapā
function zinojums($teksts, $tips = 'ok')
{
    $_SESSION['zinojums'] = ['teksts' => $teksts, 'tips' => $tips];
}

function paradit_zinojumu()
{
    if (!empty($_SESSION['zinojums'])) {
        $z = $_SESSION['zinojums'];
        unset($_SESSION['zinojums']);
        echo '<p class="zinojums zinojums-' . e($z['tips']) . '" role="status">' . e($z['teksts']) . '</p>';
    }
}
?>
