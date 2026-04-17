CREATE DATABASE IF NOT EXISTS bantuan_pemerintah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bantuan_pemerintah;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    role ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin',
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE admins
ADD COLUMN IF NOT EXISTS role ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin' AFTER username;

CREATE TABLE IF NOT EXISTS citizens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik CHAR(16) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    address TEXT NOT NULL,
    district VARCHAR(100) NOT NULL,
    monthly_income DECIMAL(12,2) NOT NULL DEFAULT 0,
    dependents INT NOT NULL DEFAULT 0,
    house_condition ENUM('sangat_tidak_layak', 'tidak_layak', 'cukup', 'layak') NOT NULL,
    employment_status ENUM('tidak_bekerja', 'informal', 'kontrak', 'tetap') NOT NULL,
    vulnerable_group TINYINT(1) NOT NULL DEFAULT 0,
    owns_vehicle TINYINT(1) NOT NULL DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO admins (full_name, username, role, password)
VALUES
('Administrator Sistem', 'admin', 'super_admin', '$2y$10$001Hv62I90EW4HvCPNlxQOm395h9YnPVFmywOOo4SUzNHb48KaDY2'),
('Admin Operasional', 'petugas', 'admin', '$2y$10$g.1yvRuDOx0FEeAshORPPOBPVLNRniM1gtyDE3VawSNl72EUSbvGW')
ON DUPLICATE KEY UPDATE
full_name = VALUES(full_name),
role = VALUES(role),
password = VALUES(password);

INSERT INTO citizens (nik, full_name, address, district, monthly_income, dependents, house_condition, employment_status, vulnerable_group, owns_vehicle, notes)
VALUES
('3174010101010001', 'Siti Aminah', 'Jl. Melati No. 12', 'Kelurahan Harapan', 1200000, 4, 'tidak_layak', 'informal', 1, 0, 'Janda dengan dua anak sekolah'),
('3174010101010002', 'Budi Santoso', 'Jl. Cempaka No. 4', 'Kelurahan Maju', 3200000, 2, 'cukup', 'kontrak', 0, 1, 'Masih membutuhkan verifikasi lapangan'),
('3174010101010003', 'Rahmawati', 'Jl. Pahlawan No. 8', 'Kelurahan Sejahtera', 900000, 5, 'sangat_tidak_layak', 'tidak_bekerja', 1, 0, 'Lansia tinggal bersama cucu')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);
