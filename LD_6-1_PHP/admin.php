<?php
// ==========================================================
// Administrēšanas sākumlapa: viss saturs no datubāzes (LD 6.1)
// Pieejama tikai administratoram.
// ==========================================================
require_once 'auth.php';
prasit_adminu();            // ja nav administrators -> uz login.php
require_once 'db.php';
require_once 'admin_veidne.php';

// Kategorijas (navigācija) ar sadaļu skaitu
$kategorijas = $pdo->query(
    "SELECT k.id, k.nosaukums, k.izvelne, k.seciba, COUNT(i.id) AS sadalas
     FROM kategorijas k
     LEFT JOIN ieraksti i ON i.kategorija_id = k.id
     GROUP BY k.id, k.nosaukums, k.izvelne, k.seciba
     ORDER BY k.izvelne, k.seciba"
)->fetchAll();

// Ieraksti (lapu sadaļas) kopā ar kategorijas nosaukumu
$ieraksti = $pdo->query(
    "SELECT i.id, i.virsraksts, i.seciba, i.updated_at, i.created_at, k.id AS kategorija_id, k.nosaukums AS kategorija
     FROM ieraksti i
     JOIN kategorijas k ON k.id = i.kategorija_id
     ORDER BY k.izvelne, k.seciba, i.seciba"
)->fetchAll();

// Turnīri
$turniri = $pdo->query(
    "SELECT id, datums, nosaukums, disciplina, pilseta FROM turniri ORDER BY datums"
)->fetchAll();

admin_galva('Satura pārvaldība');
?>

<nav class="admin-toc" aria-label="Sadaļas">
    <a href="#kategorijas">Kategorijas (<?php echo count($kategorijas); ?>)</a>
    <a href="#ieraksti">Sadaļas (<?php echo count($ieraksti); ?>)</a>
    <a href="#turniri">Turnīri (<?php echo count($turniri); ?>)</a>
</nav>

<section id="kategorijas" class="admin-section">
    <div class="section-head">
        <h2>Kategorijas (izvēlnes punkti)</h2>
        <a href="admin_kategorija.php" class="poga">+ Pievienot kategoriju</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Secība</th><th>Nosaukums</th><th>Izvēlne</th><th>Sadaļas</th><th>Darbības</th></tr>
            </thead>
            <tbody>
                <?php foreach ($kategorijas as $k): ?>
                    <tr>
                        <td><?php echo (int)$k['seciba']; ?></td>
                        <td><?php echo e($k['nosaukums']); ?></td>
                        <td><?php echo $k['izvelne'] === 'galvena' ? 'Galvenā' : 'Papildu (raksti)'; ?></td>
                        <td><?php echo (int)$k['sadalas']; ?></td>
                        <td class="darbibas">
                            <a href="index.php?page=<?php echo (int)$k['id']; ?>" class="poga-maza">Skatīt</a>
                            <a href="admin_kategorija.php?id=<?php echo (int)$k['id']; ?>" class="poga-maza">Rediģēt</a>
                            <?php dzesanas_poga('kategorija', $k['id'], 'Dzēst kategoriju “' . $k['nosaukums'] . '” un visas tās ' . $k['sadalas'] . ' sadaļas?'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section id="ieraksti" class="admin-section">
    <div class="section-head">
        <h2>Sadaļas (lapu saturs)</h2>
        <a href="admin_ieraksts.php" class="poga">+ Pievienot sadaļu</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Kategorija</th><th>Secība</th><th>Virsraksts</th><th>Mainīts</th><th>Darbības</th></tr>
            </thead>
            <tbody>
                <?php foreach ($ieraksti as $i): ?>
                    <tr>
                        <td><?php echo e($i['kategorija']); ?></td>
                        <td><?php echo (int)$i['seciba']; ?></td>
                        <td><?php echo e($i['virsraksts']); ?></td>
                        <td><?php echo e(date('d.m.Y. H:i', strtotime($i['updated_at'] ?? $i['created_at']))); ?></td>
                        <td class="darbibas">
                            <a href="index.php?page=<?php echo (int)$i['kategorija_id']; ?>#ieraksts-<?php echo (int)$i['id']; ?>" class="poga-maza">Skatīt</a>
                            <a href="admin_ieraksts.php?id=<?php echo (int)$i['id']; ?>" class="poga-maza">Rediģēt</a>
                            <?php dzesanas_poga('ieraksts', $i['id'], 'Dzēst sadaļu “' . $i['virsraksts'] . '”?'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section id="turniri" class="admin-section">
    <div class="section-head">
        <h2>Turnīri</h2>
        <a href="admin_turnirs.php" class="poga">+ Pievienot turnīru</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Datums</th><th>Nosaukums</th><th>Disciplīna</th><th>Pilsēta</th><th>Darbības</th></tr>
            </thead>
            <tbody>
                <?php foreach ($turniri as $t): ?>
                    <tr>
                        <td><?php echo e(date('d.m.Y.', strtotime($t['datums']))); ?></td>
                        <td><?php echo e($t['nosaukums']); ?></td>
                        <td><?php echo e($t['disciplina']); ?></td>
                        <td><?php echo e($t['pilseta']); ?></td>
                        <td class="darbibas">
                            <a href="admin_turnirs.php?id=<?php echo (int)$t['id']; ?>" class="poga-maza">Rediģēt</a>
                            <?php dzesanas_poga('turnirs', $t['id'], 'Dzēst turnīru “' . $t['nosaukums'] . '”?'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php admin_kaja(); ?>
