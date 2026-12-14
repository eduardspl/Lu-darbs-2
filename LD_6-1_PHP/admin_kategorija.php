<?php
// ==========================================================
// Kategorijas (izvēlnes punkta) pievienošana un rediģēšana (LD 6.1)
//   admin_kategorija.php       -> jauna kategorija
//   admin_kategorija.php?id=3  -> kategorijas rediģēšana
// ==========================================================
require_once 'auth.php';
prasit_adminu();
require_once 'db.php';
require_once 'admin_veidne.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$kategorija = [
    'nosaukums' => '',
    'virsraksts' => '',
    'apraksts' => '',
    'izvelne' => 'galvena',
    'seciba' => (int)$pdo->query("SELECT COALESCE(MAX(seciba), 0) + 1 FROM kategorijas WHERE izvelne = 'galvena'")->fetchColumn(),
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM kategorijas WHERE id = ?");
    $stmt->execute([$id]);
    $esosa = $stmt->fetch();
    if (!$esosa) {
        zinojums('Kategorija nav atrasta.', 'kluda');
        header('Location: admin.php');
        exit();
    }
    $kategorija = $esosa;
}

$kludas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    parbaudit_csrf();

    $kategorija['nosaukums'] = trim($_POST['nosaukums'] ?? '');
    $kategorija['virsraksts'] = trim($_POST['virsraksts'] ?? '');
    $kategorija['apraksts'] = trim($_POST['apraksts'] ?? '');
    $kategorija['izvelne'] = $_POST['izvelne'] ?? '';
    $kategorija['seciba'] = filter_input(INPUT_POST, 'seciba', FILTER_VALIDATE_INT);

    if ($kategorija['nosaukums'] === '' || mb_strlen($kategorija['nosaukums']) > 100) {
        $kludas[] = 'Nosaukums izvēlnē ir obligāts (līdz 100 rakstzīmēm).';
    }
    if ($kategorija['virsraksts'] === '' || mb_strlen($kategorija['virsraksts']) > 200) {
        $kludas[] = 'Lapas virsraksts ir obligāts (līdz 200 rakstzīmēm).';
    }
    if (!in_array($kategorija['izvelne'], ['galvena', 'papildu'], true)) {
        $kludas[] = 'Izvēlies izvēlni.';
    }
    if ($kategorija['seciba'] === false || $kategorija['seciba'] === null) {
        $kludas[] = 'Secībai jābūt veselam skaitlim.';
    }

    if (empty($kludas)) {
        $dati = [
            ':nosaukums' => $kategorija['nosaukums'],
            ':virsraksts' => $kategorija['virsraksts'],
            ':apraksts' => vai_null($kategorija['apraksts']),
            ':izvelne' => $kategorija['izvelne'],
            ':seciba' => $kategorija['seciba'],
        ];

        if ($id) {
            $sql = "UPDATE kategorijas SET nosaukums = :nosaukums, virsraksts = :virsraksts, apraksts = :apraksts,
                        izvelne = :izvelne, seciba = :seciba
                    WHERE id = :id";
            $dati[':id'] = $id;
            $pdo->prepare($sql)->execute($dati);
            $kategorijas_id = $id;
            zinojums('Kategorija “' . $kategorija['nosaukums'] . '” saglabāta.');
        } else {
            $sql = "INSERT INTO kategorijas (nosaukums, virsraksts, apraksts, izvelne, seciba)
                    VALUES (:nosaukums, :virsraksts, :apraksts, :izvelne, :seciba)";
            $pdo->prepare($sql)->execute($dati);
            $kategorijas_id = (int)$pdo->lastInsertId();
            zinojums('Kategorija “' . $kategorija['nosaukums'] . '” pievienota izvēlnē. Tagad pievieno tai sadaļas.');
        }

        header('Location: index.php?page=' . $kategorijas_id);
        exit();
    }
}

admin_galva($id ? 'Rediģēt kategoriju' : 'Jauna kategorija');
paradit_kludas($kludas);
?>

<form method="POST" class="admin-form">
    <?php csrf_lauks(); ?>

    <label for="nosaukums">Nosaukums izvēlnē</label>
    <input type="text" id="nosaukums" name="nosaukums" maxlength="100" required value="<?php echo e($kategorija['nosaukums']); ?>">

    <label for="virsraksts">Lapas virsraksts (h1)</label>
    <input type="text" id="virsraksts" name="virsraksts" maxlength="200" required value="<?php echo e($kategorija['virsraksts']); ?>">

    <label for="apraksts">Ievada teksts (HTML, nav obligāts)</label>
    <textarea id="apraksts" name="apraksts" rows="4"><?php echo e($kategorija['apraksts']); ?></textarea>

    <label for="izvelne">Izvēlne</label>
    <select id="izvelne" name="izvelne">
        <option value="galvena" <?php echo $kategorija['izvelne'] === 'galvena' ? 'selected' : ''; ?>>Galvenā izvēlne (augšā)</option>
        <option value="papildu" <?php echo $kategorija['izvelne'] === 'papildu' ? 'selected' : ''; ?>>Papildu izvēlne: raksti (veidne t2)</option>
    </select>

    <label for="seciba">Secība izvēlnē</label>
    <input type="number" id="seciba" name="seciba" required value="<?php echo (int)$kategorija['seciba']; ?>">

    <div class="form-pogas">
        <button type="submit" class="poga">Saglabāt</button>
        <a href="admin.php#kategorijas" class="poga poga-sekundara">Atcelt</a>
    </div>
</form>

<?php admin_kaja(); ?>
