<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$totalCitizens = (int) $pdo->query('SELECT COUNT(*) FROM citizens')->fetchColumn();
$totalPriority = 0;
$totalNeedVerification = 0;
$allCitizens = $pdo->query('SELECT * FROM citizens ORDER BY created_at DESC')->fetchAll();
$topCandidates = [];

foreach ($allCitizens as $citizen) {
    $evaluation = calculate_eligibility($citizen);
    $citizen['evaluation'] = $evaluation;
    $topCandidates[] = $citizen;

    if (in_array($evaluation['priority'], ['Sangat Prioritas', 'Prioritas'], true)) {
        $totalPriority++;
    }

    if ($evaluation['priority'] === 'Dipertimbangkan') {
        $totalNeedVerification++;
    }
}

usort($topCandidates, fn(array $a, array $b): int => $b['evaluation']['total_score'] <=> $a['evaluation']['total_score']);
$topCandidates = array_slice($topCandidates, 0, 5);

include __DIR__ . '/../includes/header.php';
?>
<section class="section-header">
    <div>
        <p class="eyebrow">Ringkasan</p>
        <h2>Dashboard Kelayakan Bantuan</h2>
        <p>Pantau kondisi data warga dan kandidat penerima bantuan paling prioritas dari satu halaman.</p>
    </div>
    <?php if (is_super_admin()): ?>
        <a href="<?= BASE_URL ?>/admin/citizen_form.php" class="btn btn-primary">Tambah Data Warga</a>
    <?php endif; ?>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Total Warga Tercatat</span>
        <strong><?= $totalCitizens ?></strong>
    </article>
    <article class="stat-card">
        <span>Layak / Prioritas</span>
        <strong><?= $totalPriority ?></strong>
    </article>
    <article class="stat-card">
        <span>Perlu Verifikasi</span>
        <strong><?= $totalNeedVerification ?></strong>
    </article>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Kandidat Teratas</p>
            <h3>5 Warga Dengan Skor Tertinggi</h3>
        </div>
        <a href="<?= BASE_URL ?>/admin/ranking.php" class="link-action">Lihat ranking lengkap</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Wilayah</th>
                    <th>Skor</th>
                    <th>Prioritas</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$topCandidates): ?>
                <tr>
                    <td colspan="5">Belum ada data warga.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($topCandidates as $citizen): ?>
                <tr>
                    <td><?= e($citizen['full_name']) ?></td>
                    <td><?= e($citizen['nik']) ?></td>
                    <td><?= e($citizen['district']) ?></td>
                    <td><?= $citizen['evaluation']['total_score'] ?></td>
                    <td><span class="badge"><?= e($citizen['evaluation']['priority']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
