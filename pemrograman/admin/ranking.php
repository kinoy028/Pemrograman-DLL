<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$citizens = $pdo->query('SELECT * FROM citizens ORDER BY created_at DESC')->fetchAll();
$rankedCitizens = [];

foreach ($citizens as $citizen) {
    $citizen['evaluation'] = calculate_eligibility($citizen);
    $rankedCitizens[] = $citizen;
}

usort($rankedCitizens, fn(array $a, array $b): int => $b['evaluation']['total_score'] <=> $a['evaluation']['total_score']);

include __DIR__ . '/../includes/header.php';
?>
<section class="section-header">
    <div>
        <p class="eyebrow">Analisis Prioritas</p>
        <h2>Ranking Kelayakan Penerima Bantuan</h2>
        <p>Urutan berikut menunjukkan warga yang paling cocok menerima bantuan berdasarkan skor penilaian sosial ekonomi.</p>
    </div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Nama</th>
                    <th>Wilayah</th>
                    <th>Penghasilan</th>
                    <th>Skor</th>
                    <th>Prioritas</th>
                    <th>Rekomendasi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rankedCitizens): ?>
                <tr>
                    <td colspan="7">Belum ada data warga untuk dianalisis.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($rankedCitizens as $index => $citizen): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                        <strong><?= e($citizen['full_name']) ?></strong>
                        <div class="table-subtext"><?= e($citizen['nik']) ?></div>
                    </td>
                    <td><?= e($citizen['district']) ?></td>
                    <td><?= e(format_currency((float) $citizen['monthly_income'])) ?></td>
                    <td><?= $citizen['evaluation']['total_score'] ?></td>
                    <td><span class="badge"><?= e($citizen['evaluation']['priority']) ?></span></td>
                    <td><?= e($citizen['evaluation']['recommendation']) ?></td>
                </tr>
                <tr class="detail-row">
                    <td colspan="7">
                        <div class="breakdown-grid">
                            <?php foreach ($citizen['evaluation']['breakdown'] as $label => $detail): ?>
                                <div class="breakdown-card">
                                    <span><?= e($label) ?></span>
                                    <strong><?= (int) $detail['score'] ?> poin</strong>
                                    <small><?= e($detail['label']) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
