-- Jalankan pada database db_sekolah setelah mengimpor database.sql
CREATE TABLE IF NOT EXISTS sertifikat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hasil_id INT NOT NULL UNIQUE,
  nomor_sertifikat VARCHAR(60) NOT NULL UNIQUE,
  nama_pimpinan VARCHAR(120) NOT NULL,
  jabatan_pimpinan VARCHAR(120) NOT NULL DEFAULT 'Pimpinan',
  file_ttd VARCHAR(255) DEFAULT NULL,
  tanggal_terbit DATE NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sertifikat_hasil FOREIGN KEY (hasil_id)
    REFERENCES hasil_ujian(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
