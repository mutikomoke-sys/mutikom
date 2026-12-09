-- Tambahan modul kartu ujian siswa
USE db_sekolah;
CREATE TABLE IF NOT EXISTS kartu_ujian (
 id INT AUTO_INCREMENT PRIMARY KEY,
 siswa_id INT NOT NULL,
 pelatihan_id INT NOT NULL,
 nomor_kartu VARCHAR(40) NOT NULL UNIQUE,
 token_ujian VARCHAR(20) NOT NULL,
 tanggal_ujian DATE NOT NULL,
 jam_mulai TIME NOT NULL,
 jam_selesai TIME NOT NULL,
 ruang VARCHAR(60) NOT NULL,
 nomor_peserta VARCHAR(30) NOT NULL,
 dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unik_kartu_siswa_pelatihan (siswa_id,pelatihan_id),
 CONSTRAINT fk_kartu_siswa FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE ON UPDATE CASCADE,
 CONSTRAINT fk_kartu_pelatihan FOREIGN KEY (pelatihan_id) REFERENCES jenis_pelatihan(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
