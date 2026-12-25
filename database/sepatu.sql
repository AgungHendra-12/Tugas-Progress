/*
SQLyog Ultimate v12.4.3 (64 bit)
MySQL - 10.4.32-MariaDB : Database - sepatu
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`sepatu` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `sepatu`;

/*Table structure for table `brand` */

DROP TABLE IF EXISTS `brand`;

CREATE TABLE `brand` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `id_kategori` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `brand_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `brand` */

insert  into `brand`(`id`,`nama`,`keterangan`,`gambar`,`id_kategori`) values 
(9,'Asics','Didirikan oleh Kihachiro Onitsuka dengan nama Onitsuka Co. Ltd. Nama ASICS berasal dari motto Latin: Anima Sana In Corpore Sano (“jiwa yang sehat dalam tubuh yang sehat”). Terkenal dengan sepatu lari yang fokus pada stabilitas dan kenyamanan.','../img/asicsfoto.jpg',6),
(10,'New Balance','Awalnya membuat sol sepatu ortopedi, kini jadi pelopor sepatu lari premium. Brand ini terkenal karena mempertahankan manufaktur lokal di AS dan Inggris, serta nomor seri unik pada setiap modelnya (seperti 990, 550).','../img/newbalancefoto.jpg',6),
(11,'Saucony','Salah satu brand lari tertua. Saucony punya reputasi kuat dalam teknologi sepatu lari kompetitif dan sepatu trail running. Logo-nya terinspirasi dari sungai Saucony Creek di Pennsylvania.','../img/sauconyfoto.jpg',6),
(12,'Hoka One One','Didirikan oleh dua pelari gunung, Hoka awalnya fokus pada sepatu trail running dengan sol tebal dan empuk. Desain “oversize cushioning” mereka sempat dianggap aneh, tapi kini jadi populer di kalangan pelari maraton, atlet profesional, hingga fashion streetwear. Nama \"Hoka One One\" berasal dari bahasa Māori yang berarti \"terbang di atas bumi\".','../img/hokafoto.jpg',6),
(13,' Nike','Didirikan oleh Phil Knight dan Bill Bowerman, Nike tumbuh jadi raksasa industri sepatu global. Nama \"Nike\" diambil dari dewi kemenangan Yunani. Air Jordan adalah salah satu sub-brand ikonik yang merevolusi industri sepatu dan budaya streetwear.','../img/nikefoto.jpg',9),
(14,'Adidas','Didirikan oleh Dassler setelah berpisah dengan saudaranya Rudolf (yang mendirikan Puma). Adidas dikenal dengan tiga garis ikonik dan telah menjadi bagian penting dari olahraga dan fashion dunia. Kolaborasi dengan Kanye West (Yeezy) membawa Adidas ke level hype baru.','../img/adidasfixfoto.jpg',9),
(15,'Puma','Puma lahir dari konflik keluarga Dassler. Rudolf Dassler memisahkan diri dari kakaknya dan membentuk Puma. Brand ini terkenal lewat sponsor atlet besar seperti Usain Bolt dan kolaborasi fashion dengan Rihanna dan lainnya.','../img/pumafoto.jpg',9),
(16,'Balenciaga','Terkenal di kalangan fashion high-end, Balenciaga merevolusi sneaker dengan desain tebal dan “jelek” seperti Triple S. Jadi simbol hype dan kemewahan dalam street fashion.','../img/balenciagafoto2.jpg',7),
(17,'Gucci','Salah satu rumah mode tertua, Gucci masuk pasar sneakers dengan desain klasik yang mewah. Jadi favorit fashionista berkat kolaborasi eksklusif dan logo ikonik.','../img/guccifoto.jpg',7),
(18,'Prada','Awalnya fokus pada barang mewah dan kulit, Prada kini menjual sneakers dengan desain futuristik yang elegan dan minimalis. Kadang juga kolaborasi dengan Adidas (Prada x Superstar).','../img/pradafoto.jpg',7),
(19,'Air Jordan (Nike)','Diciptakan untuk Michael Jordan, sepatu ini mengubah dunia basket dan streetwear. Jordan 1 jadi simbol budaya pop, hingga kini masih jadi barang kolektor bernilai tinggi.','../img/Airjordanfoto.jpg',8),
(20,'Reebok','Awalnya fokus pada sepatu lari, lalu booming di dunia basket lewat seri Reebok Pump dan kerja sama dengan Shaquille O’Neal serta Allen Iverson (seri Answer dan Question).','../img/reebokfoto.jpg',8),
(21,'Under Armour','Masuk ke pasar sepatu basket lewat kerja sama dengan Stephen Curry. Seri Curry menjadi flagship line yang banyak dipakai anak muda dan pemain bola basket.','../img/underarmourfoto.jpg',8);

/*Table structure for table `kategori` */

DROP TABLE IF EXISTS `kategori`;

CREATE TABLE `kategori` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kategori` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kategori` */

insert  into `kategori`(`id`,`kategori`) values 
(6,'Performance Running Shoes'),
(7,'Luxury & Fashion Sneakers'),
(8,'Basketball Legacy Shoes'),
(9,'Streetwear Sneakers');

/*Table structure for table `user` */

DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `user` */

insert  into `user`(`id`,`username`,`password`) values 
(1,'admin','21232f297a57a5a743894a0e4a801fc3');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
