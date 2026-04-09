USE pembayaran_spp;

FLUSH TABLES;

DROP PROCEDURE IF EXISTS sp_bayar_spp;
DROP PROCEDURE IF EXISTS sp_laporan_pembayaran;
DROP FUNCTION IF EXISTS fn_status_bayar;
DROP FUNCTION IF EXISTS fn_total_bayar_siswa;
DROP TRIGGER IF EXISTS trg_after_bayar;

DELIMITER $$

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

CREATE FUNCTION fn_status_bayar(p_id_siswa INT, p_bulan TINYINT, p_tahun YEAR)
RETURNS VARCHAR(10)
DETERMINISTIC
BEGIN
    DECLARE v_count INT;
    SELECT COUNT(*) INTO v_count FROM pembayaran_spp
    WHERE id_siswa=p_id_siswa AND bulan=p_bulan AND tahun=p_tahun;
    RETURN IF(v_count > 0, 'LUNAS', 'BELUM');
END$$

CREATE FUNCTION fn_total_bayar_siswa(p_id_siswa INT, p_tahun YEAR)
RETURNS DECIMAL(12,2)
DETERMINISTIC
BEGIN
    DECLARE v_total DECIMAL(12,2);
    SELECT COALESCE(SUM(nominal),0) INTO v_total
    FROM pembayaran_spp WHERE id_siswa=p_id_siswa AND tahun=p_tahun;
    RETURN v_total;
END$$

CREATE TRIGGER trg_after_bayar
AFTER INSERT ON pembayaran_spp
FOR EACH ROW
BEGIN
    INSERT INTO log_pembayaran (id_pembayaran, aksi, keterangan)
    VALUES (NEW.id_pembayaran, 'INSERT',
        CONCAT('Siswa ID:', NEW.id_siswa, ' bayar bulan:', NEW.bulan, '/', NEW.tahun));
END$$

DELIMITER ;
