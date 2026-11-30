CREATE DATABASE IF NOT EXISTS reservasi_ruangan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE reservasi_ruangan;

DROP TABLE IF EXISTS reservasi;
DROP TABLE IF EXISTS ruangan;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(30) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_nama (nama)
) ENGINE=InnoDB;

CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id       INT UNSIGNED NOT NULL,
  nama          VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  aktif         TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ruangan (
  id_ruangan   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_ruangan VARCHAR(100) NOT NULL,
  kapasitas    INT UNSIGNED NOT NULL,
  lokasi       VARCHAR(100) NOT NULL,
  status       ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (id_ruangan)
) ENGINE=InnoDB;

CREATE TABLE reservasi (
  id_reservasi INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_ruangan   INT UNSIGNED NOT NULL,
  nama_pemohon VARCHAR(100) NOT NULL,
  instansi     VARCHAR(100) NOT NULL,
  kegiatan     VARCHAR(200) NOT NULL,
  tanggal      DATE NOT NULL,
  jam_mulai    TIME NOT NULL,
  jam_selesai  TIME NOT NULL,
  status       ENUM('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  PRIMARY KEY (id_reservasi),
  KEY idx_reservasi_jadwal (id_ruangan, tanggal),
  CONSTRAINT fk_reservasi_ruangan FOREIGN KEY (id_ruangan) REFERENCES ruangan(id_ruangan)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_reservasi_jam CHECK (jam_selesai > jam_mulai)
) ENGINE=InnoDB;

INSERT INTO roles (id, nama) VALUES (1, 'admin'), (2, 'petugas');

INSERT INTO users (id, role_id, nama, username, password_hash, aktif) VALUES
(1, 1, 'Satria', 'satria', '$2y$10$96ZbNFfNwDTdGgfln0mvZujtsIyYzFj7pl2bMaqqSmPZEla9gskiO', 1),
(2, 2, 'Bima', 'bima', '$2y$10$jf7UchP4zbgSOXnhWMN8iuDoapCswpPEYC1egydlSFWconEHHznc2', 1);

INSERT INTO ruangan (id_ruangan, nama_ruangan, kapasitas, lokasi, status) VALUES
(1, 'Ruang Seminar', 100, 'Gedung A Lantai 1', 'aktif'),
(2, 'Laboratorium Komputer 1', 40, 'Gedung B Lantai 2', 'aktif'),
(3, 'Ruang Rapat', 20, 'Gedung A Lantai 2', 'aktif');

INSERT INTO reservasi (id_reservasi, id_ruangan, nama_pemohon, instansi, kegiatan, tanggal, jam_mulai, jam_selesai, status) VALUES
(1, 1, 'Andi Pratama', 'HIMA Informatika', 'Seminar Teknologi', '2026-11-20', '09:00:00', '12:00:00', 'disetujui'),
(2, 2, 'Siti Rahma', 'Prodi Informatika', 'Praktikum Pengganti', '2026-11-21', '13:00:00', '15:00:00', 'menunggu'),
(3, 3, 'Budi Santoso', 'BEM', 'Rapat Koordinasi', '2026-11-22', '10:00:00', '11:30:00', 'ditolak');
