-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Des 2024 pada 17.52
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `catering_sajiwa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_contact` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender` varchar(50) NOT NULL,
  `customer_contact` varchar(15) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `sender`, `customer_contact`, `message`, `created_at`) VALUES
(1, 'Admin', '', 'p', '2024-12-10 15:47:29'),
(2, 'User', '', 'Halo', '2024-12-10 15:55:46'),
(3, 'User', '', 'Halo', '2024-12-10 15:57:57'),
(4, 'User', '', 'p', '2024-12-10 16:00:54'),
(5, 'Admin', '', 'Selamat Datang Bro', '2024-12-10 16:02:37'),
(6, 'User', '', 'Saya mau custom makanan untuk cateringnya dong', '2024-12-10 16:03:10'),
(7, 'Admin', '', 'Boleh mau di tanggal berapa?', '2024-12-10 16:03:42'),
(8, 'Admin', '', 'HAI', '2024-12-10 16:51:37'),
(9, 'User', '', 'Hai', '2024-12-10 17:57:26'),
(10, 'User', '', 'Assalamualikum', '2024-12-11 01:45:56'),
(11, 'Admin', '', 'p', '2024-12-11 05:05:15'),
(12, 'User', '', 'saya mau pesan catering', '2024-12-11 05:05:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_contact` varchar(15) NOT NULL,
  `order_details` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(10) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `full_name`, `username`, `password`) VALUES
(46, 'Ikmal Hanaan Zikri', 'Zidan', '716874a60b04ecb1149b172cc4ecdacc'),
(48, 'Admin', 'admin', '21232f297a57a5a743894a0e4a801fc3'),
(49, 'Hanaan Zikri', 'Ikmal', 'fc98e7e11f36dcfdf0b2ee36c3a4bfb6');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_category`
--

CREATE TABLE `tbl_category` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `featured` varchar(10) DEFAULT 'No',
  `active` varchar(10) DEFAULT 'No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `title`, `image_name`, `featured`, `active`) VALUES
(20, 'Lalapan ', 'download (3).jpeg', 'Yes', 'Yes'),
(22, 'Pecel Sunda', 'Food_Category_380.jpeg', 'Yes', 'Yes'),
(23, 'Es Dawet', 'Food_Category_48.jpeg', 'Yes', 'Yes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_food`
--

CREATE TABLE `tbl_food` (
  `id` int(10) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `category_id` int(10) DEFAULT NULL,
  `featured` varchar(10) DEFAULT 'No',
  `active` varchar(10) DEFAULT 'No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_food`
--

INSERT INTO `tbl_food` (`id`, `title`, `description`, `price`, `image_name`, `category_id`, `featured`, `active`) VALUES
(4, 'Lalapan Khas Sunda', 'Dilengkapi dengan sambal dan bisa custom isian makanannya ', 20.00, 'Food-Name-1466.jpeg', 20, 'Yes', 'Yes'),
(6, 'Nasi Pecel Bungkus', 'Bisa Custom isian pecelnya dan dijamin enak', 12.00, 'Food-Name-7721.jpeg', 22, 'Yes', 'Yes'),
(7, 'Pecel Madiun', 'Ciri Khas daerah madiun dengan cita rasa yang unik tapi terbaik', 10.00, 'Food-Name-1324.jpeg', 22, 'Yes', 'Yes'),
(8, 'Pecel Kediri', 'Custom Makanan ', 12.00, 'Food-Name-6119.jpeg', 22, 'Yes', 'Yes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id` int(10) NOT NULL,
  `food` varchar(150) NOT NULL,
  `price` varchar(255) DEFAULT NULL,
  `qty` decimal(10,2) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(10) DEFAULT 'Pending',
  `customer_name` varchar(100) NOT NULL,
  `customer_contact` varchar(15) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_order`
--

INSERT INTO `tbl_order` (`id`, `food`, `price`, `qty`, `total`, `order_date`, `status`, `customer_name`, `customer_contact`, `customer_email`, `customer_address`) VALUES
(1, 'Pizza Hut', '200000.00', 1.00, '200000', '2024-12-10 03:44:38', 'Cancelled', 'Ikmal Hanaan Zikri', '081387312106', 'ikmalhanaanz31@gmail.com', 'Giri Mekar Jay'),
(2, 'Pizza Hut', '200000.00', 1.00, '200000', '2024-12-10 03:50:41', 'Ordered', 'Ikmal Hanaan Zikri', '081387312106', 'ikmalhanaanz31@gmail.com', 'Giri Mekar jaya'),
(3, 'Pizza Hut', '200000.00', 1.00, '200000', '2024-12-10 04:51:26', 'Cancelled', 'Hidayatullarih', '081387312106', 'ikmalhanaanz31@gmail.com', 'Pajajaran Legacy'),
(4, 'Pizza Hut', '200000.00', 1.00, '200000', '2024-12-10 06:06:54', 'Ordered', 'Mal', '9089', 'Hanaanz31@gmail.com', 'Bodo'),
(5, 'Pizza Hut', '200000.00', 1.00, '200000', '2024-12-11 07:26:38', 'Ordered', 'Ikmal Hanaan Zikri', '081387312106', 'ikmalhanaanz31@gmail.com', 'Jalan Pajajaran'),
(6, 'Pizza Hut', '200000.00', 1.00, '200000', '2024-12-11 02:44:25', 'Cancelled', 'Mal', '081387312106', 'Hanaanz31@gmail.com', 'Jl Sikat aja'),
(7, 'Pizza Hut', '200000.00', 2.00, '400000', '2024-12-11 02:50:44', 'On Deliver', 'Mal', '081387312106', 'Hanaanz31@gmail.com', 'Giri Mekar Jaya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'Ikmal', '$2y$10$Lz/KmDzh5xH.uVPMEFsVlu9gr22Ucpp30/DFMtRHiILl75nt6GRku', '2024-12-10 16:35:23'),
(2, 'Ikmal Hanaan Zikri', '$2y$10$rfnC2FKpjtj6shVEK8YhueU9f6rWOHAN5a7t6ZJgP1Nd4VOtBBaA.', '2024-12-10 16:35:35');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_contact` (`customer_contact`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_contact` (`customer_contact`);

--
-- Indeks untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_food`
--
ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT untuk tabel `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `tbl_food`
--
ALTER TABLE `tbl_food`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_contact`) REFERENCES `customers` (`customer_contact`);

--
-- Ketidakleluasaan untuk tabel `tbl_food`
--
ALTER TABLE `tbl_food`
  ADD CONSTRAINT `tbl_food_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `tbl_category` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
