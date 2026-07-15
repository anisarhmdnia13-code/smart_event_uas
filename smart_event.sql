-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Jul 2026 pada 06.31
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
-- Database: `smart_event`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'nisak', '2a66acbc1c39026b5d70457bb71b142b');

-- --------------------------------------------------------

--
-- Struktur dari tabel `event`
--

CREATE TABLE `event` (
  `id` int(11) NOT NULL,
  `nama_event` varchar(200) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `event`
--

INSERT INTO `event` (`id`, `nama_event`, `kategori`, `tanggal`, `lokasi`, `deskripsi`, `gambar`, `status`) VALUES
(2, 'Seminar AI', 'Seminar', '2026-07-20', 'Aula Kampus', 'Membahas perkembangan AI', 'seminar AI.jpeg', 'Disetujui'),
(4, 'Lomba Mobile Legends Antar Fakultas 2026', 'Lomba', '2026-08-28', 'Laboratorium Komputer Universitas', 'Lomba Mobile Legends Antar Fakultas 2026 merupakan kompetisi e-sports yang diselenggarakan untuk meningkatkan sportivitas, kerja sama tim, dan kreativitas mahasiswa. Pertandingan menggunakan sistem gugur dengan peserta dari berbagai fakultas. Selain memperebutkan trofi dan hadiah, kegiatan ini juga menjadi ajang silaturahmi dan hiburan bagi seluruh civitas akademika.', '1783941473_Mobile Legends.jpeg', 'Disetujui'),
(5, 'Workshop Digital Marketing dan Social Media', 'Workshop', '2026-05-09', 'Gedung Aula Kampus', 'Workshop Digital Marketing membahas strategi pemasaran melalui media sosial, pembuatan konten yang menarik, serta pemanfaatan platform digital untuk membangun personal branding maupun bisnis. Peserta juga akan mempraktikkan penyusunan strategi promosi secara langsung.', '1784006098_Workshop.jpeg', 'Disetujui'),
(6, 'Pelatihan Public Speaking', 'Pelatihan', '2026-08-30', 'Ruang Seminar Fakultas', 'Pelatihan ini bertujuan meningkatkan kemampuan berbicara di depan umum, membangun rasa percaya diri, serta mengajarkan teknik presentasi yang efektif. Peserta akan mengikuti sesi praktik dan mendapatkan masukan langsung dari instruktur.', '1784005875_public speaking.jpeg', 'Disetujui');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_event`
--

CREATE TABLE `pengajuan_event` (
  `id` int(11) NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuan_event`
--

INSERT INTO `pengajuan_event` (`id`, `nama_event`, `kategori`, `tanggal`, `lokasi`, `deskripsi`, `gambar`) VALUES
(5, 'Workshop Menjadi Content Creator Profesional', 'Workshop', '2029-09-26', 'Aula Kampus', 'Workshop ini membahas teknik membuat konten kreatif untuk media sosial, mulai dari perencanaan ide, pengambilan gambar, editing video, hingga strategi meningkatkan jumlah audiens. Peserta juga akan mendapatkan sesi praktik membuat konten secara langsung.', '1784006404_Content Creator.jpeg'),
(6, 'Dance Competition 2026: Battle of Champions', 'Lomba', '2026-08-22', 'Gedung Aula Kampus', 'Dance Competition 2026: Battle of Champions merupakan kompetisi tari modern yang diselenggarakan untuk mengembangkan bakat dan kreativitas mahasiswa di bidang seni tari. Kompetisi ini terbuka bagi seluruh mahasiswa dengan kategori penampilan solo, duo, dan grup. Peserta akan menampilkan koreografi terbaik mereka di hadapan dewan juri profesional. Selain memperebutkan trofi dan hadiah, kegiatan ini juga menjadi ajang silaturahmi, hiburan, dan apresiasi terhadap seni serta budaya di lingkungan kampus.', '1784006739_Dance Competition.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengajuan_event`
--
ALTER TABLE `pengajuan_event`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `event`
--
ALTER TABLE `event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_event`
--
ALTER TABLE `pengajuan_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
