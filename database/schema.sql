-- Database untuk Sistem Patroli Keamanan Kampus UNUJA
CREATE DATABASE IF NOT EXISTS sistem_patroli_kampus;
USE sistem_patroli_kampus;

-- Tabel Petugas Keamanan
CREATE TABLE petugas_keamanan (
    id_petugas INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_petugas VARCHAR(100) NOT NULL,
    shift VARCHAR(20) NOT NULL
);

-- Tabel Lokasi Patroli
CREATE TABLE lokasi_patroli (
    id_lokasi INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_lokasi VARCHAR(100) NOT NULL UNIQUE
);

-- Tabel Patroli
CREATE TABLE patroli (
    id_patroli INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT(11) NOT NULL,
    id_lokasi INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    jam TIME NOT NULL,
    kondisi ENUM('Aman','Waspada','Bermasalah') NOT NULL,
    FOREIGN KEY (id_petugas) REFERENCES petugas_keamanan(id_petugas),
    FOREIGN KEY (id_lokasi) REFERENCES lokasi_patroli(id_lokasi)
);

-- Tabel Kejadian
CREATE TABLE kejadian (
    id_kejadian INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_patroli INT(11) NOT NULL,
    keterangan TEXT NOT NULL,
    tindakan VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_patroli) REFERENCES patroli(id_patroli)
);
