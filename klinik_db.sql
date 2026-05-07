-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 07 Mei 2026 pada 06.06
-- Versi Server: 5.6.21
-- PHP Version: 5.6.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `klinik_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `asesmen`
--

CREATE TABLE IF NOT EXISTS `asesmen` (
`id` int(11) NOT NULL,
  `id_kunjungan` int(11) DEFAULT NULL,
  `keluhan` text,
  `tekanan_darah` varchar(20) DEFAULT NULL,
  `suhu` varchar(20) DEFAULT NULL,
  `berat_badan` varchar(20) DEFAULT NULL,
  `diagnosa` text,
  `terapi` text,
  `catatan` text
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `asesmen`
--

INSERT INTO `asesmen` (`id`, `id_kunjungan`, `keluhan`, `tekanan_darah`, `suhu`, `berat_badan`, `diagnosa`, `terapi`, `catatan`) VALUES
(1, 3, 'gig', '90', '80', '12', 'demam', 'ok', 'ok'),
(2, 4, 'nkgh', 'hg', 'jghghg', 'jgjh', 'gjhg', 'ghgj', 'hgj');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE IF NOT EXISTS `kunjungan` (
`id` int(11) NOT NULL,
  `id_pasien` int(11) DEFAULT NULL,
  `tanggal_kunjungan` date DEFAULT NULL,
  `poli` varchar(100) DEFAULT NULL,
  `dokter` varchar(100) DEFAULT NULL,
  `pembayaran` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `id_pasien`, `tanggal_kunjungan`, `poli`, `dokter`, `pembayaran`, `status`) VALUES
(3, 3, '2026-05-07', 'Poli Gigi', 'syifa', '90000', 'Sudah Asesmen'),
(4, 5, '2026-05-07', 'bkhdbsa', 'gak jadi', '786867', 'Sudah Asesmen');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasien`
--

CREATE TABLE IF NOT EXISTS `pasien` (
`id` int(11) NOT NULL,
  `nama_pasien` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pasien`
--

INSERT INTO `pasien` (`id`, `nama_pasien`, `tanggal_lahir`, `jenis_kelamin`, `no_hp`, `alamat`) VALUES
(3, 'Nita', '2026-05-07', 'Laki-laki', '09848326749234', 'jl.pramua'),
(5, 'tania hutabarat', '2026-05-06', 'Laki-laki', '93785925723', 'lengkap');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asesmen`
--
ALTER TABLE `asesmen`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kunjungan`
--
ALTER TABLE `kunjungan`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
 ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asesmen`
--
ALTER TABLE `asesmen`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `kunjungan`
--
ALTER TABLE `kunjungan`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
