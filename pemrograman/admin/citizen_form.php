<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_super_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$errors = [];

$citizen = [
    'nik' => '',
    'full_name' => '',
    'address' => '',
    'district' => '',
    'monthly_income' => '',
    'dependents' => 0,
    'house_condition' => 'cukup',
    'employment_status' => 'informal',
    'vulnerable_group' => 0,
    'owns_vehicle' => 0,
    'notes' => '',
];

if ($isEdit) {
    $statement = $pdo->prepare('SELECT * FROM citizens WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $existing = $statement->fetch();

    if (!$existing) {
        set_flash('danger', 'Data warga tidak ditemukan.');
        redirect_to('/admin/citizens.php');
    }

    $citizen = $existing;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $citizen = normalize_citizen_input($_POST);
    $errors = validate_citizen($citizen);

    $dupQuery = 'SELECT id FROM citizens WHERE nik = :nik' . ($isEdit ? ' AND id != :id' : '');
    $dupParams = ['nik' => $citizen['nik']];
    if ($isEdit) {
        $dupParams['id'] = $id;
    }

    $dupStatement = $pdo->prepare($dupQuery);
    $dupStatement->execute($dupParams);

    if ($dupStatement->fetch()) {
        $errors[] = 'NIK sudah digunakan oleh warga lain.';
    }

    if (!$errors) {
        if ($isEdit) {
            $statement = $pdo->prepare('UPDATE citizens SET nik = :nik, full_name = :full_name, address = :address, district = :district, monthly_income = :monthly_income, dependents = :dependents, house_condition = :house_condition, employment_status = :employment_status, vulnerable_group = :vulnerable_group, owns_vehicle = :owns_vehicle, notes = :notes WHERE id = :id');
            $citizen['id'] = $id;
            $statement->execute($citizen);
            set_flash('success', 'Data warga berhasil diperbarui.');
        } else {
            $statement = $pdo->prepare('INSERT INTO citizens (nik, full_name, address, district, monthly_income, dependents, house_condition, employment_status, vulnerable_group, owns_vehicle, notes) VALUES (:nik, :full_name, :address, :district, :monthly_income, :dependents, :house_condition, :employment_status, :vulnerable_group, :owns_vehicle, :notes)');
            $statement->execute($citizen);
            set_flash('success', 'Data warga berhasil ditambahkan.');
        }

        redirect_to('/admin/citizens.php');
    }
}

include __DIR__ . '/../includes/header.php';
?>
<section class="section-header">
    <div>
        <p class="eyebrow">Formulir Warga</p>
        <h2><?= $isEdit ? 'Edit Data Warga' : 'Tambah Data Warga' ?></h2>
        <p>Masukkan data sosial ekonomi warga secara lengkap agar sistem dapat menghitung prioritas bantuan dengan akurat.</p>
    </div>
</section>

<section class="panel form-panel">
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="citizen-form">
        <label>
            NIK
            <input type="text" name="nik" maxlength="16" value="<?= e((string) $citizen['nik']) ?>" required>
        </label>

        <label>
            Nama Lengkap
            <input type="text" name="full_name" value="<?= e((string) $citizen['full_name']) ?>" required>
        </label>

        <label class="full">
            Alamat
            <textarea name="address" rows="3" required><?= e((string) $citizen['address']) ?></textarea>
        </label>

        <label>
            Kelurahan / Wilayah
            <input type="text" name="district" value="<?= e((string) $citizen['district']) ?>" required>
        </label>

        <label>
            Penghasilan per Bulan
            <input type="number" name="monthly_income" min="0" step="50000" value="<?= e((string) $citizen['monthly_income']) ?>" required>
        </label>

        <label>
            Jumlah Tanggungan
            <input type="number" name="dependents" min="0" value="<?= (int) $citizen['dependents'] ?>" required>
        </label>

        <label>
            Kondisi Rumah
            <select name="house_condition" required>
                <option value="sangat_tidak_layak" <?= $citizen['house_condition'] === 'sangat_tidak_layak' ? 'selected' : '' ?>>Sangat Tidak Layak</option>
                <option value="tidak_layak" <?= $citizen['house_condition'] === 'tidak_layak' ? 'selected' : '' ?>>Tidak Layak</option>
                <option value="cukup" <?= $citizen['house_condition'] === 'cukup' ? 'selected' : '' ?>>Cukup</option>
                <option value="layak" <?= $citizen['house_condition'] === 'layak' ? 'selected' : '' ?>>Layak</option>
            </select>
        </label>

        <label>
            Status Pekerjaan
            <select name="employment_status" required>
                <option value="tidak_bekerja" <?= $citizen['employment_status'] === 'tidak_bekerja' ? 'selected' : '' ?>>Tidak Bekerja</option>
                <option value="informal" <?= $citizen['employment_status'] === 'informal' ? 'selected' : '' ?>>Informal</option>
                <option value="kontrak" <?= $citizen['employment_status'] === 'kontrak' ? 'selected' : '' ?>>Kontrak</option>
                <option value="tetap" <?= $citizen['employment_status'] === 'tetap' ? 'selected' : '' ?>>Tetap</option>
            </select>
        </label>

        <label class="checkbox">
            <input type="checkbox" name="vulnerable_group" value="1" <?= !empty($citizen['vulnerable_group']) ? 'checked' : '' ?>>
            Termasuk kelompok rentan (lansia, disabilitas, atau kondisi sosial khusus)
        </label>

        <label class="checkbox">
            <input type="checkbox" name="owns_vehicle" value="1" <?= !empty($citizen['owns_vehicle']) ? 'checked' : '' ?>>
            Memiliki kendaraan pribadi
        </label>

        <label class="full">
            Catatan Tambahan
            <textarea name="notes" rows="4"><?= e((string) $citizen['notes']) ?></textarea>
        </label>

        <div class="form-actions full">
            <a href="<?= BASE_URL ?>/admin/citizens.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
        </div>
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
