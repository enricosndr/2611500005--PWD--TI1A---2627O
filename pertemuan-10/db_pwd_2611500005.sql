-- P10 - database and one-table sample data for Enrico Sandra (2611500005).
-- Import this file in MySQL/phpMyAdmin to recreate the database and its sample row.

CREATE DATABASE IF NOT EXISTS `db_pwd_2611500005`;
USE `db_pwd_2611500005`;

CREATE TABLE IF NOT EXISTS `tbl_kontak_2611500005` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(50),
    `email` VARCHAR(255),
    `semester` TINYINT,
    `tanggal` DATE,
    `jenis_pesan` VARCHAR(20),
    `minat` VARCHAR(50),
    `prodi` VARCHAR(2),
    `pesan` VARCHAR(300),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Representative contact data from the P10 module, not a profile record.
INSERT INTO `tbl_kontak_2611500005`
    (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`)
VALUES
    ('Andi', 'andi@example.com', 2, '2026-11-15', 'pertanyaan', 'HTML, CSS', 'TI', 'Saya ingin belajar pemrograman web.');
