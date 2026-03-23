-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2026 at 10:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_villa_bragi`
--

-- --------------------------------------------------------

--
-- Table structure for table `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subjek` varchar(255) DEFAULT NULL,
  `pesan` text NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_villa` int(11) NOT NULL,
  `tanggal_checkin` date NOT NULL,
  `tanggal_checkout` date NOT NULL,
  `jumlah_tamu` int(11) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `status_reservasi` enum('pending','dikonfirmasi','dibatalkan','selesai') NOT NULL DEFAULT 'pending',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_reservasi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `id_user`, `id_villa`, `tanggal_checkin`, `tanggal_checkout`, `jumlah_tamu`, `total_harga`, `status_reservasi`, `bukti_pembayaran`, `tanggal_reservasi`) VALUES
(1, 2, 1, '2025-08-15', '2025-08-17', 8, 5000000.00, 'dibatalkan', NULL, '2025-07-23 10:15:00'),
(2, 2, 1, '2025-07-24', '2025-07-26', 2, 1000000.00, 'dibatalkan', NULL, '2025-07-24 11:30:07'),
(3, 2, 4, '2025-07-24', '2025-07-25', 3, 550000.00, 'dibatalkan', NULL, '2025-07-24 11:37:26'),
(4, 2, 4, '2025-07-24', '2025-07-26', 2, 1100000.00, 'dibatalkan', NULL, '2025-07-24 11:37:57'),
(5, 3, 1, '2025-07-24', '2025-07-27', 2, 1500000.00, 'dibatalkan', '1753358792_3.jpg', '2025-07-24 12:06:32'),
(6, 2, 5, '2025-07-24', '2025-07-26', 10, 25000000.00, 'pending', '1753359641_1.jpg', '2025-07-24 12:20:41'),
(7, 4, 2, '2025-07-24', '2025-07-26', 4, 1500000.00, 'dikonfirmasi', '1753368809_3.jpg', '2025-07-24 14:53:29'),
(8, 4, 5, '2025-07-24', '2025-07-26', 10, 25000000.00, 'dikonfirmasi', '1753369779_5.jpg', '2025-07-24 15:09:39'),
(9, 2, 4, '2025-07-25', '2025-07-27', 3, 1100000.00, 'selesai', '1753427702_2.jpeg', '2025-07-25 07:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `password`, `no_telepon`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'admin@villabragi.com', 'admin123', '081234567890', 'admin', '2025-07-23 10:00:00'),
(2, 'Budi Santoso', 'budi', 'budi.santoso@example.com', 'customer123', '089876543210', 'customer', '2025-07-23 10:05:00'),
(3, 'sudrajat sudarsono', 'sudrajat', 'sudrajatjat@example.com', 'customer123', '08123', 'customer', '2025-07-23 17:38:34'),
(4, 'nano', 'nano', 'nanonano@gmail.com', 'customer123', '12345', 'customer', '2025-07-24 14:51:13'),
(7, 'rendi dwi subagja', 'rendi', 'rendei@example.com', 'customer123', '08123', 'customer', '2025-07-25 07:19:02');

-- --------------------------------------------------------

--
-- Table structure for table `villa`
--

CREATE TABLE `villa` (
  `id` int(11) NOT NULL,
  `nama_villa` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga_per_malam` decimal(10,2) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `fasilitas` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `gambar_utama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `villa`
--

INSERT INTO `villa` (`id`, `nama_villa`, `deskripsi`, `harga_per_malam`, `kapasitas`, `fasilitas`, `lokasi`, `gambar_utama`) VALUES
(1, 'Villa Asri Cipoek', 'Nikmati kesejukan alam Puncak di Villa Asri. Dengan pemandangan pegunungan yang menakjubkan dan udara yang segar, villa ini cocok untuk liburan dengan pasangan.', 500000.00, 3, 'Smart TV, WiFi, PS 5, Dapur Lengkap, 1 Kamar Tidur, Area BBQ', 'Cipoek, Pandeglang', 'villa1.jpg'),
(2, 'Villa Samudra Sumur', 'Berlokasi langsung di atas permukaan air pantai, Villa Samudra menawarkan keindahan tropis dengan akses langsung ke laut.', 750000.00, 8, 'Akses Pantai Langsung, 1 Kamar Tidur, AC, Bathtub, Wifi, Smart TV, Free Perlengkapan Snorkling.', 'Sumur, Pandeglang', 'villa_samudra.jpg'),
(3, 'Villa Kayu Mandalawangi', 'Sebuah villa dengan konsep rumah kayu yang hangat dan nyaman. Dikelilingi oleh kebun teh, memberikan suasana tenang dan damai.', 1200000.00, 6, 'Pemanas Air, Dapur, 2 Kamar Tidur, Halaman Luas, Teras Dengan 2 Kursi Untuk Bersantai dan Kolam Renang, Serta Dikelilingi Kolam Ikan.', 'Mandalawangi, Pandeglang', 'villa_kayu.jpg'),
(4, 'Villa Cabin Kadu Engang', 'Nikmati kesejukan alam puncak di Villa Cabin Kadu Engang. Dengan nuansa hutan pegunungan yang menyejukan hati, villa ini cocok untuk liburan dengan pasangan dan ingin lepas dari hirup pikuk ibu kota.', 550000.00, 3, 'Smart TV, Wifi, PS 5, Bathtub, BBQ Area, Mini Dapur.', 'Kadu Engang, Pandeglang', 'villa2.jpg'),
(5, 'New Zealand Dream Villa', 'Terletak di tepi pantai batu hideung yang jernih, New Zealand Dream Villa adalah perpaduan sempurna antara arsitektur modern dan keindahan alam yang tak tersentuh. Dinding kaca dari lantai ke langit-langit memastikan Anda tidak pernah kehilangan momen untuk menyatu dengan lanskap ala Selandia Baru yang dramatis.', 12500000.00, 10, 'Kolam Renang Infinity Air Hangat, Home Cinema dengan Dolby Atmos, Dapur Koki Profesional, Area Api Unggun Outdoor, Garasi untuk 4 Mobil, Layanan Concierge 24 Jam.', 'Panimbang, Pandeglang', '1753352516_villamewah2.jpg'),
(6, 'Shenzhen Hillside Dream Home', 'Desain interior yang minimalis dan elegan menjadi kanvas sempurna bagi koleksi seni kontemporer yang menghiasi dinding. Ini adalah oasis perkotaan bagi mereka yang menginginkan privasi eksklusif dengan denyut nadi kota metropolitan di bawahnya.', 10500000.00, 8, 'Gym Pribadi, Ruang Karaoke Profesional, Gudang Anggur, Lift Pribadi, Teras BBQ, Garasi Supercar.', 'Kadu Engang, Pandeglang', '1753352938_villamewah1.jpg'),
(9, 'bobo yuk', 'aiueo', 350000.00, 2, 'Wifi, Smart TV, Kulkas', 'Tinggar, Kota Serang', '1753427822_bobo.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservasi_ibfk_1` (`id_user`),
  ADD KEY `reservasi_ibfk_2` (`id_villa`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `villa`
--
ALTER TABLE `villa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `villa`
--
ALTER TABLE `villa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_2` FOREIGN KEY (`id_villa`) REFERENCES `villa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
