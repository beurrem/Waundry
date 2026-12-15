CREATE DATABASE  IF NOT EXISTS `waundry` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `waundry`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: waundry
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `detail_pesanan`
--

DROP TABLE IF EXISTS `detail_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pesanan` (
  `Id_Detail` int NOT NULL AUTO_INCREMENT,
  `Id_Pesanan` int NOT NULL,
  `Id_Tarif` int NOT NULL,
  `Kuantitas` decimal(8,2) NOT NULL,
  `Harga_Satuan` decimal(12,2) NOT NULL,
  `Subtotal` decimal(12,2) NOT NULL,
  `Catatan` text,
  PRIMARY KEY (`Id_Detail`),
  KEY `FK_Detail_Pesanan` (`Id_Pesanan`),
  KEY `FK_Detail_Tarif` (`Id_Tarif`),
  CONSTRAINT `FK_Detail_Pesanan` FOREIGN KEY (`Id_Pesanan`) REFERENCES `pesanan` (`Id_Pesanan`),
  CONSTRAINT `FK_Detail_Tarif` FOREIGN KEY (`Id_Tarif`) REFERENCES `tarif` (`Id_Tarif`),
  CONSTRAINT `Cek_Kuantitas_Detail` CHECK ((`Kuantitas` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pesanan`
--

LOCK TABLES `detail_pesanan` WRITE;
/*!40000 ALTER TABLE `detail_pesanan` DISABLE KEYS */;
INSERT INTO `detail_pesanan` VALUES (1,1,2,5.00,8000.00,40000.00,NULL),(2,2,1,3.50,6000.00,21000.00,NULL),(3,2,5,2.00,15000.00,30000.00,NULL),(4,3,13,1.00,35000.00,35000.00,'Sepatu putih'),(5,4,2,7.00,8000.00,56000.00,NULL),(6,4,10,3.00,10000.00,30000.00,NULL),(7,5,15,1.00,40000.00,40000.00,'Bed cover king'),(8,5,7,1.00,25000.00,25000.00,NULL),(9,6,4,4.00,12000.00,48000.00,NULL),(10,7,2,4.00,8000.00,32000.00,NULL),(11,8,12,2.00,27000.00,54000.00,NULL),(12,8,2,3.00,8000.00,24000.00,NULL),(13,9,14,4.50,9000.00,40500.00,NULL),(14,10,1,8.00,6000.00,48000.00,NULL),(15,10,9,4.00,7000.00,28000.00,NULL),(16,11,6,3.00,20000.00,60000.00,NULL),(17,12,18,1.00,50000.00,50000.00,NULL),(18,12,13,1.00,35000.00,35000.00,NULL),(19,13,2,6.00,8000.00,48000.00,NULL),(20,14,17,2.00,18000.00,36000.00,NULL),(21,15,16,5.00,12000.00,60000.00,NULL),(22,16,2,4.50,8000.00,36000.00,NULL),(23,16,11,1.00,20000.00,20000.00,NULL),(24,17,8,2.00,30000.00,60000.00,NULL),(25,17,9,2.00,7000.00,14000.00,NULL),(26,18,19,2.00,35000.00,70000.00,NULL),(27,19,1,10.00,6000.00,60000.00,NULL),(28,20,20,2.00,25000.00,50000.00,NULL),(29,20,4,3.00,12000.00,36000.00,NULL);
/*!40000 ALTER TABLE `detail_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_barang`
--

DROP TABLE IF EXISTS `jenis_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_barang` (
  `Id_Barang` int NOT NULL AUTO_INCREMENT,
  `Nama_Barang` varchar(50) NOT NULL,
  `Satuan` enum('Kg','Pcs','Pasang') NOT NULL,
  PRIMARY KEY (`Id_Barang`),
  UNIQUE KEY `Nama_Barang` (`Nama_Barang`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_barang`
--

LOCK TABLES `jenis_barang` WRITE;
/*!40000 ALTER TABLE `jenis_barang` DISABLE KEYS */;
INSERT INTO `jenis_barang` VALUES (1,'Pakaian','Kg'),(2,'Seprai','Pcs'),(3,'Selimut','Pcs'),(4,'Handuk','Pcs'),(5,'Jaket','Pcs'),(6,'Sepatu','Pasang'),(7,'Gorden','Kg'),(8,'Bed Cover','Pcs'),(9,'Karpet','Kg'),(10,'Bantal','Pcs');
/*!40000 ALTER TABLE `jenis_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `layanan`
--

DROP TABLE IF EXISTS `layanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `layanan` (
  `Id_Layanan` int NOT NULL AUTO_INCREMENT,
  `Nama_Layanan` varchar(50) NOT NULL,
  `Durasi_Hari` int NOT NULL DEFAULT '3',
  PRIMARY KEY (`Id_Layanan`),
  UNIQUE KEY `Nama_Layanan` (`Nama_Layanan`),
  CONSTRAINT `Cek_Durasi_Layanan` CHECK ((`Durasi_Hari` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `layanan`
--

LOCK TABLES `layanan` WRITE;
/*!40000 ALTER TABLE `layanan` DISABLE KEYS */;
INSERT INTO `layanan` VALUES (1,'Cuci Kering',2),(2,'Cuci Setrika',3),(3,'Setrika Saja',1),(4,'Cuci Express',1);
/*!40000 ALTER TABLE `layanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logistik`
--

DROP TABLE IF EXISTS `logistik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logistik` (
  `Id_Logistik` int NOT NULL AUTO_INCREMENT,
  `Id_Pesanan` int NOT NULL,
  `Id_Pegawai` int NOT NULL,
  `Kode_Logistik` varchar(20) NOT NULL,
  `Tanggal_Penerimaan` date NOT NULL,
  `Tanggal_Pengiriman` date DEFAULT NULL,
  `Tanggal_Pengambilan` date DEFAULT NULL,
  `Jenis_Pengiriman` enum('Diambil Sendiri','Diantar Kurir') NOT NULL DEFAULT 'Diambil Sendiri',
  `Alamat_Pengiriman` text,
  `Berat_Barang` decimal(6,2) DEFAULT NULL,
  `Jumlah_Item` int DEFAULT NULL,
  `Kondisi_Barang` enum('Baik','Rusak','Bermasalah') NOT NULL DEFAULT 'Baik',
  `Status_Logistik` enum('Diterima','Dalam Proses','Siap Dikirim','Dalam Pengiriman','Terkirim','Diambil') NOT NULL DEFAULT 'Diterima',
  `Catatan_Logistik` text,
  PRIMARY KEY (`Id_Logistik`),
  UNIQUE KEY `Id_Pesanan` (`Id_Pesanan`),
  UNIQUE KEY `Kode_Logistik` (`Kode_Logistik`),
  KEY `FK_Logistik_Pegawai` (`Id_Pegawai`),
  CONSTRAINT `FK_Logistik_Pegawai` FOREIGN KEY (`Id_Pegawai`) REFERENCES `pegawai` (`Id_Pegawai`),
  CONSTRAINT `FK_Logistik_Pesanan` FOREIGN KEY (`Id_Pesanan`) REFERENCES `pesanan` (`Id_Pesanan`),
  CONSTRAINT `Cek_Berat_Logistik` CHECK (((`Berat_Barang` is null) or (`Berat_Barang` > 0))),
  CONSTRAINT `Cek_Jumlah_Item_Logistik` CHECK (((`Jumlah_Item` is null) or (`Jumlah_Item` > 0)))
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logistik`
--

LOCK TABLES `logistik` WRITE;
/*!40000 ALTER TABLE `logistik` DISABLE KEYS */;
INSERT INTO `logistik` VALUES (1,1,4,'LG-0001','2026-11-02',NULL,'2026-11-05','Diambil Sendiri',NULL,5.00,12,'Baik','Diambil',NULL),(2,2,7,'LG-0002','2026-11-04','2026-11-07',NULL,'Diantar Kurir','Jl. Sarjana No. 45, Indralaya',7.50,9,'Baik','Terkirim',NULL),(3,3,5,'LG-0003','2026-11-06',NULL,'2026-11-09','Diambil Sendiri',NULL,1.20,1,'Baik','Diambil',NULL),(4,4,8,'LG-0004','2026-11-09','2026-11-12',NULL,'Diantar Kurir','Jl. Srijaya Negara No. 12, Bukit Besar, Palembang',8.50,22,'Baik','Terkirim',NULL),(5,5,6,'LG-0005','2026-11-12',NULL,'2026-11-16','Diambil Sendiri',NULL,4.30,2,'Baik','Diambil',NULL),(6,6,7,'LG-0006','2026-11-15','2026-11-18',NULL,'Diantar Kurir','Jl. Kapten A. Rivai No. 21, Palembang',4.00,8,'Baik','Terkirim',NULL),(7,8,8,'LG-0007','2026-11-20','2026-11-23',NULL,'Diantar Kurir','Jl. Sarjana No. 45, Indralaya',6.50,10,'Bermasalah','Terkirim','Satu kancing jaket lepas'),(8,9,5,'LG-0008','2026-11-24',NULL,'2026-11-26','Diambil Sendiri',NULL,4.50,3,'Baik','Diambil',NULL),(9,10,7,'LG-0009','2026-11-28','2026-12-01',NULL,'Diantar Kurir','Jl. Demang Lebar Daun No. 3, Palembang',9.00,20,'Baik','Terkirim',NULL),(10,11,4,'LG-0010','2026-12-01',NULL,NULL,'Diambil Sendiri',NULL,4.00,3,'Baik','Siap Dikirim','Menunggu diambil pelanggan'),(11,12,6,'LG-0011','2026-12-05',NULL,NULL,'Diambil Sendiri',NULL,3.00,2,'Baik','Dalam Proses',NULL),(12,13,8,'LG-0012','2026-12-05',NULL,NULL,'Diantar Kurir','Jl. Soekarno Hatta No. 55, Palembang',6.00,14,'Baik','Dalam Proses',NULL),(13,14,4,'LG-0013','2026-12-06',NULL,NULL,'Diambil Sendiri',NULL,1.80,2,'Baik','Diterima',NULL),(14,15,7,'LG-0014','2026-12-06',NULL,NULL,'Diantar Kurir','Jl. Musi Raya Utara No. 8, Palembang',5.00,1,'Baik','Diterima',NULL),(15,16,5,'LG-0015','2026-12-07',NULL,NULL,'Diambil Sendiri',NULL,5.50,8,'Baik','Diterima',NULL),(16,17,8,'LG-0016','2026-12-04',NULL,NULL,'Diantar Kurir','Jl. Raya Indralaya No. 5, Indralaya',4.50,4,'Baik','Dalam Proses',NULL),(17,20,7,'LG-0017','2026-12-06',NULL,NULL,'Diantar Kurir','Jl. Srijaya Negara No. 12, Bukit Besar, Palembang',5.50,5,'Baik','Siap Dikirim',NULL);
/*!40000 ALTER TABLE `logistik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pegawai`
--

DROP TABLE IF EXISTS `pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pegawai` (
  `Id_Pegawai` int NOT NULL AUTO_INCREMENT,
  `Nama_Pegawai` varchar(100) NOT NULL,
  `Jenis_Kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `No_Hp` varchar(15) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Alamat` text,
  `Tanggal_Masuk` date NOT NULL,
  `Jabatan` enum('Admin','Kasir','Operator Laundry','Kurir') NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL,
  `Status_Pegawai` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `Gaji_Pokok` decimal(12,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`Id_Pegawai`),
  UNIQUE KEY `No_Hp` (`No_Hp`),
  UNIQUE KEY `Username` (`Username`),
  UNIQUE KEY `Email` (`Email`),
  CONSTRAINT `Cek_Gaji_Pegawai` CHECK ((`Gaji_Pokok` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pegawai`
--

LOCK TABLES `pegawai` WRITE;
/*!40000 ALTER TABLE `pegawai` DISABLE KEYS */;
INSERT INTO `pegawai` VALUES (1,'Jamaludin','Laki-laki','081300000001','Jamaludin@waundry.id','Jl. Sarjana No. 10, Indralaya','2025-01-10','Admin','Jamal_admin','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',4500000.00),(2,'Siti','Perempuan','081300000002','siti@waundry.id','Jl. Kebun Bunga No. 4, Palembang','2025-02-01','Kasir','siti_kasir','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',3000000.00),(3,'Nabila','Perempuan','081300000003','nabil@waundry.id','Jl. Lintas Timur No. 7, Indralaya','2025-03-15','Kasir','nabila_kasir','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',3000000.00),(4,'Agus','Laki-laki','081300000004','agus@waundry.id','Jl. Sukabangun No. 15, Palembang','2025-02-20','Operator Laundry','agus_op','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',2800000.00),(5,'Rina Marlina','Perempuan','081300000005','rina.marlina@waundry.id','Jl. Nusantara No. 22, Indralaya','2025-04-01','Operator Laundry','rina_op','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',2800000.00),(6,'Hendra','Laki-laki','081300000006','hendra@waundry.id','Jl. Lorok Pakjo No. 3, Palembang','2025-06-05','Operator Laundry','hendra_op','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',2800000.00),(7,'Joko','Laki-laki','081300000007','joko@waundry.id','Jl. Raya Timbangan No. 18, Indralaya','2025-03-01','Kurir','joko_kurir','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',2800000.00),(8,'Andi','Laki-laki','081300000008',NULL,'Jl. Angkatan 45 No. 9, Palembang','2025-08-12','Kurir','andi_kurir','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',2800000.00),(9,'Maya Anggraini','Perempuan','081300000009','maya.anggraini@waundry.id','Jl. Dr. M. Isa No. 31, Palembang','2025-05-20','Kasir','maya_kasir','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Tidak Aktif',3000000.00),(10,'Eko','Laki-laki','081300000010','eko@waundry.id','Jl. Sarjana Blok B No. 12, Indralaya','2026-01-08','Operator Laundry','eko_op','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','Aktif',2800000.00);
/*!40000 ALTER TABLE `pegawai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggan`
--

DROP TABLE IF EXISTS `pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggan` (
  `Id_Pelanggan` int NOT NULL AUTO_INCREMENT,
  `Nama_Pelanggan` varchar(100) NOT NULL,
  `Jenis_Kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `No_Hp` varchar(15) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Username` varchar(50) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL,
  `Alamat` text,
  `Tanggal_Daftar` date NOT NULL DEFAULT (curdate()),
  `Jenis_Pelanggan` enum('Reguler','Member') NOT NULL DEFAULT 'Reguler',
  `Status_Pelanggan` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `Catatan` text,
  PRIMARY KEY (`Id_Pelanggan`),
  UNIQUE KEY `No_Hp` (`No_Hp`),
  UNIQUE KEY `Username` (`Username`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggan`
--

LOCK TABLES `pelanggan` WRITE;
/*!40000 ALTER TABLE `pelanggan` DISABLE KEYS */;
INSERT INTO `pelanggan` VALUES (1,'Dimas','Laki-laki','081234560001','dimas.aditya@mail.com','dimas_a','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Srijaya Negara No. 12, Bukit Besar, Palembang','2026-09-15','Member','Aktif','Pelanggan langganan'),(2,'Putri','Perempuan','081234560002','putri.m@mail.com','putri_m','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Sarjana No. 45, Indralaya','2026-09-20','Member','Aktif',NULL),(3,'Fajar','Laki-laki','081234560003','fajar.h@mail.com','fajar_h','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Kolonel H. Burlian Km 7, Palembang','2026-10-02','Reguler','Aktif',NULL),(4,'Nabila','Perempuan','081234560004','nabila.s@mail.com','nabila_s','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Nusantara No. 18, Indralaya','2026-10-05','Reguler','Aktif',NULL),(5,'Rafi','Laki-laki','081234560005','rafi.p@mail.com','rafi_p','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Kapten A. Rivai No. 21, Palembang','2026-10-08','Reguler','Aktif',NULL),(6,'Anisa','Perempuan','081234560006','anisa.r@mail.com','anisa_r','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. R. Sukamto No. 9, Palembang','2026-10-11','Reguler','Tidak Aktif','Pesanan dibatalkan'),(7,'Bayu','Laki-laki','081234560007','bayu.k@mail.com','bayu_k','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Lintas Timur No. 27, Indralaya','2026-10-15','Reguler','Aktif',NULL),(8,'Citra','Perempuan','081234560008','citra.l@mail.com','citra_l','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Demang Lebar Daun No. 3, Palembang','2026-10-20','Member','Aktif',NULL),(9,'Yoga','Laki-laki','081234560009',NULL,'yoga_s','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Raya Timbangan No. 17, Indralaya','2026-10-25','Reguler','Aktif',NULL),(10,'Dian','Perempuan','081234560010','dian.p@mail.com','dian_p','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Soekarno Hatta No. 55, Palembang','2026-11-01','Member','Aktif',NULL),(11,'Galih','Laki-laki','081234560011','galih.p@mail.com','galih_p','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Sarjana Blok A No. 30, Indralaya','2026-11-03','Reguler','Aktif',NULL),(12,'Lestari','Perempuan','081234560012','lestari.w@mail.com','lestari_w','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Musi Raya Utara No. 8, Palembang','2026-11-10','Reguler','Aktif',NULL),(13,'Taufik','Laki-laki','081234560013','taufik.h@mail.com','taufik_h','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Raya Indralaya No. 5, Indralaya','2026-11-15','Reguler','Aktif',NULL),(14,'Salsa','Perempuan','081234560014','salsa.a@mail.com','salsa_a','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Merdeka No. 6, Palembang','2026-11-20','Reguler','Aktif',NULL),(15,'Hendri','Laki-laki','081234560015',NULL,'hendri_g','9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c','Jl. Nusantara Blok C No. 4, Indralaya','2026-11-25','Reguler','Aktif',NULL);
/*!40000 ALTER TABLE `pelanggan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `Id_Pembayaran` int NOT NULL AUTO_INCREMENT,
  `Id_Pesanan` int NOT NULL,
  `Tanggal_Pembayaran` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Jumlah_Dibayar` decimal(12,2) NOT NULL,
  `Metode_Pembayaran` enum('Cash','Transfer','QRIS','E-Wallet') NOT NULL,
  `Status_Pembayaran` enum('Belum Dibayar','DP','Lunas','Gagal') NOT NULL DEFAULT 'Belum Dibayar',
  `Bukti_Pembayaran` varchar(255) DEFAULT NULL,
  `Catatan_Pembayaran` text,
  PRIMARY KEY (`Id_Pembayaran`),
  KEY `FK_Pembayaran_Pesanan` (`Id_Pesanan`),
  CONSTRAINT `FK_Pembayaran_Pesanan` FOREIGN KEY (`Id_Pesanan`) REFERENCES `pesanan` (`Id_Pesanan`),
  CONSTRAINT `Cek_Jumlah_Pembayaran` CHECK ((`Jumlah_Dibayar` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,'2026-11-02 10:15:00',40000.00,'Cash','Lunas',NULL,NULL),(2,2,'2026-11-04 11:30:00',51000.00,'Transfer','Lunas','bukti/trf_0002.jpg',NULL),(3,3,'2026-11-06 09:45:00',35000.00,'QRIS','Lunas','bukti/qris_0003.jpg',NULL),(4,4,'2026-11-09 14:20:00',86000.00,'E-Wallet','Lunas','bukti/ewallet_0004.jpg',NULL),(5,5,'2026-11-12 13:05:00',65000.00,'QRIS','Gagal','bukti/qris_0005a.jpg','Transaksi kedaluwarsa'),(6,5,'2026-11-12 13:12:00',65000.00,'QRIS','Lunas','bukti/qris_0005b.jpg','Bayar ulang'),(7,6,'2026-11-15 16:40:00',48000.00,'Cash','Lunas',NULL,NULL),(8,7,'2026-11-17 10:00:00',32000.00,'Transfer','Gagal','bukti/trf_0007.jpg','Dana tidak masuk, pesanan dibatalkan'),(9,8,'2026-11-20 12:10:00',78000.00,'Transfer','Lunas','bukti/trf_0008.jpg',NULL),(10,9,'2026-11-24 15:30:00',40500.00,'Cash','Lunas',NULL,NULL),(11,10,'2026-11-28 09:20:00',76000.00,'E-Wallet','Lunas','bukti/ewallet_0010.jpg',NULL),(12,11,'2026-12-01 10:50:00',60000.00,'QRIS','Lunas','bukti/qris_0011.jpg',NULL),(13,12,'2026-12-05 11:15:00',42500.00,'Transfer','DP','bukti/trf_0012.jpg','DP 50 persen'),(14,13,'2026-12-05 13:40:00',48000.00,'Cash','Lunas',NULL,NULL),(15,14,'2026-12-06 10:05:00',18000.00,'Cash','DP',NULL,'DP 50 persen'),(16,15,'2026-12-06 14:00:00',0.00,'Cash','Belum Dibayar',NULL,'Bayar saat ambil'),(17,16,'2026-12-07 09:30:00',56000.00,'E-Wallet','Lunas','bukti/ewallet_0016.jpg',NULL),(18,17,'2026-12-04 17:25:00',30000.00,'Cash','DP',NULL,NULL),(19,18,'2026-12-07 19:00:00',0.00,'Cash','Belum Dibayar',NULL,NULL),(20,19,'2026-12-07 19:10:00',0.00,'Cash','Belum Dibayar',NULL,NULL),(21,20,'2026-12-06 18:00:00',86000.00,'Transfer','Lunas','bukti/trf_0020.jpg',NULL);
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `Id_Pesanan` int NOT NULL AUTO_INCREMENT,
  `Kode_Pesanan` varchar(20) NOT NULL,
  `Id_Pelanggan` int NOT NULL,
  `Id_Pegawai` int DEFAULT NULL,
  `Tanggal_Masuk` date NOT NULL,
  `Estimasi_Selesai` date DEFAULT NULL,
  `Tanggal_Selesai` date DEFAULT NULL,
  `Total_Harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `Status_Pesanan` enum('Menunggu Konfirmasi','Diterima','Diproses','Siap Diambil','Diambil','Dibatalkan') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `Catatan_Pesanan` text,
  PRIMARY KEY (`Id_Pesanan`),
  UNIQUE KEY `Kode_Pesanan` (`Kode_Pesanan`),
  KEY `FK_Pesanan_Pelanggan` (`Id_Pelanggan`),
  KEY `FK_Pesanan_Pegawai` (`Id_Pegawai`),
  CONSTRAINT `FK_Pesanan_Pegawai` FOREIGN KEY (`Id_Pegawai`) REFERENCES `pegawai` (`Id_Pegawai`),
  CONSTRAINT `FK_Pesanan_Pelanggan` FOREIGN KEY (`Id_Pelanggan`) REFERENCES `pelanggan` (`Id_Pelanggan`),
  CONSTRAINT `Cek_Total_Pesanan` CHECK ((`Total_Harga` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES (1,'WD-2026-0001',1,2,'2026-11-02','2026-11-05','2026-11-05',40000.00,'Diambil',NULL),(2,'WD-2026-0002',2,3,'2026-11-04','2026-11-07','2026-11-07',51000.00,'Diambil','Diantar ke rumah'),(3,'WD-2026-0003',3,2,'2026-11-06','2026-11-09','2026-11-09',35000.00,'Diambil','Sepatu putih, ada noda di sol'),(4,'WD-2026-0004',1,3,'2026-11-09','2026-11-12','2026-11-12',86000.00,'Diambil',NULL),(5,'WD-2026-0005',4,2,'2026-11-12','2026-11-15','2026-11-16',65000.00,'Diambil','Bed cover ukuran king'),(6,'WD-2026-0006',5,9,'2026-11-15','2026-11-18','2026-11-18',48000.00,'Diambil',NULL),(7,'WD-2026-0007',6,3,'2026-11-17','2026-11-20',NULL,32000.00,'Dibatalkan','Dibatalkan, pembayaran gagal'),(8,'WD-2026-0008',2,2,'2026-11-20','2026-11-23','2026-11-23',78000.00,'Diambil',NULL),(9,'WD-2026-0009',7,9,'2026-11-24','2026-11-26','2026-11-26',40500.00,'Diambil','Gorden kamar'),(10,'WD-2026-0010',8,3,'2026-11-28','2026-12-01','2026-12-01',76000.00,'Diambil',NULL),(11,'WD-2026-0011',1,2,'2026-12-01','2026-12-04','2026-12-04',60000.00,'Diambil',NULL),(12,'WD-2026-0012',9,3,'2026-12-05','2026-12-08',NULL,85000.00,'Diproses','Sepatu 2 pasang'),(13,'WD-2026-0013',10,2,'2026-12-05','2026-12-08',NULL,48000.00,'Diproses',NULL),(14,'WD-2026-0014',11,3,'2026-12-06','2026-12-09',NULL,36000.00,'Diterima','Bantal ukuran besar'),(15,'WD-2026-0015',12,2,'2026-12-06','2026-12-09',NULL,60000.00,'Diterima','Karpet ruang tamu'),(16,'WD-2026-0016',2,3,'2026-12-07','2026-12-10',NULL,56000.00,'Diterima',NULL),(17,'WD-2026-0017',13,2,'2026-12-04','2026-12-07',NULL,74000.00,'Diproses','Selimut tebal'),(18,'WD-2026-0018',14,NULL,'2026-12-07','2026-12-10',NULL,70000.00,'Menunggu Konfirmasi','Pesanan dari aplikasi'),(19,'WD-2026-0019',15,NULL,'2026-12-07','2026-12-10',NULL,60000.00,'Menunggu Konfirmasi',NULL),(20,'WD-2026-0020',1,3,'2026-12-06','2026-12-07',NULL,86000.00,'Diproses','Layanan express');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tarif`
--

DROP TABLE IF EXISTS `tarif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tarif` (
  `Id_Tarif` int NOT NULL AUTO_INCREMENT,
  `Id_Barang` int NOT NULL,
  `Id_Layanan` int NOT NULL,
  `Harga` decimal(12,2) NOT NULL,
  PRIMARY KEY (`Id_Tarif`),
  UNIQUE KEY `UK_Barang_Layanan` (`Id_Barang`,`Id_Layanan`),
  KEY `FK_Tarif_Layanan` (`Id_Layanan`),
  CONSTRAINT `FK_Tarif_Jenis_Barang` FOREIGN KEY (`Id_Barang`) REFERENCES `jenis_barang` (`Id_Barang`),
  CONSTRAINT `FK_Tarif_Layanan` FOREIGN KEY (`Id_Layanan`) REFERENCES `layanan` (`Id_Layanan`),
  CONSTRAINT `Cek_Harga_Tarif` CHECK ((`Harga` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tarif`
--

LOCK TABLES `tarif` WRITE;
/*!40000 ALTER TABLE `tarif` DISABLE KEYS */;
INSERT INTO `tarif` VALUES (1,1,1,6000.00),(2,1,2,8000.00),(3,1,3,5000.00),(4,1,4,12000.00),(5,2,1,15000.00),(6,2,2,20000.00),(7,3,1,25000.00),(8,3,2,30000.00),(9,4,1,7000.00),(10,4,2,10000.00),(11,5,1,20000.00),(12,5,2,27000.00),(13,6,1,35000.00),(14,7,1,9000.00),(15,8,1,40000.00),(16,9,1,12000.00),(17,10,1,18000.00),(18,6,4,50000.00),(19,5,4,35000.00),(20,2,4,25000.00),(21,10,2,22000.00);
/*!40000 ALTER TABLE `tarif` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'waundry'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-14 18:00:14
