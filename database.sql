CREATE DATABASE IF NOT EXISTS db_sekolah
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sekolah;

CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jk ENUM('Laki-laki','Perempuan') NOT NULL,
    tempat_lahir VARCHAR(60) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    kelas VARCHAR(30) NOT NULL,
    jurusan VARCHAR(60) DEFAULT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Hadir','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir',
    keterangan VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unik_absensi_siswa_tanggal (siswa_id, tanggal),
    CONSTRAINT fk_absensi_siswa FOREIGN KEY (siswa_id)
        REFERENCES siswa(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- MODUL UJIAN BERDASARKAN JENIS PELATIHAN
CREATE TABLE IF NOT EXISTS jenis_pelatihan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE,
    keterangan VARCHAR(255) DEFAULT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS soal_ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelatihan_id INT NOT NULL,
    pertanyaan TEXT NOT NULL,
    opsi_a VARCHAR(500) NOT NULL,
    opsi_b VARCHAR(500) NOT NULL,
    opsi_c VARCHAR(500) NOT NULL,
    opsi_d VARCHAR(500) NOT NULL,
    kunci ENUM('A','B','C','D') NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_soal_pelatihan (pelatihan_id),
    CONSTRAINT fk_soal_pelatihan FOREIGN KEY (pelatihan_id)
      REFERENCES jenis_pelatihan(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hasil_ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    pelatihan_id INT NOT NULL,
    total_soal INT NOT NULL,
    jawaban_benar INT NOT NULL,
    jawaban_salah INT NOT NULL,
    tidak_dijawab INT NOT NULL,
    nilai DECIMAL(5,2) NOT NULL,
    tanggal_ujian TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_hasil_siswa (siswa_id),
    INDEX idx_hasil_pelatihan (pelatihan_id),
    CONSTRAINT fk_hasil_siswa FOREIGN KEY (siswa_id)
      REFERENCES siswa(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_hasil_pelatihan FOREIGN KEY (pelatihan_id)
      REFERENCES jenis_pelatihan(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_hasil_ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hasil_id INT NOT NULL,
    soal_id INT NOT NULL,
    jawaban_siswa ENUM('A','B','C','D') DEFAULT NULL,
    benar TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_detail_hasil FOREIGN KEY (hasil_id)
      REFERENCES hasil_ujian(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_detail_soal FOREIGN KEY (soal_id)
      REFERENCES soal_ujian(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;


-- AKUN LOGIN ADMIN DAN SISWA
CREATE TABLE IF NOT EXISTS akun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','siswa') NOT NULL,
    siswa_id INT DEFAULT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_akun_siswa FOREIGN KEY (siswa_id)
      REFERENCES siswa(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Login awal administrator: username admin, password admin12345
INSERT INTO akun (username,password_hash,role,siswa_id,nama_lengkap)
VALUES ('admin','$2y$12$lJLjFN/8p.4RM/kWPU5hfuLlsxLJ.VRzID8Z69R5HE8mYLB4MPTCy','admin',NULL,'Administrator')
ON DUPLICATE KEY UPDATE username=username;
