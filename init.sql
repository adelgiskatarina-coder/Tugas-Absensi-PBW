CREATE DATABASE IF NOT EXISTS absensi_ukri;
USE absensi_ukri;

CREATE TABLE absensi_ukri (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    npm VARCHAR(20) NOT NULL,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    status_kehadiran VARCHAR(20) NOT NULL,
    bukti_foto VARCHAR(255) DEFAULT NULL
);