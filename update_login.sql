USE db_sekolah;
CREATE TABLE IF NOT EXISTS akun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','siswa') NOT NULL,
    siswa_id INT DEFAULT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_akun_siswa FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
INSERT INTO akun (username,password_hash,role,siswa_id,nama_lengkap)
VALUES ('admin','$2y$12$lJLjFN/8p.4RM/kWPU5hfuLlsxLJ.VRzID8Z69R5HE8mYLB4MPTCy','admin',NULL,'Administrator')
ON DUPLICATE KEY UPDATE username=username;
