<?php
// ==========================================================
// Turnīra pievienošana un rediģēšana (LD 6.1)
//   admin_turnirs.php       -> jauns turnīrs
//   admin_turnirs.php?id=2  -> turnīra rediģēšana
// ==========================================================
require_once 'auth.php';
prasit_adminu();
require_once 'db.php';
require_once 'admin_veidne.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$kategorijas = $pdo->query("SELECT id, nosaukums FROM kategorijas WHERE izvelne = 'galvena' ORDER BY seciba")->fetchAll();

// Pēc noklusējuma turnīrs pieder lapai, kurā jau ir turnīri (Turnīri)
$turniru_lapa = $pdo->query("SELECT kategorija_id FROM turniri LIMIT 1")->fetchColumn();

$turnirs = [
    'kategorija_id' => $turniru_lapa ?: ($kategorijas[0]['id'] ?? 0),
    'datums' => '',
    'nosaukums' => '',
    'veids' => 'dzudo',
    'disciplina' => 'Džudo',
    'pilseta' => '',
    'vecuma_grupas' => '',
    'pieteiksanas_lidz' => '',
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM turniri WHERE id = ?");
    $stmt->execute([$id]);
    $esosais = $stmt->fetch();
    if (!$esosais) {
        zinojums('Turnīrs nav atrasts.', 'kluda');
        header('Location: admin.php');
        exit();
    }
    $turnirs = $esosais;
}

// Pārbauda, vai teksts ir derīgs datums formātā GGGG-MM-DD
function ir_datums($teksts)
{
    $d = DateTime::createFromFormat('Y-m-d', $teksts);
    return $d && $d->format('Y-m-d') === $teksts;
}

$kludas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    parbaudit_csrf();

    $turnirs['kategorija_id'] = filter_input(INPUT_POST, 'kategorija_id', FILTER_VALIDATE_INT);
    $turnirs['datums'] = $_POST['datums'] ?? '';
    $turnirs['nosaukums'] = trim($_POST['nosaukums'] ?? '');
    $turnirs['veids'] = $_POST['veids'] ?? '';
    $turnirs['disciplina'] = trim($_POST['disciplina'] ?? '');
    $turnirs['pilseta'] = trim($_POST['pilseta'] ?? '');
    $turnirs['vecuma_grupas'] = trim($_POST['vecuma_grupas'] ?? '');
    $turnirs['pieteiksanas_lidz'] = $_POST['pieteiksanas_lidz'] ?? '';

    if (!in_array($turnirs['kategorija_id'], array_map('intval', array_column($kategorijas, 'id')), true)) {
        $kludas[] = 'Izvēlies lapu, kurā rādīt turnīru.';
    }
    if (!ir_datums($turnirs['datums'])) {
        $kludas[] = 'Norādi turnīra datumu.';
    }
    if (!ir_datums($turnirs['pieteiksanas_lidz'])) {
        $kludas[] = 'Norādi pieteikšanās termiņu.';
    } elseif (ir_datums($turnirs['datums']) && $turnirs['pieteiksanas_lidz'] > $turnirs['datums']) {
        $kludas[] = 'Pieteikšanās termiņš nevar būt vēlāks par turnīra datumu.';
    }
    if ($turnirs['nosaukums'] === '') {
        $kludas[] = 'Nosaukums ir obligāts.';
    }
    if (!in_array($turnirs['veids'], ['dzudo', 'bjj'], true)) {
        $kludas[] = 'Izvēlies veidu: džudo vai BJJ.';
    }
    if ($turnirs['disciplina'] === '' || $turnirs['pilseta'] === '' || $turnirs['vecuma_grupas'] === '') {
        $kludas[] = 'Disciplīna, pilsēta un vecuma grupas ir obligātas.';
    }

    if (empty($kludas)) {
        $dati = [
            ':kategorija_id' => $turnirs['kategorija_id'],
            ':datums' => $turnirs['datums'],
            ':nosaukums' => $turnirs['nosaukums'],
            ':veids' => $turnirs['veids'],
            ':disciplina' => $turnirs['disciplina'],
            ':pilseta' => $turnirs['pilseta'],
            ':vecuma_grupas' => $turnirs['vecuma_grupas'],
            ':pieteiksanas_lidz' => $turnirs['pieteiksanas_lidz'],
        ];

        if ($id) {
            $sql = "UPDATE turniri SET kategorija_id = :kategorija_id, datums = :datums, nosaukums = :nosaukums,
                        veids = :veids, disciplina = :disciplina, pilseta = :pilseta,
                        vecuma_grupas = :vecuma_grupas, pieteiksanas_lidz = :pieteiksanas_lidz
                    WHERE id = :id";
            $dati[':id'] = $id;
            $pdo->prepare($sql)->execute($dati);
            zinojums('Turnīrs “' . $turnirs['nosaukums'] . '” saglabāts.');
        } else {
            $sql = "INSERT INTO turniri (kategorija_id, datums, nosaukums, veids, disciplina, pilseta, vecuma_grupas, pieteiksanas_lidz)
                    VALUES (:kategorija_id, :datums, :nosaukums, :veids, :disciplina, :pilseta, :vecuma_grupas, :pieteiksanas_lidz)";
            $pdo->prepare($sql)->execute($dati);
            zinojums('Turnīrs “' . $turnirs['nosaukums'] . '” pievienots kalendāram.');
        }

        header('Location: index.php?page=' . (int)$turnirs['kategorija_id']);
        exit();
    }
}

