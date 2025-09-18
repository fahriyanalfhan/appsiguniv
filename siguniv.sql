-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Feb 2022 pada 12.37
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siguniv`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_univ`
--

CREATE TABLE `tb_univ` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `website` varchar(50) NOT NULL,
  `latitude` varchar(255) NOT NULL,
  `longtitude` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_univ`
--

INSERT INTO `tb_univ` (`id`, `nama`, `alamat`, `website`, `latitude`, `longtitude`) VALUES
(1, 'Universitas Komputer Indonesia', 'Jl. Dipati Ukur No.112-116, Lebakgede, Kecamatan Coblong, Kota Bandung, Jawa Barat 40132 ', 'http://www.unikom.ac.id/', '-6.886714804029251 ', '107.6152500781938'),
(2, 'Universitas Widyatama', 'Jl. Cikutra No.204A, Sukapada, Kec. Cibeunying Kidul, Kota Bandung, Jawa Barat 40125', 'https://www.widyatama.ac.id/', '-6.897794722628024', '107.64541202556548'),
(3, 'Institut Teknologi Harapan Bangsa', 'Jl. Dipati Ukur No.80, Dago, Kecamatan Coblong, Kota Bandung, Jawa Barat 40132', 'https://ithb.ac.id/', '-6.889217565303061', '107.61611866499092'),
(4, 'Universitas Sangga Buana YPKP', 'gedung B LT.1 Jalan PH.H. Mustofa (Suci) No.68, Cikutra, Kec. Cibeunying Kidul, Kota Bandung, Jawa Barat 40124', 'https://usbypkp.ac.id/', '-6.89968315296', '107.640551941'),
(5, 'Universitas Padjajaran ', 'Jl. Dipati Ukur No.35, Lebakgede, Kecamatan Coblong, Kota Bandung, Jawa Barat 40132', 'https://unpad.ac.id/', '-6.8933518', '107.617229'),
(6, 'Universitas Islam Bandung', 'Jl. Tamansari No.1, Tamansari, Kec. Bandung Wetan, Kota Bandung, Jawa Barat 40116', 'https://www.unisba.ac.id/', '-6.9036335631543855', '107.60810034494241'),
(7, 'Institut Teknologi Bandung', 'Jl. Ganesa No.10, Lb. Siliwangi, Kecamatan Coblong, Kota Bandung, Jawa Barat 40132', 'https://www.itb.ac.id/', '-6.8914762', '107.610639'),
(8, 'Universitas Pasundan Bandung', 'Jl. Taman Sari No.6-8, Tamansari, Kec. Bandung Wetan, Kota Bandung, Jawa Barat 40116', 'http://www.unpas.ac.id/', '-6.905069022951821', '107.60830469643342'),
(9, 'STMIK LIKMI', 'Jl. Ir. H. Juanda No.96, Lebakgede, Kec. Coblong, Kota Bandung, Jawa Barat 40132', 'https://likmi.ac.id/', '-6.895514', '107.6130608'),
(10, 'STIKOM', 'Jl. Bojong Koneng No. 9 , Cibeunying, Kec. Cimenyan, Kab. Bandung, Jawa Barat 40191', 'https://www.stikombandung.ac.id/', '-6.9246517', '107.6154533');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_univ`
--
ALTER TABLE `tb_univ`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_univ`
--
ALTER TABLE `tb_univ`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
