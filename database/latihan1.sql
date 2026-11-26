-- Database: latihan1
-- Tabel data_barang untuk Praktikum 9 PHP Modular
-- Identitas: Kartika Juliana Sasongko (312310267) - TI.25.1D

CREATE DATABASE IF NOT EXISTS `latihan1` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `latihan1`;

DROP TABLE IF EXISTS `data_barang`;
CREATE TABLE `data_barang` (
  `id_barang` int(10) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(30) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `harga_beli` decimal(10,0) NOT NULL,
  `harga_jual` decimal(10,0) NOT NULL,
  `stok` int(4) NOT NULL,
  PRIMARY KEY (`id_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `data_barang` (`id_barang`, `kategori`, `nama`, `gambar`, `harga_beli`, `harga_jual`, `stok`) VALUES
(1, 'Elektronik', 'HP Samsung Android', 'hp_samsung.jpg', 2000000, 2400000, 5),
(2, 'Elektronik', 'HP Xiaomi Android', 'hp_xiaomi.jpg', 1000000, 1400000, 5),
(3, 'Elektronik', 'HP OPPO Android', 'hp_oppo.jpg', 1800000, 2300000, 5);
