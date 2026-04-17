<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = compact('type', 'message');
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function redirect_to(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function normalize_citizen_input(array $input): array
{
    return [
        'nik' => trim($input['nik'] ?? ''),
        'full_name' => trim($input['full_name'] ?? ''),
        'address' => trim($input['address'] ?? ''),
        'district' => trim($input['district'] ?? ''),
        'monthly_income' => (float) ($input['monthly_income'] ?? 0),
        'dependents' => (int) ($input['dependents'] ?? 0),
        'house_condition' => trim($input['house_condition'] ?? ''),
        'employment_status' => trim($input['employment_status'] ?? ''),
        'vulnerable_group' => isset($input['vulnerable_group']) ? 1 : 0,
        'owns_vehicle' => isset($input['owns_vehicle']) ? 1 : 0,
        'notes' => trim($input['notes'] ?? ''),
    ];
}

function validate_citizen(array $data): array
{
    $errors = [];

    if ($data['nik'] === '' || strlen($data['nik']) !== 16 || !ctype_digit($data['nik'])) {
        $errors[] = 'NIK wajib terdiri dari 16 digit angka.';
    }

    if ($data['full_name'] === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }

    if ($data['address'] === '') {
        $errors[] = 'Alamat wajib diisi.';
    }

    if ($data['district'] === '') {
        $errors[] = 'Wilayah atau kelurahan wajib diisi.';
    }

    if ($data['monthly_income'] < 0) {
        $errors[] = 'Penghasilan tidak boleh negatif.';
    }

    if ($data['dependents'] < 0) {
        $errors[] = 'Jumlah tanggungan tidak boleh negatif.';
    }

    $allowedHouseConditions = ['sangat_tidak_layak', 'tidak_layak', 'cukup', 'layak'];
    if (!in_array($data['house_condition'], $allowedHouseConditions, true)) {
        $errors[] = 'Kondisi rumah tidak valid.';
    }

    $allowedEmployment = ['tidak_bekerja', 'informal', 'kontrak', 'tetap'];
    if (!in_array($data['employment_status'], $allowedEmployment, true)) {
        $errors[] = 'Status pekerjaan tidak valid.';
    }

    return $errors;
}

function score_income(float $income): array
{
    if ($income <= 1500000) {
        return ['score' => 30, 'label' => 'Sangat rendah'];
    }
    if ($income <= 2500000) {
        return ['score' => 24, 'label' => 'Rendah'];
    }
    if ($income <= 3500000) {
        return ['score' => 16, 'label' => 'Menengah bawah'];
    }

    return ['score' => 8, 'label' => 'Di atas prioritas utama'];
}

function score_dependents(int $dependents): array
{
    if ($dependents >= 5) {
        return ['score' => 20, 'label' => 'Tanggungan sangat banyak'];
    }
    if ($dependents >= 3) {
        return ['score' => 15, 'label' => 'Tanggungan banyak'];
    }
    if ($dependents >= 1) {
        return ['score' => 10, 'label' => 'Tanggungan sedang'];
    }

    return ['score' => 5, 'label' => 'Tidak memiliki tanggungan'];
}

function score_house_condition(string $condition): array
{
    return match ($condition) {
        'sangat_tidak_layak' => ['score' => 20, 'label' => 'Rumah sangat tidak layak'],
        'tidak_layak' => ['score' => 15, 'label' => 'Rumah tidak layak'],
        'cukup' => ['score' => 8, 'label' => 'Rumah cukup layak'],
        default => ['score' => 3, 'label' => 'Rumah layak'],
    };
}

function score_employment(string $employment): array
{
    return match ($employment) {
        'tidak_bekerja' => ['score' => 15, 'label' => 'Tidak bekerja'],
        'informal' => ['score' => 12, 'label' => 'Pekerjaan informal'],
        'kontrak' => ['score' => 8, 'label' => 'Pekerjaan kontrak'],
        default => ['score' => 4, 'label' => 'Pekerjaan tetap'],
    };
}

function calculate_eligibility(array $citizen): array
{
    $income = score_income((float) $citizen['monthly_income']);
    $dependents = score_dependents((int) $citizen['dependents']);
    $house = score_house_condition((string) $citizen['house_condition']);
    $employment = score_employment((string) $citizen['employment_status']);
    $vulnerable = !empty($citizen['vulnerable_group']) ? 10 : 0;
    $vehicle = !empty($citizen['owns_vehicle']) ? 0 : 5;

    $total = $income['score'] + $dependents['score'] + $house['score'] + $employment['score'] + $vulnerable + $vehicle;

    if ($total >= 85) {
        $priority = 'Sangat Prioritas';
        $recommendation = 'Direkomendasikan kuat untuk menerima bantuan';
    } elseif ($total >= 70) {
        $priority = 'Prioritas';
        $recommendation = 'Layak menerima bantuan';
    } elseif ($total >= 55) {
        $priority = 'Dipertimbangkan';
        $recommendation = 'Perlu verifikasi lapangan tambahan';
    } else {
        $priority = 'Rendah';
        $recommendation = 'Belum menjadi prioritas bantuan';
    }

    return [
        'total_score' => $total,
        'priority' => $priority,
        'recommendation' => $recommendation,
        'breakdown' => [
            'Penghasilan' => $income,
            'Tanggungan' => $dependents,
            'Kondisi Rumah' => $house,
            'Pekerjaan' => $employment,
            'Kelompok Rentan' => [
                'score' => $vulnerable,
                'label' => !empty($citizen['vulnerable_group']) ? 'Ya' : 'Tidak',
            ],
            'Kepemilikan Kendaraan' => [
                'score' => $vehicle,
                'label' => !empty($citizen['owns_vehicle']) ? 'Memiliki kendaraan' : 'Tidak memiliki kendaraan',
            ],
        ],
    ];
}

function format_currency(float $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
