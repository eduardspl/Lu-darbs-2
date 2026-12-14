<?php
// ==========================================================
// Sadaļas (ieraksta) pievienošana un rediģēšana (LD 6.1)
//   admin_ieraksts.php                  -> jauna sadaļa
//   admin_ieraksts.php?kategorija_id=3  -> jauna sadaļa konkrētā kategorijā
//   admin_ieraksts.php?id=5             -> sadaļas rediģēšana
// ==========================================================
require_once 'auth.php';
prasit_adminu();
require_once 'db.php';
require_once 'admin_veidne.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Kategorijas izvēlnei un atļautie attēli no mapes img/
$kategorijas = $pdo->query("SELECT id, nosaukums FROM kategorijas ORDER BY izvelne, seciba")->fetchAll();
$atteli = [];
foreach (glob('img/*') as $fails) {
    $paplasinajums = strtolower(pathinfo($fails, PATHINFO_EXTENSION));
    if (in_array($paplasinajums, ['svg', 'png', 'jpg', 'jpeg', 'webp'], true)) {
        $atteli[] = $fails;
    }
}

// Noklusējuma vērtības jaunai sadaļai
$ieraksts = [
    'kategorija_id' => filter_input(INPUT_GET, 'kategorija_id', FILTER_VALIDATE_INT) ?: ($kategorijas[0]['id'] ?? 0),
    'virsraksts' => '',
    'saturs' => '',
    'attels' => '',
    'attela_alt' => '',
    'attela_paraksts' => '',
    'saite' => '',
    'saites_teksts' => '',
    'seciba' => 1,
];

// Rediģēšana: nolasa esošo sadaļu
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM ieraksti WHERE id = ?");
    $stmt->execute([$id]);
    $esosais = $stmt->fetch();
    if (!$esosais) {
        zinojums('Sadaļa nav atrasta.', 'kluda');
        header('Location: admin.php');
        exit();
    }
    $ieraksts = $esosais;
} else {
    // Jaunai sadaļai secība = pēdējā kategorijā + 1
    $stmt = $pdo->prepare("SELECT COALESCE(MAX(seciba), 0) + 1 FROM ieraksti WHERE kategorija_id = ?");
    $stmt->execute([$ieraksts['kategorija_id']]);
    $ieraksts['seciba'] = (int)$stmt->fetchColumn();
}

$kludas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    parbaudit_csrf();

    // Nolasa formas laukus
    $ieraksts['kategorija_id'] = filter_input(INPUT_POST, 'kategorija_id', FILTER_VALIDATE_INT);
    $ieraksts['virsraksts'] = trim($_POST['virsraksts'] ?? '');
    $ieraksts['saturs'] = trim($_POST['saturs'] ?? '');
    $ieraksts['attels'] = $_POST['attels'] ?? '';
    $ieraksts['attela_alt'] = trim($_POST['attela_alt'] ?? '');
    $ieraksts['attela_paraksts'] = trim($_POST['attela_paraksts'] ?? '');
    $ieraksts['saite'] = trim($_POST['saite'] ?? '');
    $ieraksts['saites_teksts'] = trim($_POST['saites_teksts'] ?? '');
    $ieraksts['seciba'] = filter_input(INPUT_POST, 'seciba', FILTER_VALIDATE_INT);

    // Pārbaudes
    if (!in_array($ieraksts['kategorija_id'], array_map('intval', array_column($kategorijas, 'id')), true)) {
        $kludas[] = 'Izvēlies kategoriju.';
    }
    if ($ieraksts['virsraksts'] === '' || mb_strlen($ieraksts['virsraksts']) > 200) {
        $kludas[] = 'Virsraksts ir obligāts (līdz 200 rakstzīmēm).';
    }
    if ($ieraksts['saturs'] === '') {
        $kludas[] = 'Saturs ir obligāts.';
    }
    if ($ieraksts['attels'] !== '' && !in_array($ieraksts['attels'], $atteli, true)) {
        $kludas[] = 'Izvēlētais attēls nav atrasts mapē img/.';
    }
    if ($ieraksts['attels'] !== '' && $ieraksts['attela_alt'] === '') {
        $kludas[] = 'Attēlam vajag alternatīvo tekstu (apraksts neredzīgiem lietotājiem).';
    }
    if ($ieraksts['saite'] !== '' && !preg_match('#^(index\.php|https?://|mailto:)#', $ieraksts['saite'])) {
        $kludas[] = 'Saitei jāsākas ar index.php, http://, https:// vai mailto:';
    }
    if ($ieraksts['seciba'] === false || $ieraksts['seciba'] === null) {
        $kludas[] = 'Secībai jābūt veselam skaitlim.';
    }

    if (empty($kludas)) {
        $dati = [
            ':kategorija_id' => $ieraksts['kategorija_id'],
            ':virsraksts' => $ieraksts['virsraksts'],
            ':saturs' => $ieraksts['saturs'],
            ':attels' => vai_null($ieraksts['attels']),
            ':attela_alt' => vai_null($ieraksts['attela_alt']),
            ':attela_paraksts' => vai_null($ieraksts['attela_paraksts']),
            ':saite' => vai_null($ieraksts['saite']),
            ':saites_teksts' => vai_null($ieraksts['saites_teksts']),
            ':seciba' => $ieraksts['seciba'],
        ];

        if ($id) {
            // Esošās sadaļas atjaunošana
            $sql = "UPDATE ieraksti SET kategorija_id = :kategorija_id, virsraksts = :virsraksts, saturs = :saturs,
                        attels = :attels, attela_alt = :attela_alt, attela_paraksts = :attela_paraksts,
                        saite = :saite, saites_teksts = :saites_teksts, seciba = :seciba
                    WHERE id = :id";
            $dati[':id'] = $id;
            $pdo->prepare($sql)->execute($dati);
            zinojums('Sadaļa “' . $ieraksts['virsraksts'] . '” saglabāta.');
        } else {
            // Jaunas sadaļas pievienošana
            $sql = "INSERT INTO ieraksti (kategorija_id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts, seciba)
                    VALUES (:kategorija_id, :virsraksts, :saturs, :attels, :attela_alt, :attela_paraksts, :saite, :saites_teksts, :seciba)";
            $pdo->prepare($sql)->execute($dati);
            zinojums('Sadaļa “' . $ieraksts['virsraksts'] . '” pievienota.');
        }

        // Atpakaļ uz lapu, kurā sadaļa atrodas
        header('Location: index.php?page=' . (int)$ieraksts['kategorija_id']);
        exit();
    }
}

