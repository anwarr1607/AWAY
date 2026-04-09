-- ============================================
-- DATABASE: pembayaran_spp
-- UKK RPL 2022/2023
-- ============================================

CREATE DATABASE IF NOT EXISTS pembayaran_spp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pembayaran_spp;

-- Tabel kelas
CREATE TABLE kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(20) NOT NULL,
    tingkat ENUM('X','XI','XII') NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel petugas
CREATE TABLE petugas (
    id_petugas INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
    no_hp VARCHAR(15),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel siswa
CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    id_kelas INT NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(15),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON UPDATE CASCADE
);

-- Tabel spp (tarif per tahun ajaran & kelas)
CREATE TABLE spp (
    id_spp INT AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran VARCHAR(10) NOT NULL,
    id_kelas INT NOT NULL,
    nominal DECIMAL(10,2) NOT NULL,
    keterangan VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON UPDATE CASCADE
);

-- Tabel pembayaran_spp
CREATE TABLE pembayaran_spp (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT NOT NULL,
    id_petugas INT NOT NULL,
    id_spp INT NOT NULL,
    bulan TINYINT NOT NULL COMMENT '1=Januari..12=Desember',
    tahun YEAR NOT NULL,
    nominal DECIMAL(10,2) NOT NULL,
    tanggal_bayar DATE NOT NULL,
    keterangan VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON UPDATE CASCADE,
    FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas) ON UPDATE CASCADE,
    FOREIGN KEY (id_spp) REFERENCES spp(id_spp) ON UPDATE CASCADE,
    UNIQUE KEY unique_bayar (id_siswa, bulan, tahun)
);

-- ============================================
-- STORED PROCEDURE
-- ============================================

DELIMITER $$

-- Procedure: tambah pembayaran dengan commit/rollback
CREATE PROCEDURE sp_bayar_spp(
    IN p_id_siswa INT,
    IN p_id_petugas INT,
    IN p_id_spp INT,
    IN p_bulan TINYINT,
    IN p_tahun YEAR,
    IN p_nominal DECIMAL(10,2),
    IN p_tanggal DATE,
    IN p_keterangan VARCHAR(200),
    OUT p_result VARCHAR(100)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_result = 'ERROR: Transaksi gagal';
    END;

    START TRANSACTION;

    -- Cek apakah sudah bayar bulan ini
    IF EXISTS (SELECT 1 FROM pembayaran_spp WHERE id_siswa=p_id_siswa AND bulan=p_bulan AND tahun=p_tahun) THEN
        SET p_result = 'ERROR: Sudah dibayar bulan ini';
        ROLLBACK;
    ELSE
        INSERT INTO pembayaran_spp (id_siswa, id_petugas, id_spp, bulan, tahun, nominal, tanggal_bayar, keterangan)
        VALUES (p_id_siswa, p_id_petugas, p_id_spp, p_bulan, p_tahun, p_nominal, p_tanggal, p_keterangan);
        COMMIT;
        SET p_result = 'SUCCESS';
    END IF;
END$$

-- Procedure: laporan pembayaran per periode
CREATE PROCEDURE sp_laporan_pembayaran(
    IN p_bulan TINYINT,
    IN p_tahun YEAR,
    IN p_id_kelas INT
)
BEGIN
    SELECT
        p.id_pembayaran,
        s.nis,
        s.nama AS nama_siswa,
        k.nama_kelas,
        sp.tahun_ajaran,
        p.bulan,
        p.tahun,
        p.nominal,
        p.tanggal_bayar,
        pt.nama AS nama_petugas
    FROM pembayaran_spp p
    JOIN siswa s ON p.id_siswa = s.id_siswa
    JOIN kelas k ON s.id_kelas = k.id_kelas
    JOIN spp sp ON p.id_spp = sp.id_spp
    JOIN petugas pt ON p.id_petugas = pt.id_petugas
    WHERE (p_bulan IS NULL OR p.bulan = p_bulan)
      AND (p_tahun IS NULL OR p.tahun = p_tahun)
      AND (p_id_kelas IS NULL OR s.id_kelas = p_id_kelas)
    ORDER BY p.tanggal_bayar DESC;
END$$

-- ============================================
-- FUNCTION
-- ============================================

-- Function: cek status bayar siswa bulan tertentu
CREATE FUNCTION fn_status_bayar(p_id_siswa INT, p_bulan TINYINT, p_tahun YEAR)
RETURNS VARCHAR(10)
DETERMINISTIC
BEGIN
    DECLARE v_count INT;
    SELECT COUNT(*) INTO v_count FROM pembayaran_spp
    WHERE id_siswa=p_id_siswa AND bulan=p_bulan AND tahun=p_tahun;
    RETURN IF(v_count > 0, 'LUNAS', 'BELUM');
END$$

-- Function: total pembayaran siswa dalam setahun
CREATE FUNCTION fn_total_bayar_siswa(p_id_siswa INT, p_tahun YEAR)
RETURNS DECIMAL(12,2)
DETERMINISTIC
BEGIN
    DECLARE v_total DECIMAL(12,2);
    SELECT COALESCE(SUM(nominal),0) INTO v_total
    FROM pembayaran_spp WHERE id_siswa=p_id_siswa AND tahun=p_tahun;
    RETURN v_total;
END$$

-- ============================================
-- TRIGGER
-- ============================================

-- Trigger: log setiap pembayaran baru
CREATE TABLE IF NOT EXISTS log_pembayaran (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_pembayaran INT,
    aksi VARCHAR(20),
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT
);

CREATE TRIGGER trg_after_bayar
AFTER INSERT ON pembayaran_spp
FOR EACH ROW
BEGIN
    INSERT INTO log_pembayaran (id_pembayaran, aksi, keterangan)
    VALUES (NEW.id_pembayaran, 'INSERT',
        CONCAT('Siswa ID:', NEW.id_siswa, ' bayar bulan:', NEW.bulan, '/', NEW.tahun));
END$$

DELIMITER ;

-- ============================================
-- DATA AWAL
-- ============================================

INSERT INTO kelas (nama_kelas, tingkat, jurusan) VALUES
('X RPL 1','X','Rekayasa Perangkat Lunak'),
('X RPL 2','X','Rekayasa Perangkat Lunak'),
('XI RPL 1','XI','Rekayasa Perangkat Lunak'),
('XI RPL 2','XI','Rekayasa Perangkat Lunak'),
('XII RPL 1','XII','Rekayasa Perangkat Lunak'),
('XII RPL 2','XII','Rekayasa Perangkat Lunak');

-- Password: admin123 (bcrypt)
INSERT INTO petugas (nama, username, password, role) VALUES
('Administrator','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Budi Santoso','budi','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','petugas');

-- Password: siswa123 (bcrypt)
INSERT INTO siswa (nis, nama, id_kelas, username, password, alamat) VALUES
('2223001','Ahmad Fauzi',1,'ahmad','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Jl. Merdeka No.1'),
('2223002','Siti Rahayu',1,'siti','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Jl. Sudirman No.5'),
('2223003','Rizky Pratama',2,'rizky','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Jl. Diponegoro No.3');

INSERT INTO spp (tahun_ajaran, id_kelas, nominal, keterangan) VALUES
('2022/2023',1,150000,'SPP Kelas X RPL 1'),
('2022/2023',2,150000,'SPP Kelas X RPL 2'),
('2022/2023',3,175000,'SPP Kelas XI RPL 1'),
('2022/2023',4,175000,'SPP Kelas XI RPL 2'),
('2022/2023',5,200000,'SPP Kelas XII RPL 1'),
('2022/2023',6,200000,'SPP Kelas XII RPL 2');
