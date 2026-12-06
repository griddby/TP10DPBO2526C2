CREATE DATABASE IF NOT EXISTS PetHotel;
USE PetHotel;

CREATE TABLE IF NOT EXISTS pemilik (
    id_pemilik INT NOT NULL AUTO_INCREMENT,
    nama_pemilik VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    PRIMARY KEY (id_pemilik)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS hewan (
    id_hewan INT NOT NULL AUTO_INCREMENT,
    id_pemilik INT NOT NULL,
    nama_hewan VARCHAR(100) NOT NULL,
    jenis_hewan ENUM('Kucing', 'Anjing', 'Kelinci', 'Hamster') NOT NULL,
    PRIMARY KEY (id_hewan),
    CONSTRAINT fk_pemilik FOREIGN KEY (id_pemilik) REFERENCES pemilik (id_pemilik) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kamar (
    id_kamar INT NOT NULL AUTO_INCREMENT,
    kode_kamar VARCHAR(50) NOT NULL,
    jenis_hewan ENUM('Kucing', 'Anjing', 'Kelinci', 'Hamster') NOT NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    status_kamar ENUM('Tersedia', 'Terisi') NOT NULL DEFAULT 'Tersedia',
    PRIMARY KEY (id_kamar),
    UNIQUE KEY (kode_kamar)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS penitipan (
    id_penitipan INT NOT NULL AUTO_INCREMENT,
    id_hewan INT NOT NULL,
    id_kamar INT NOT NULL,
    tanggal_masuk DATE NOT NULL,
    tanggal_keluar DATE NOT NULL,
    status_penitipan ENUM('Dipesan', 'Berlangsung', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Dipesan',
    PRIMARY KEY (id_penitipan),
    CONSTRAINT fk_hewan FOREIGN KEY (id_hewan) REFERENCES hewan (id_hewan) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_kamar FOREIGN KEY (id_kamar) REFERENCES kamar (id_kamar) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pemilik (nama_pemilik, no_hp) VALUES
('Andi Pratama', '081234567801'),
('Siti Rahma', '081234567802'),
('Budi Santoso', '081234567803'),
('Dina Permata', '081234567804'),
('Rizky Maulana', '081234567805'),
('Nadia Putri', '081234567806');

INSERT INTO hewan (id_pemilik, nama_hewan, jenis_hewan) VALUES
(1, 'Milo', 'Kucing'),
(2, 'Max', 'Anjing'),
(3, 'Luna', 'Kelinci'),
(4, 'Coco', 'Hamster'),
(5, 'Oren', 'Kucing'),
(6, 'Buddy', 'Anjing');

INSERT INTO kamar (kode_kamar, jenis_hewan, harga_per_hari, status_kamar) VALUES
('KCG-01', 'Kucing', 50000, 'Terisi'),
('KCG-02', 'Kucing', 50000, 'Tersedia'),
('AJG-01', 'Anjing', 75000, 'Terisi'),
('AJG-02', 'Anjing', 75000, 'Tersedia'),
('KLC-01', 'Kelinci', 40000, 'Tersedia'),
('HMS-01', 'Hamster', 25000, 'Tersedia');

INSERT INTO penitipan (id_hewan, id_kamar, tanggal_masuk, tanggal_keluar, status_penitipan) VALUES
(1, 1, '2026-12-01', '2026-12-05', 'Berlangsung'),
(2, 3, '2026-12-02', '2026-12-06', 'Berlangsung'),
(3, 5, '2026-11-20', '2026-11-23', 'Selesai'),
(4, 6, '2026-12-10', '2026-12-13', 'Dipesan'),
(5, 2, '2026-11-22', '2026-11-25', 'Selesai'),
(6, 4, '2026-12-12', '2026-12-15', 'Dipesan');