admin_galva($id ? 'Rediģēt turnīru' : 'Jauns turnīrs');
paradit_kludas($kludas);
?>

<form method="POST" class="admin-form">
    <?php csrf_lauks(); ?>

    <label for="nosaukums">Turnīra nosaukums</label>
    <input type="text" id="nosaukums" name="nosaukums" maxlength="150" required value="<?php echo e($turnirs['nosaukums']); ?>">

    <div class="form-rinda">
        <div>
            <label for="datums">Datums</label>
            <input type="date" id="datums" name="datums" required value="<?php echo e($turnirs['datums']); ?>">
        </div>
        <div>
            <label for="pieteiksanas_lidz">Pieteikšanās līdz</label>
            <input type="date" id="pieteiksanas_lidz" name="pieteiksanas_lidz" required value="<?php echo e($turnirs['pieteiksanas_lidz']); ?>">
        </div>
    </div>

    <div class="form-rinda">
        <div>
            <label for="veids">Veids (birkas krāsa)</label>
            <select id="veids" name="veids">
                <option value="dzudo" <?php echo $turnirs['veids'] === 'dzudo' ? 'selected' : ''; ?>>Džudo</option>
                <option value="bjj" <?php echo $turnirs['veids'] === 'bjj' ? 'selected' : ''; ?>>BJJ</option>
            </select>
        </div>
        <div>
            <label for="disciplina">Disciplīna (teksts birkā)</label>
            <input type="text" id="disciplina" name="disciplina" maxlength="50" required placeholder="BJJ (gi un no-gi)" value="<?php echo e($turnirs['disciplina']); ?>">
        </div>
    </div>

    <label for="pilseta">Pilsēta</label>
    <input type="text" id="pilseta" name="pilseta" maxlength="100" required value="<?php echo e($turnirs['pilseta']); ?>">

    <label for="vecuma_grupas">Vecuma grupas</label>
    <input type="text" id="vecuma_grupas" name="vecuma_grupas" maxlength="150" required placeholder="U15, U18, pieaugušie" value="<?php echo e($turnirs['vecuma_grupas']); ?>">

    <label for="kategorija_id">Lapa, kurā rādīt turnīru</label>
    <select id="kategorija_id" name="kategorija_id">
        <?php foreach ($kategorijas as $k): ?>
            <option value="<?php echo (int)$k['id']; ?>" <?php echo (int)$k['id'] === (int)$turnirs['kategorija_id'] ? 'selected' : ''; ?>><?php echo e($k['nosaukums']); ?></option>
        <?php endforeach; ?>
    </select>

    <div class="form-pogas">
        <button type="submit" class="poga">Saglabāt</button>
        <a href="admin.php#turniri" class="poga poga-sekundara">Atcelt</a>
    </div>
</form>

<?php admin_kaja(); ?>
