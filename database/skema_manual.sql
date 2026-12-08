CREATE DATABASE IF NOT EXISTS sim_bank_sampah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sim_bank_sampah;

CREATE TABLE IF NOT EXISTS nasabah (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_buku VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    lingkungan_rt VARCHAR(15) NOT NULL,
    no_telepon VARCHAR(20) NULL,
    saldo_tabungan DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori_sampah (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_jenis VARCHAR(16) NOT NULL UNIQUE,
    nama_jenis VARCHAR(80) NOT NULL,
    kelompok_material VARCHAR(40) NOT NULL,
    harga_dasar_kg DECIMAL(10, 2) NOT NULL,
    persen_potongan_sortir DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS setoran_sampah (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nasabah_id BIGINT UNSIGNED NOT NULL,
    kategori_sampah_id BIGINT UNSIGNED NOT NULL,
    tanggal_setor DATE NOT NULL,
    berat_kotor_kg DECIMAL(8, 2) NOT NULL,
    berat_bersih_kg DECIMAL(8, 2) NOT NULL,
    harga_satuan_bersih DECIMAL(10, 2) NOT NULL,
    nilai_kredit DECIMAL(12, 2) NOT NULL,
    catatan_petugas VARCHAR(180) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_setoran_nasabah FOREIGN KEY (nasabah_id) REFERENCES nasabah(id) ON DELETE CASCADE,
    CONSTRAINT fk_setoran_kategori FOREIGN KEY (kategori_sampah_id) REFERENCES kategori_sampah(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS penarikan_saldo (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nasabah_id BIGINT UNSIGNED NOT NULL,
    tanggal_tarik DATE NOT NULL,
    nominal_tarik DECIMAL(12, 2) NOT NULL,
    keterangan VARCHAR(150) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_tarik_nasabah FOREIGN KEY (nasabah_id) REFERENCES nasabah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO nasabah (nomor_buku, nama_lengkap, lingkungan_rt, no_telepon, saldo_tabungan, aktif) VALUES
('BSW-07-001', 'Rahmawati Siregar', 'RT 03 / RW 07', '081265004120', 48500.00, 1),
('BSW-07-002', 'Hendrik Nasution', 'RT 01 / RW 07', '081370221984', 31200.00, 1),
('BSW-07-003', 'Nurhaliza Lubis', 'RT 05 / RW 07', '085261883409', 15000.00, 1);

INSERT INTO kategori_sampah (kode_jenis, nama_jenis, kelompok_material, harga_dasar_kg, persen_potongan_sortir) VALUES
('PLK-PET01', 'Botol Plastik PET Bening', 'Plastik Daur Ulang', 4200.00, 5.00),
('PLK-HDPE2', 'Jerigen dan Tutup Botol HDPE', 'Plastik Daur Ulang', 3600.00, 5.00),
('KRT-KRD01', 'Kardus Cokelat Kering', 'Kertas dan Karton', 2300.00, 8.00),
('KRT-HVS02', 'Arsip Kertas HVS Putih', 'Kertas dan Karton', 2800.00, 4.00),
('LGM-ALM01', 'Kaleng Minuman Aluminium', 'Logam dan Kaleng', 11500.00, 2.00),
('ORG-KMP01', 'Sisa Sayur Bahan Kompos', 'Organik Kompos', 800.00, 15.00);
