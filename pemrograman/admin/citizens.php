<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

if (isset($_GET['delete'])) {
    require_super_admin();
    $id = (int) $_GET['delete'];
    $statement = $pdo->prepare('DELETE FROM citizens WHERE id = :id');
    $statement->execute(['id' => $id]);
    set_flash('success', 'Data warga berhasil dihapus.');
    redirect_to('/admin/citizens.php');
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM citizens WHERE full_name LIKE :search OR nik LIKE :search OR district LIKE :search ORDER BY created_at DESC');
    $statement->execute(['search' => '%' . $search . '%']);
    $citizens = $statement->fetchAll();
} else {
    $citizens = $pdo->query('SELECT * FROM citizens ORDER BY created_at DESC')->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<section class="section-header">
    <div>
        <p class="eyebrow">Master Data</p>
        <h2>Data Calon Penerima Bantuan</h2>
        <p>Kelola seluruh data warga yang akan dinilai kelayakannya untuk program bantuan pemerintah.</p>
    </div>
    <?php if (is_super_admin()): ?>
        <a href="<?= BASE_URL ?>/admin/citizen_form.php" class="btn btn-primary">Tambah Warga</a>
    <?php endif; ?>
</section>

<section class="panel">
    <form class="toolbar" method="get">
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari nama, NIK, atau wilayah">
        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Wilayah</th>
                    <th>Penghasilan</th>
                    <th>Tanggungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$citizens): ?>
                <tr>
                    <td colspan="6">Belum ada data warga.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($citizens as $citizen): ?>
                <tr>
                    <td><?= e($citizen['nik']) ?></td>
                    <td><?= e($citizen['full_name']) ?></td>
                    <td><?= e($citizen['district']) ?></td>
                    <td><?= e(format_currency((float) $citizen['monthly_income'])) ?></td>
                    <td><?= (int) $citizen['dependents'] ?></td>
                    <td class="actions">
                        <?php if (is_super_admin()): ?>
                            <a class="link-action" href="<?= BASE_URL ?>/admin/citizen_form.php?id=<?= (int) $citizen['id'] ?>">Edit</a>
                            <a class="link-danger" href="<?= BASE_URL ?>/admin/citizens.php?delete=<?= (int) $citizen['id'] ?>" onclick="return confirm('Hapus data warga ini?')">Hapus</a>
                        <?php else: ?>
                            <span class="text-muted">Lihat saja</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