admin_galva($id ? 'Rediģēt sadaļu' : 'Jauna sadaļa');
paradit_kludas($kludas);
?>

<form method="POST" class="admin-form">
    <?php csrf_lauks(); ?>

    <label for="kategorija_id">Kategorija (lapa)</label>
    <select id="kategorija_id" name="kategorija_id" required>
        <?php foreach ($kategorijas as $k): ?>
            <option value="<?php echo (int)$k['id']; ?>" <?php echo (int)$k['id'] === (int)$ieraksts['kategorija_id'] ? 'selected' : ''; ?>>
                <?php echo e($k['nosaukums']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="virsraksts">Virsraksts</label>
    <input type="text" id="virsraksts" name="virsraksts" maxlength="200" required value="<?php echo e($ieraksts['virsraksts']); ?>">

    <label for="saturs">Saturs (HTML)</label>
    <textarea id="saturs" name="saturs" rows="12" required><?php echo e($ieraksts['saturs']); ?></textarea>
    <p class="padoms">Var izmantot HTML tagus: &lt;p&gt;, &lt;ul&gt;&lt;li&gt;, &lt;strong&gt;, &lt;a href=""&gt;, kā arī klases card-list un checklist.</p>

    <fieldset>
        <legend>Attēls (nav obligāts)</legend>
        <label for="attels">Attēls no mapes img/</label>
        <select id="attels" name="attels">
            <option value="">— bez attēla —</option>
            <?php foreach ($atteli as $a): ?>
                <option value="<?php echo e($a); ?>" <?php echo $a === $ieraksts['attels'] ? 'selected' : ''; ?>><?php echo e($a); ?></option>
            <?php endforeach; ?>
        </select>
        <label for="attela_alt">Alternatīvais teksts</label>
        <input type="text" id="attela_alt" name="attela_alt" maxlength="255" value="<?php echo e($ieraksts['attela_alt']); ?>">
        <label for="attela_paraksts">Paraksts zem attēla</label>
        <input type="text" id="attela_paraksts" name="attela_paraksts" maxlength="255" value="<?php echo e($ieraksts['attela_paraksts']); ?>">
    </fieldset>

    <fieldset>
        <legend>Saite sadaļas beigās (nav obligāta)</legend>
        <label for="saite">Adrese</label>
        <input type="text" id="saite" name="saite" maxlength="255" placeholder="index.php?page=2" value="<?php echo e($ieraksts['saite']); ?>">
        <label for="saites_teksts">Saites teksts</label>
        <input type="text" id="saites_teksts" name="saites_teksts" maxlength="150" value="<?php echo e($ieraksts['saites_teksts']); ?>">
    </fieldset>

    <label for="seciba">Secība lapā</label>
    <input type="number" id="seciba" name="seciba" required value="<?php echo (int)$ieraksts['seciba']; ?>">

    <div class="form-pogas">
        <button type="submit" class="poga">Saglabāt</button>
        <a href="admin.php#ieraksti" class="poga poga-sekundara">Atcelt</a>
    </div>
</form>

<?php admin_kaja(); ?>
