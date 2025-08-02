-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Jul 30, 2025 at 11:29 PM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simfoni`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_rights`
--

CREATE TABLE `access_rights` (
  `id` int NOT NULL,
  `level_id` int NOT NULL,
  `menu_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `access_rights`
--

INSERT INTO `access_rights` (`id`, `level_id`, `menu_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 5),
(6, 1, 6),
(7, 1, 7),
(8, 1, 10),
(9, 1, 11),
(10, 1, 12),
(11, 1, 13),
(12, 1, 14),
(13, 1, 15),
(14, 1, 16),
(15, 1, 17),
(16, 1, 18),
(17, 1, 19),
(18, 1, 20),
(19, 1, 21),
(20, 1, 22),
(21, 1, 23),
(22, 1, 24),
(23, 1, 25),
(24, 1, 26),
(25, 1, 27),
(26, 1, 28),
(27, 1, 29),
(28, 1, 30),
(29, 1, 31),
(30, 1, 32),
(31, 1, 33),
(32, 1, 34),
(33, 1, 35),
(34, 1, 36),
(35, 1, 37),
(36, 1, 38),
(37, 1, 39),
(38, 1, 40),
(39, 1, 41),
(40, 1, 42),
(41, 1, 43),
(42, 1, 44),
(43, 1, 45),
(44, 4, 1),
(45, 4, 6),
(46, 4, 35),
(47, 4, 36),
(48, 4, 37),
(49, 4, 38),
(50, 4, 39),
(51, 4, 7),
(52, 4, 40),
(53, 4, 41),
(54, 4, 42),
(55, 4, 43),
(56, 2, 1),
(57, 2, 6),
(58, 2, 35),
(59, 2, 36),
(60, 2, 37),
(61, 2, 38),
(62, 2, 39),
(63, 2, 7),
(64, 2, 40),
(65, 2, 41),
(66, 2, 42),
(67, 2, 43),
(68, 2, 5),
(69, 2, 29),
(70, 2, 30),
(71, 2, 31),
(72, 2, 32),
(73, 2, 33),
(74, 2, 34),
(75, 2, 44),
(76, 2, 45),
(77, 3, 1),
(78, 3, 6),
(79, 3, 35),
(80, 3, 36),
(81, 3, 37),
(82, 3, 38),
(83, 3, 39),
(84, 3, 7),
(85, 3, 40),
(86, 3, 41),
(87, 3, 42),
(88, 3, 43),
(89, 3, 3),
(90, 3, 19),
(91, 3, 20),
(92, 3, 21),
(93, 3, 22),
(94, 3, 23),
(95, 3, 44),
(96, 3, 45);

-- --------------------------------------------------------

--
-- Table structure for table `data_umum_uk`
--

CREATE TABLE `data_umum_uk` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `alamat_unit` varchar(255) DEFAULT NULL,
  `nama_penanggung_jawab` varchar(100) DEFAULT NULL,
  `jumlah_arsiparis` int DEFAULT '0',
  `jumlah_pengelola_arsip` int DEFAULT '0',
  `volume_arsip_inaktif` int DEFAULT '0',
  `jumlah_arsip_inaktif_terdaftar` int DEFAULT '0',
  `jumlah_pengguna_arsip` int DEFAULT '0',
  `tahun_arsip_inaktif_tertua` varchar(4) DEFAULT NULL,
  `nama_narahubung` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `arsip_permanen` text,
  `arsip_non_teks` text,
  `kebijakan_pemda` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_umum_up`
--

CREATE TABLE `data_umum_up` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `alamat_unit` varchar(255) DEFAULT NULL,
  `nama_opd` varchar(100) DEFAULT NULL,
  `nama_penanggung_jawab` varchar(100) DEFAULT NULL,
  `jumlah_arsiparis` int DEFAULT '0',
  `jumlah_pengelola_arsip` int DEFAULT '0',
  `volume_arsip_aktif` int DEFAULT '0',
  `jumlah_arsip_aktif_terdaftar` int DEFAULT '0',
  `jumlah_pengguna_arsip` int DEFAULT '0',
  `tahun_arsip_aktif_tertua` varchar(4) DEFAULT NULL,
  `nama_narahubung` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `arsip_vital` text,
  `arsip_terjaga` text,
  `arsip_non_teks` text,
  `naskah_dinas_khas` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instrumen`
--

CREATE TABLE `instrumen` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `kode` varchar(10) NOT NULL,
  `aspek` varchar(100) DEFAULT NULL,
  `sub_aspek` varchar(100) DEFAULT NULL,
  `pernyataan` text NOT NULL,
  `tipe` enum('uk','up','auditor') NOT NULL,
  `urutan` int DEFAULT '0',
  `aktif` tinyint(1) DEFAULT '1',
  `definisi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instrumen`
--

INSERT INTO `instrumen` (`id`, `tahun_id`, `kode`, `aspek`, `sub_aspek`, `pernyataan`, `tipe`, `urutan`, `aktif`, `definisi`) VALUES
(1, 2, 'UK01', 'Pengelolaan Arsip Dinamis', 'Pengendalian Naskah Dinas', 'Pengendalian naskah dinas masuk', 'uk', 1, 1, '<p><strong>1.</strong><strong style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</strong><strong>Penerimaan naskah dinas masuk</strong></p><ul><li>Penerimaan naskah dinas dianggap sah apabila diterima oleh petugas atau pihak yang berhak menerima di unit kearsipan</li><li>Bukti dukung berupa dokumentasi yang menunjukkan penerimaan naskah dinas masuk oleh unit kearsipan. </li><li>pada kegiatan ini belum dilaksanakan pencatatan naskah dinas masuk.</li><li>Pada tahap penerimaan, Naskah Dinas masuk yang diterima dalam sampul tertutup dikelompokkan berdasarkan kategori klasifikasi keamanan: sangat rahasia (SR), rahasia (R), terbatas (T), biasa (B).</li></ul><p><strong>2.</strong><strong style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</strong><strong>Pencatatan/registrasi naskah dinas masuk</strong></p><p>Bukti dukung berupa dokumentasi yang menunjukkan pencatatan/registrasi naskah dinas masuk dan naskah dinas keluar oleh unit kearsipan. Contoh: Sarana pengendalian naskah dinas, berupa: buku agenda naskah dinas masuk dan keluar, kartu kendali, buku ekspedisi dan agenda elektronik.</p><p>Pencatatan/Registrasi paling sedikit memuat:</p><ul><li>nomor urut;</li><li>tanggal penerimaan;</li><li>tanggal dan nomor Naskah Dinas;</li><li>asal Naskah Dinas;</li><li>isi ringkas Naskah Dinas;</li><li>unit kerja yang dituju; dan</li><li>g. keterangan.</li></ul><p><strong>3.</strong><strong style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</strong><strong>Pengarahan naskah dinas masuk</strong></p><ul><li>Bukti dukung berupa dokumentasi yang menunjukkan pengarahan naskah dinas sesuai dengan tujuan naskah.</li><li>Pengarahan Naskah Dinas masuk dengan klasifikasi keamanan sangat rahasia, rahasia, dan terbatas disampaikan langsung kepada Unit Pengolah yang dituju.</li><li>Pengarahan Naskah Dinas masuk dengan kategori biasa/terbuka dilakukan dengan membuka, membaca dan memahami keseluruhan isi dan maksud Naskah Dinas untuk mengetahui Unit Pengolah yang akan menindaklanjuti Naskah Dinas tersebut.</li></ul><p>4.<span style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</span>Penyampaian naskah dinas masuk</p><p>Bukti dukung berupa dokumentasi yang menunjukkan penyampaian naskah dinas/telah diterima sesuai unit yang tertuju. Contoh: Buku ekspedisi naskah dinas masuk atau lembar tanda terima penyampaian.</p><p>Bukti penyampaian memuat informasi tentang:</p><ul><li>a. nomor urut pencatatan;</li><li>b. tanggal dan nomor Naskah Dinas;</li></ul>'),
(2, 2, 'UK02', 'Pengelolaan Arsip Dinamis', 'Pengendalian Naskah Dinas', 'Pengendalian naskah dinas keluar', 'uk', 2, 1, ''),
(3, 2, 'UK03', 'Pengelolaan Arsip Dinamis', 'Penggunaan', 'Layanan arsip inaktif berdasarkan SKKAAD', 'uk', 3, 1, ''),
(4, 2, 'UK04', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Penataan arsip inaktif', 'uk', 4, 1, ''),
(5, 2, 'UK05', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Daftar arsip inaktif tersedia', 'uk', 5, 1, ''),
(6, 2, 'UK06', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Daftar arsip sesuai ketentuan', 'uk', 6, 1, ''),
(7, 2, 'UK07', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Retensi arsip sesuai JRA', 'uk', 7, 1, ''),
(8, 2, 'UK08', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Penyimpanan sesuai bentuk & media', 'uk', 8, 1, ''),
(9, 2, 'UK09', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Alih media arsip inaktif permanen', 'uk', 9, 1, ''),
(10, 2, 'UK10', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Pemindahan UP ke UK (<10 tahun)', 'uk', 10, 1, ''),
(11, 2, 'UK11', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Pemindahan ke UK I (≥10 tahun)', 'uk', 11, 1, ''),
(12, 2, 'UK12', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Pemusnahan arsip (<10 tahun)', 'uk', 12, 1, ''),
(13, 2, 'UK13', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Penyerahan arsip statis ke LKD', 'uk', 13, 1, ''),
(14, 2, 'UK14', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Ketersediaan arsiparis tersertifikasi', 'uk', 14, 1, ''),
(15, 2, 'UK15', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Jumlah arsiparis tersertifikasi', 'uk', 15, 1, ''),
(16, 2, 'UK16', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Pengembangan kompetensi arsiparis', 'uk', 16, 1, ''),
(17, 2, 'UK17', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Kompetensi teknis pengelola arsip', 'uk', 17, 1, ''),
(18, 2, 'UK18', 'Sumber Daya Kearsipan', 'Sarana & Prasarana', 'Ruangan penyimpanan sesuai kriteria', 'uk', 18, 1, ''),
(19, 2, 'UK19', 'Sumber Daya Kearsipan', 'Sarana & Prasarana', 'Peralatan penyimpanan sesuai dan berfungsi', 'uk', 19, 1, ''),
(20, 2, 'UP01', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Unit pengolah membuat naskah dinas sesuai dengan tata naskah dinas yang berlaku.', 'up', 1, 1, '<p>Akun unit pengolah adalah akun kepala perangkat daerah untuk wilayah timur dan untuk wilayah barat disesuaikan dengan akun kepala bidang dan memiliki minimal 10 sampel naskah dinas yang minimal terdiri dari 3 jenis naskah dinas.</p><p>Bukti dukung yang disampaikan berupa tangkapan layar tampilan pada menu \"Daftar Naskah Keluar\" dan unduhan sampel naskah dinas dari akun Kepala Unit Pengolah. </p><p>Jika menggunakan aplikasi SRIKANDI:</p><ol><li>Sampel naskah dinas diambil pada saat kegiatan self assesment/verifikasi lapangan.</li><li>Sampel naskah dinas berupa 10 naskah yang ditampilkan melalui menu \"Daftar Naskah Keluar\" dengan filter TERKIRIM pada kolom STATUS KIRIM. (Naskah Dinas Khas hanya berupa lampiran di SRIKANDI dan untuk produk final hukum harus di lihat dari JDIH)</li><li>Sampel naskah dinas sebanyak 10 naskah dinas dengan ketentuan:</li><li>a) Apabila unit pengolah menghasilkan naskah dinas khas (naskah dinas yang secara spesifik dihasilkan sesuai dengan fungsi unit pengolah), maka jumlah sampel sebanyak 9 naskah dinas ditambah 1 naskah dinas khas di menu \"Daftar Naskah Keluar\". </li></ol><ul><li>b) Apabila unit pengolah tidak menghasilkan naskah dinas khas (naskah dinas yang secara spesifik dihasilkan sesuai dengan fungsi unit pengolah), maka jumlah sampel sebanyak 10 naskah dinas di menu \"Daftar Naskah Keluar\".</li></ul><p>Contoh naskah dinas khas:</p><ul><li>Unit dengan fungsi Pelatihan dan Pendidikan = STTPL</li><li>Unit dengan fungsi Hukum = Produk Hukum</li><li>Unit dengan fungsi Kerjasama = MoU</li><li>(disesuaikan dengan fungsi dari unit pengolah yang menjadi objek pengawasan).</li></ul><p>4. Kesesuaian naskah dinas yang diperiksa meliputi:</p><ol><li>Penomoran naskah dinas (pemberian nomor dan pencantuman kode klasifikasi). (Untuk di SRIKANDI penomoran naskah dinas tersentral di UK)</li><li>Struktur naskah dinas (kepala, batang tubuh/isi, dan kaki naskah).</li><li>Format naskah dinas (jenis huruf, ukuran huruf, nomor halaman, tembusan, lampiran, dan penggunaan logo/lambang negara).</li></ol><p>Apabila salah satu kesesuaian tidak terpenuhi, maka diputuskan tidak sesuai dengan Tata Naskah Dinas yang berlaku.</p><p>&nbsp;</p><p>*) Pengambilan 10 sampel naskah dinas pada aplikasi sejenis SRIKANDI dapat menyesuaikan dengan menu yang memiliki proses bisnis serupa. </p><p>&nbsp;</p><p>Catatan Aplikasi sejenis ketentuan:</p><p>1. Legalitas melalui kebijakan yang ditetapkan oleh pimpinan</p><p>2. Koordinasi dengan kominfo terkait data aplikasi sejenis SRIKANDI (menunggu koordinasi)</p><p>&nbsp;</p><p>Proses Bisnis Kearsipan:</p><p>&nbsp;1. Penciptaan;</p><p>&nbsp;2. Penggunaan; dan</p><p>&nbsp;3. Pemeliharaan (pemberkasan).</p><p>&nbsp;</p><ul><li>Untuk melihat pemberkasan: menggunakan fitur naskah masuk dan naskah keluar pada akun pencatat surat utama, kemudian pada kolom pencarian, cari berdasarkan tahun dan status berkas.</li></ul>'),
(21, 2, 'UP02', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Pimpinan unit pengolah menandatangani naskah dinas yang dibuat oleh unit pengolah menggunakan TTE terverifikasi.', 'up', 2, 1, ''),
(22, 2, 'UP03', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Jumlah naskah dinas yang telah ditandatangani dan dikirim melalui aplikasi SRIKANDI/aplikasi sejenis.', 'up', 3, 1, ''),
(23, 2, 'UP04', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Jumlah naskah dinas yang ditindaklanjuti melalui aplikasi SRIKANDI/aplikasi sejenis.', 'up', 4, 1, ''),
(24, 2, 'UP05', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Konvensional', 'Pembuatan naskah dinas sesuai dengan Tata Naskah Dinas yang berlaku.', 'up', 5, 1, ''),
(25, 2, 'UP06', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Konvensional', 'Unit pengolah mengendalikan naskah dinas masuk konvensional.', 'up', 6, 1, ''),
(26, 2, 'UP07', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Konvensional', 'Unit pengolah mengendalikan naskah dinas keluar konvensional.', 'up', 7, 1, ''),
(27, 2, 'UP08', 'Pengelolaan Arsip Dinamis', 'Penggunaan – Elektronik', 'Penggunaan SRIKANDI/aplikasi sejenis di Pemerintah Daerah.', 'up', 8, 1, ''),
(28, 2, 'UP09', 'Pengelolaan Arsip Dinamis', 'Penggunaan – Konvensional', 'Unit pengolah melayankan arsip aktif konvensional berdasarkan SKKAAD.', 'up', 9, 1, ''),
(29, 2, 'UP10', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Pemberkasan arsip aktif pada aplikasi.', 'up', 10, 1, ''),
(30, 2, 'UP11', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Persentase pemberkasan arsip aktif.', 'up', 11, 1, ''),
(31, 2, 'UP12', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Penyusunan dan penyampaian daftar arsip aktif.', 'up', 12, 1, ''),
(32, 2, 'UP13', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Berkas yang ditutup tidak melewati retensi aktif.', 'up', 13, 1, ''),
(33, 2, 'UP14', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Pemberkasan arsip aktif konvensional.', 'up', 14, 1, ''),
(34, 2, 'UP15', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Persentase pemberkasan arsip aktif konvensional.', 'up', 15, 1, ''),
(35, 2, 'UP16', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Penyusunan dan penyampaian daftar arsip aktif konvensional.', 'up', 16, 1, ''),
(36, 2, 'UP17', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Berkas yang ditutup tidak melewati retensi aktif konvensional.', 'up', 17, 1, ''),
(37, 2, 'UP18', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Penyimpanan arsip aktif konvensional sesuai media.', 'up', 18, 1, ''),
(38, 2, 'UP19', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Alih media arsip aktif konvensional.', 'up', 19, 1, ''),
(39, 2, 'UP20', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Arsip vital.', 'up', 20, 1, ''),
(40, 2, 'UP21', 'Pengelolaan Arsip Dinamis', 'Penyusutan – Elektronik', 'Pemindahan arsip inaktif pada aplikasi.', 'up', 21, 1, ''),
(41, 2, 'UP22', 'Pengelolaan Arsip Dinamis', 'Penyusutan – Konvensional', 'Pemindahan arsip inaktif konvensional (5 tahun terakhir).', 'up', 22, 1, ''),
(42, 2, 'UP23', 'Pengelolaan Arsip Dinamis', 'Penyusutan – Konvensional', 'Intensitas pemindahan arsip inaktif konvensional.', 'up', 23, 1, ''),
(43, 2, 'UP24', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Ketersediaan arsiparis tersertifikasi.', 'up', 24, 1, ''),
(44, 2, 'UP25', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Jumlah arsiparis tersertifikasi.', 'up', 25, 1, ''),
(45, 2, 'UP26', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Kompetensi teknis pengelola arsip.', 'up', 26, 1, ''),
(46, 2, 'UP27', 'Sumber Daya Kearsipan', 'Sarana dan Prasarana – Konvensional', 'Ketersediaan sarana penyimpanan arsip aktif konvensional.', 'up', 27, 1, ''),
(47, 2, 'UP28', 'Sumber Daya Kearsipan', 'Sarana dan Prasarana – Konvensional', 'Penyimpanan arsip kartografi/kearsitekturan/media baru.', 'up', 28, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_evaluasi`
--

CREATE TABLE `jadwal_evaluasi` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `tahapan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `aktif` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_evaluasi`
--

INSERT INTO `jadwal_evaluasi` (`id`, `tahun_id`, `tahapan`, `mulai`, `selesai`, `aktif`) VALUES
(1, 2, 'Pengisian data umum', '2025-08-01', '2025-08-07', 1),
(2, 2, 'Evaluasi Mandiri', '2025-08-08', '2025-09-08', 1),
(3, 2, 'Penyampaian RHAS', '2025-09-09', '2025-09-15', 1),
(4, 2, 'Perbaikan Evaluasi Mandiri', '2025-09-16', '2025-10-01', 1),
(5, 2, 'Evaluasi Final', '2025-10-02', '2025-11-02', 1),
(6, 2, 'Penyampaian LAKI', '2025-11-03', '2026-11-10', 1),
(7, 3, 'Pengisian data umum', '2026-08-01', '2026-08-07', 1),
(8, 3, 'Evaluasi Mandiri', '2026-08-08', '2026-09-08', 1),
(9, 3, 'Penyampaian RHAS', '2026-09-09', '2026-09-15', 1),
(10, 3, 'Perbaikan Evaluasi Mandiri', '2026-09-16', '2026-10-01', 1),
(11, 3, 'Evaluasi Final', '2026-10-02', '2026-11-02', 1),
(12, 3, 'Penyampaian LAKI', '2026-11-03', '2026-11-10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_evaluasi`
--

CREATE TABLE `jawaban_evaluasi` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `user_id` int NOT NULL,
  `instrumen_id` int NOT NULL,
  `skor_mandiri` int DEFAULT NULL,
  `skor_review_mandiri` int DEFAULT NULL,
  `catatan_review_mandiri` text,
  `skor_final` int DEFAULT NULL,
  `bukti_file` varchar(255) DEFAULT NULL,
  `skor_review_final` int DEFAULT NULL,
  `catatan_review_final` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int NOT NULL,
  `nama_level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `nama_level`) VALUES
(1, 'admin'),
(2, 'auditor'),
(3, 'operator'),
(4, 'publik');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `login_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `logout_time` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `status` enum('success','failed','logout') DEFAULT 'success',
  `message` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int NOT NULL,
  `label` varchar(50) NOT NULL,
  `url` varchar(100) DEFAULT NULL,
  `token` varchar(10) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `definisi` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `label`, `url`, `token`, `icon`, `parent_id`, `urutan`, `definisi`) VALUES
(1, 'Beranda', 'beranda.php', 'w3z8rpqd', NULL, NULL, 1, '1.	Penerimaan naskah dinas masuk •	Penerimaan naskah dinas dianggap sah apabila diterima oleh petugas atau pihak yang berhak menerima di unit kearsipan •	Bukti dukung berupa dokumentasi yang menunjukkan penerimaan naskah dinas masuk oleh unit kearsipan.  •	pada kegiatan ini belum dilaksanakan pencatatan naskah dinas masuk. •	Pada tahap penerimaan, Naskah Dinas masuk yang diterima dalam sampul tertutup dikelompokkan berdasarkan kategori klasifikasi keamanan: sangat rahasia (SR), rahasia (R), terbatas (T), biasa (B). 2.	Pencatatan/registrasi naskah dinas masuk Bukti dukung berupa dokumentasi yang menunjukkan pencatatan/registrasi naskah dinas masuk dan naskah dinas keluar oleh unit kearsipan. Contoh: Sarana pengendalian naskah dinas, berupa: buku agenda naskah dinas masuk dan keluar, kartu kendali, buku ekspedisi dan agenda elektronik. Pencatatan/Registrasi paling sedikit memuat: a. nomor urut; b. tanggal penerimaan; c. tanggal dan nomor Naskah Dinas; d. asal Naskah Dinas; e. isi ringkas Naskah Dinas; f. unit kerja yang dituju; dan g. keterangan. 3.	Pengarahan naskah dinas masuk •	Bukti dukung berupa dokumentasi yang menunjukkan pengarahan naskah dinas sesuai dengan tujuan naskah. •	Pengarahan Naskah Dinas masuk dengan klasifikasi keamanan sangat rahasia, rahasia, dan terbatas disampaikan langsung kepada Unit Pengolah yang dituju. •	Pengarahan Naskah Dinas masuk dengan kategori biasa/terbuka dilakukan dengan membuka, membaca dan memahami keseluruhan isi dan maksud Naskah Dinas untuk mengetahui Unit Pengolah yang akan menindaklanjuti Naskah Dinas tersebut. 4.	Penyampaian naskah dinas masuk Bukti dukung berupa dokumentasi yang menunjukkan penyampaian naskah dinas/telah diterima sesuai unit yang tertuju. Contoh: Buku ekspedisi naskah dinas masuk atau lembar tanda terima penyampaian. Bukti penyampaian memuat informasi tentang: a. nomor urut pencatatan; b. tanggal dan nomor Naskah Dinas;'),
(2, 'Admin', NULL, NULL, NULL, NULL, 2, ''),
(3, 'UK', NULL, NULL, NULL, NULL, 3, ''),
(4, 'UP', NULL, NULL, NULL, NULL, 4, ''),
(5, 'Auditor', NULL, NULL, NULL, NULL, 5, ''),
(6, 'Laporan', NULL, NULL, NULL, NULL, 6, ''),
(7, 'Bantuan', NULL, NULL, NULL, NULL, 7, ''),
(10, 'Pengaturan', 'master/pengaturan.php', 'ek8d9s2v', NULL, 2, 1, ''),
(11, 'Master Tahun', 'master/masterTahun.php', 'd2rbv0kz', NULL, 2, 2, ''),
(12, 'Master OPD', 'master/masterOPD.php', 'jx0kw13v', NULL, 2, 3, ''),
(13, 'Master User', 'master/masterUser.php', 'b0w3cpvm', NULL, 2, 4, ''),
(14, 'Master Auditor', 'master/masterAuditor.php', 'a9d2g8qs', NULL, 2, 5, ''),
(15, 'Master UK', 'master/masterUK.php', 'n7xv0zpd', NULL, 2, 6, ''),
(16, 'Master UP', 'master/masterUP.php', 'u6p3km2c', NULL, 2, 7, ''),
(17, 'Master Jadwal', 'master/masterJadwal.php', 'e9p3as2w', NULL, 2, 8, ''),
(18, 'Pembagian OPD Auditor', 'master/masterJob.php', 'v4pqw8sj', NULL, 2, 9, ''),
(19, 'Data Umum', 'UK/dataUmum.php', 'q4c8a1vn', NULL, 3, 1, ''),
(20, 'Evaluasi Mandiri', 'UK/evaluasiMandiri.php', 'y1v9mtcz', NULL, 3, 2, ''),
(21, 'RHAS', 'UK/RHAS.php', 'f7xw2mzn', NULL, 3, 3, ''),
(22, 'Evaluasi Final', 'UK/evaluasiFinal.php', 'h4k8p1ds', NULL, 3, 4, ''),
(23, 'LAKI', 'UK/LAKI.php', 'g1z7b9xu', NULL, 3, 5, ''),
(24, 'Data Umum', 'UP/dataUmum.php', 't19uvm8k', NULL, 4, 1, ''),
(25, 'Evaluasi Mandiri', 'UP/evaluasiMandiri.php', 'z2vx7r1p', NULL, 4, 2, ''),
(26, 'RHAS', 'UP/RHAS.php', 'j7q3zmwy', NULL, 4, 3, ''),
(27, 'Evaluasi Final', 'UP/evaluasiFinal.php', 'x3mb6zwq', NULL, 4, 4, ''),
(28, 'LAKI', 'UP/lAKI.php', 'm2b5k7pd', NULL, 4, 5, ''),
(29, 'Data Umum', 'auditor/dataUmum.php', 'a1p9sd8e', NULL, 5, 1, ''),
(30, 'Evaluasi Mandiri', 'auditor/evaluasiMandiri.php', 'e5u3vm9s', NULL, 5, 2, ''),
(31, 'RHAS', 'auditor/RHAS.php', 'u8k5x2qn', NULL, 5, 3, ''),
(32, 'Evaluasi Final', 'auditor/evaluasiFinal.php', 'q7w1nd3z', NULL, 5, 4, ''),
(33, 'LAKI', 'auditor/LAKI.php', 'p4n8bx9m', NULL, 5, 5, ''),
(34, 'Rangkuman', 'auditor/rangkuman.php', 'hdyj4uh2', NULL, 5, 6, ''),
(35, 'RHAS', 'laporan/RHAS.php', 'k5l3mz9x', NULL, 6, 1, ''),
(36, 'LAKI', 'laporan/LAKI.php', 'm8k2w7pd', NULL, 6, 2, ''),
(37, 'Rangkuman', 'laporan/rangkuman.php', 'ksduav31', NULL, 6, 3, ''),
(38, 'BAB II', 'laporan/BABII.php', 'p1hvmz47', NULL, 6, 4, ''),
(39, 'Rekapitulasi', 'laporan/rekapitulasi.php', 'zo8wrqjp', NULL, 6, 5, ''),
(40, 'Manual Book', 'bantuan/manualBook.php', 'f8w2mqzk', NULL, 7, 1, ''),
(41, 'Peraturan/Perundangan Kearsipan', 'bantuan/peraturan.php', 'nx7k3vua', NULL, 7, 2, ''),
(42, 'User', NULL, NULL, NULL, NULL, 8, ''),
(43, 'Login', 'user/login.php', 'amavcyil', NULL, 42, 1, ''),
(44, 'Logout', 'user/logout.php', 'wzpraoep', NULL, 42, 2, ''),
(45, 'Profil', 'user/profil.php', 'plhppgnw', NULL, 42, 3, '');

-- --------------------------------------------------------

--
-- Table structure for table `opd`
--

CREATE TABLE `opd` (
  `id` int NOT NULL,
  `nama_opd` varchar(100) NOT NULL,
  `singkatan` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `opd`
--

INSERT INTO `opd` (`id`, `nama_opd`, `singkatan`, `alamat`, `updated_at`) VALUES
(1, 'Sekretariat Daerah', 'SETDA', 'Jl P. Antasari No 1 Kandangan', '2025-07-31 06:19:09'),
(2, 'Sekretariat DPRD', 'SETWAN', 'Kandangan', '2025-07-13 21:55:49'),
(3, 'Inspektorat Daerah', 'Inspektorat', 'Kandangan', '2025-07-07 18:04:52'),
(4, 'Dinas Pendidikan dan Kebudayaan', 'Disdikbud', 'Kandangan', '2025-07-07 18:04:52'),
(5, 'Dinas Kesehatan', 'Dinkes', 'Kandangan', '2025-07-07 18:04:52'),
(6, 'Dinas Pekerjaan Umum dan Tata Ruang', 'DPUTR', 'Kandangan', '2025-07-07 18:04:52'),
(7, 'Dinas Perumahan Rakyat, Kawasan Permukiman, dan Lingkungan Hidup', 'Disperkim LH', 'Kandangan', '2025-07-07 18:04:52'),
(8, 'Satuan Polisi Pamong Praja dan Pemadam Kebakaran', 'Satpol PP & Damkar', 'Kandangan', '2025-07-07 18:04:52'),
(9, 'Dinas Sosial', 'Dinsos', 'Kandangan', '2025-07-07 18:04:52'),
(10, 'Dinas Ketahanan Pangan', 'DKP', 'Kandangan', '2025-07-07 18:04:52'),
(11, 'Dinas Kependudukan dan Pencatatan Sipil', 'Disdukcapil', 'Kandangan', '2025-07-07 18:04:52'),
(12, 'Dinas Pemberdayaan Masyarakat dan Desa', 'DPMD', 'Kandangan', '2025-07-07 18:04:52'),
(13, 'Dinas Pengendalian Penduduk, KB, Pemberdayaan Perempuan & Perlindungan Anak', 'DP2KBP3A', 'Kandangan', '2025-07-07 18:04:52'),
(14, 'Dinas Perhubungan', 'Dishub', 'Kandangan', '2025-07-07 18:04:52'),
(15, 'Dinas Komunikasi dan Informatika', 'Diskominfo', 'Kandangan', '2025-07-07 18:04:52'),
(16, 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'DPMPTSP', 'Kandangan', '2025-07-07 18:04:52'),
(17, 'Dinas Perpustakaan dan Kearsipan', 'Dispusip', 'Kandangan', '2025-07-07 18:04:52'),
(18, 'Dinas Perikanan', 'Diskan', 'Kandangan', '2025-07-07 18:04:52'),
(19, 'Dinas Pemuda, Olahraga, dan Pariwisata', 'Disporapar', 'Kandangan', '2025-07-07 18:04:52'),
(20, 'Dinas Pertanian', 'Distan', 'Kandangan', '2025-07-07 18:04:52'),
(21, 'Dinas Perdagangan', 'Disdag', 'Kandangan', '2025-07-07 18:04:52'),
(22, 'Dinas Tenaga Kerja, Koperasi, UKM, dan Perindustrian', 'DISNAKERKOP UKMPERIN', 'Kandangan', '2025-07-07 18:04:52'),
(23, 'Badan Perencanaan Pembangunan, Penelitian, dan Pengembangan Daerah', 'Bappelitbangda', 'Kandangan', '2025-07-07 18:04:52'),
(24, 'Badan Pengelolaan Keuangan dan Pendapatan Daerah', 'BPKPD', 'Kandangan', '2025-07-07 18:04:52'),
(25, 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia', 'BKPSDM', 'Kandangan', '2025-07-07 18:04:52'),
(26, 'Badan Kesatuan Bangsa dan Politik', 'Kesbangpol', 'Kandangan', '2025-07-07 18:04:52'),
(27, 'Badan Penanggulangan Bencana Daerah', 'BPBD', 'Kandangan', '2025-07-07 18:04:52'),
(28, 'Kecamatan Kandangan', 'KDG', 'Kandangan', '2025-07-07 18:07:33'),
(29, 'Kecamatan Angkinang', 'ANGK', 'Angkinang', '2025-07-07 18:07:33'),
(30, 'Kecamatan Daha Selatan', 'DSEL', 'Nagara', '2025-07-07 18:07:33'),
(31, 'Kecamatan Daha Utara', 'DHUT', 'Ambarai', '2025-07-07 18:07:33'),
(32, 'Kecamatan Daha Barat', 'DBAR', 'Baruh Jaya', '2025-07-07 18:07:33'),
(33, 'Kecamatan Kalumpang', 'KLMP', 'Kalumpang', '2025-07-07 18:07:33'),
(34, 'Kecamatan Loksado', 'LOKS', 'Loksado', '2025-07-07 18:07:33'),
(35, 'Kecamatan Padang Batung', 'PBTG', 'Padang Batung', '2025-07-07 18:07:33'),
(36, 'Kecamatan Simpur', 'SIMP', 'Simpur', '2025-07-07 18:07:33'),
(37, 'Kecamatan Sungai Raya', 'SRYA', 'Sungai Raya', '2025-07-13 21:53:23'),
(38, 'Kecamatan Telaga Langsat', 'TEGAL', 'Telaga Langsat', '2025-07-07 18:07:33');

-- --------------------------------------------------------

--
-- Table structure for table `pilihan_jawaban`
--

CREATE TABLE `pilihan_jawaban` (
  `id` int NOT NULL,
  `instrumen_id` int NOT NULL,
  `nilai` int NOT NULL,
  `label` varchar(1) NOT NULL,
  `deskripsi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pilihan_jawaban`
--

INSERT INTO `pilihan_jawaban` (`id`, `instrumen_id`, `nilai`, `label`, `deskripsi`) VALUES
(1, 1, 1, 'a', 'Belum melaksanakan pengendalian naskah dinas masuk'),
(2, 1, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian naskah dinas masuk'),
(3, 1, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian naskah dinas masuk'),
(4, 1, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian naskah dinas masuk'),
(5, 1, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian naskah dinas'),
(6, 2, 1, 'a', 'Belum melaksanakan pengendalian naskah dinas keluar'),
(7, 2, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian naskah dinas keluar'),
(8, 2, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian naskah dinas keluar'),
(9, 2, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian naskah dinas keluar'),
(10, 2, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian naskah dinas'),
(11, 3, 1, 'a', 'Belum terdapat daftar arsip inaktif untuk kegiatan layanan arsip inaktif'),
(12, 3, 2, 'b', 'Terdapat daftar arsip inaktif untuk kegiatan layanan arsip inaktif'),
(13, 3, 3, 'c', 'Berdasarkan SKKAAD'),
(14, 3, 4, 'd', 'Dicatat, < 3 pengguna'),
(15, 3, 5, 'e', 'Dicatat, ≥ 3 pengguna dalam setahun terakhir'),
(16, 4, 1, 'a', 'Belum melaksanakan penataan'),
(17, 4, 2, 'b', 'Belum sesuai prinsip asal-usul & aturan asli'),
(18, 4, 3, 'c', 'Sesuai 0–70%'),
(19, 4, 4, 'd', 'Sesuai >70–90%'),
(20, 4, 5, 'e', 'Sesuai >90–100%'),
(21, 5, 1, 'a', 'Belum menyusun daftar'),
(22, 5, 2, 'b', '>0–50%'),
(23, 5, 3, 'c', '>50–70%'),
(24, 5, 4, 'd', '>70–90%'),
(25, 5, 5, 'e', '>90–100%'),
(26, 6, 1, 'a', 'Belum ada daftar sesuai ketentuan'),
(27, 6, 2, 'b', '>0–50%'),
(28, 6, 3, 'c', '>50–70%'),
(29, 6, 4, 'd', '>70–90%'),
(30, 6, 5, 'e', '>90–100%'),
(31, 7, 1, 'a', 'Belum menyimpan arsip inaktif'),
(32, 7, 2, 'b', 'Disimpan >5 tahun'),
(33, 7, 3, 'c', 'Disimpan 1–5 tahun'),
(34, 7, 4, 'd', '<1 tahun'),
(35, 7, 5, 'e', 'Tidak melewati retensi'),
(36, 8, 1, 'a', 'Tidak sesuai'),
(37, 8, 2, 'b', 'Sesuai 0–30%'),
(38, 8, 3, 'c', 'Sesuai >30–60%'),
(39, 8, 4, 'd', 'Sesuai >60–<100%'),
(40, 8, 5, 'e', 'Sesuai 100%'),
(41, 9, 1, 'a', 'Belum dilakukan'),
(42, 9, 2, 'b', 'Direncanakan'),
(43, 9, 3, 'c', 'Memenuhi 1–2 kriteria'),
(44, 9, 4, 'd', 'Memenuhi 3–4 kriteria'),
(45, 9, 5, 'e', 'Memenuhi seluruh kriteria'),
(46, 10, 1, 'a', 'Tidak ada'),
(47, 10, 2, 'b', '>0–40% UP'),
(48, 10, 3, 'c', '>40–60% UP'),
(49, 10, 4, 'd', '>60–<100% UP'),
(50, 10, 5, 'e', 'Semua UP'),
(51, 11, 1, 'a', 'Belum'),
(52, 11, 2, 'b', 'Identifikasi'),
(53, 11, 3, 'c', 'Menyusun daftar'),
(54, 11, 4, 'd', '1 kali/5 tahun'),
(55, 11, 5, 'e', '≥2 kali/5 tahun'),
(56, 12, 1, 'a', 'Belum'),
(57, 12, 2, 'b', 'Direncanakan'),
(58, 12, 3, 'c', 'Dalam proses'),
(59, 12, 4, 'd', '1 kali/5 tahun'),
(60, 12, 5, 'e', '≥2 kali/5 tahun'),
(61, 13, 1, 'a', 'Belum'),
(62, 13, 2, 'b', 'Dalam proses'),
(63, 13, 3, 'c', 'Sekali (4.5–4.8)'),
(64, 13, 4, 'd', '1 kali sesuai prosedur'),
(65, 13, 5, 'e', '≥2 kali sesuai prosedur'),
(66, 14, 1, 'a', 'Tidak ada'),
(67, 14, 2, 'b', 'Diusulkan'),
(68, 14, 3, 'c', 'Ada tapi belum tersertifikasi'),
(69, 14, 4, 'd', 'Sedang sertifikasi'),
(70, 14, 5, 'e', 'Sudah tersertifikasi'),
(71, 15, 1, 'a', 'Belum ada yang lulus'),
(72, 15, 2, 'b', 'Mengusulkan ke ANRI'),
(73, 15, 3, 'c', 'Dalam proses'),
(74, 15, 4, 'd', 'Sebagian sudah lulus'),
(75, 15, 5, 'e', 'Semua sudah lulus'),
(76, 16, 1, 'a', 'Belum ikut pengembangan'),
(77, 16, 2, 'b', 'Diusulkan'),
(78, 16, 3, 'c', 'Sosialisasi & bimtek'),
(79, 16, 4, 'd', 'Sebagian ikut diklat teknis'),
(80, 16, 5, 'e', 'Semua ikut diklat teknis'),
(81, 17, 1, 'a', 'Belum memenuhi'),
(82, 17, 2, 'b', 'Diusulkan'),
(83, 17, 3, 'c', 'Dijadwalkan'),
(84, 17, 4, 'd', 'Sedang ikut diklat'),
(85, 17, 5, 'e', 'Sudah lulus diklat'),
(86, 18, 1, 'a', 'Tidak sesuai'),
(87, 18, 2, 'b', 'Memenuhi 1 kriteria'),
(88, 18, 3, 'c', 'Memenuhi 2 kriteria'),
(89, 18, 4, 'd', 'Memenuhi 3–4 kriteria'),
(90, 18, 5, 'e', 'Memenuhi seluruh kriteria'),
(91, 19, 1, 'a', 'Tidak sesuai'),
(92, 19, 2, 'b', 'Memenuhi 1–3 kriteria'),
(93, 19, 3, 'c', 'Memenuhi 4–6 kriteria'),
(94, 19, 4, 'd', 'Memenuhi 7–9 kriteria'),
(95, 19, 5, 'e', 'Memenuhi seluruh kriteria'),
(96, 20, 1, 'a', 'Seluruh sampel naskah dinas belum sesuai dengan tata naskah dinas yang berlaku.'),
(97, 20, 2, 'b', 'Sebanyak 1 s.d. 3 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(98, 20, 3, 'c', 'Sebanyak 4 s.d. 6 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(99, 20, 4, 'd', 'Sebanyak 7 s.d. 9 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(100, 20, 5, 'e', 'Seluruh sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(101, 21, 1, 'a', 'Seluruh sampel naskah dinas belum ditandatangani menggunakan TTE terverifikasi.'),
(102, 21, 2, 'b', 'Sebanyak 1 s.d. 3 sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(103, 21, 3, 'c', 'Sebanyak 4 s.d. 6 sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(104, 21, 4, 'd', 'Sebanyak 7 s.d. 9 sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(105, 21, 5, 'e', 'Seluruh sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(106, 22, 1, 'a', 'Belum terdapat naskah dinas yang ditandatangani dan dikirim melalui aplikasi.'),
(107, 22, 2, 'b', '>0% s.d. 50% telah dikirim.'),
(108, 22, 3, 'c', '>50% s.d. 70% telah dikirim.'),
(109, 22, 4, 'd', '>70% s.d. 90% telah dikirim.'),
(110, 22, 5, 'e', '>90% s.d. 100% telah dikirim.'),
(111, 23, 1, 'a', 'Belum terdapat naskah dinas yang ditindaklanjuti.'),
(112, 23, 2, 'b', '>0% s.d. 50% telah ditindaklanjuti.'),
(113, 23, 3, 'c', '>50% s.d. 70% telah ditindaklanjuti.'),
(114, 23, 4, 'd', '>70% s.d. 90% telah ditindaklanjuti.'),
(115, 23, 5, 'e', '>90% s.d. 100% telah ditindaklanjuti.'),
(116, 24, 1, 'a', 'Seluruh sampel naskah dinas belum sesuai dengan tata naskah dinas yang berlaku.'),
(117, 24, 2, 'b', 'Sebanyak 1 s.d. 3 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(118, 24, 3, 'c', 'Sebanyak 4 s.d. 6 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(119, 24, 4, 'd', 'Sebanyak 7 s.d. 9 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(120, 24, 5, 'e', 'Seluruh sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(121, 25, 1, 'a', 'Belum melaksanakan pengendalian.'),
(122, 25, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian.'),
(123, 25, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian.'),
(124, 25, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian.'),
(125, 25, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian.'),
(126, 26, 1, 'a', 'Belum melaksanakan pengendalian.'),
(127, 26, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian.'),
(128, 26, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian.'),
(129, 26, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian.'),
(130, 26, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian.'),
(131, 27, 1, 'a', 'Belum menggunakan.'),
(132, 27, 2, 'b', 'Dalam proses merencanakan penggunaan.'),
(133, 27, 3, 'c', 'Telah mendapat akun namun belum digunakan.'),
(134, 27, 4, 'd', 'Digunakan sampai Kepala Perangkat Daerah.'),
(135, 27, 5, 'e', 'Digunakan sampai Kepala Bidang/Seksi.'),
(136, 28, 1, 'a', 'Belum terdapat daftar arsip aktif.'),
(137, 28, 2, 'b', 'Terdapat daftar arsip aktif.'),
(138, 28, 3, 'c', 'Berdasarkan SKKAAD.'),
(139, 28, 4, 'd', 'Berdasarkan SKKAAD + sarana pencatatan.'),
(140, 28, 5, 'e', 'Berdasarkan SKKAAD + layanan + pencatatan.'),
(141, 29, 1, 'a', 'Belum melaksanakan.'),
(142, 29, 2, 'b', 'Membuat folder tetapi belum ada isi.'),
(143, 29, 3, 'c', 'Pemberkasan masuk/keluar.'),
(144, 29, 4, 'd', 'Pemberkasan masuk dan keluar.'),
(145, 29, 5, 'e', 'Pemberkasan sesuai klasifikasi.'),
(146, 30, 1, 'a', 'Belum melaksanakan.'),
(147, 30, 2, 'b', '>0% s.d. 50%.'),
(148, 30, 3, 'c', '>50% s.d. 70%.'),
(149, 30, 4, 'd', '>70% s.d. 90%.'),
(150, 30, 5, 'e', '>90% s.d. 100%.'),
(151, 31, 1, 'a', 'Belum menyusun.'),
(152, 31, 2, 'b', 'Menyusun tapi belum sesuai.'),
(153, 31, 3, 'c', 'Menyusun sesuai ketentuan.'),
(154, 31, 4, 'd', 'Sesuai ketentuan tapi belum rutin.'),
(155, 31, 5, 'e', 'Sesuai ketentuan dan rutin.'),
(156, 32, 1, 'a', 'Belum ada berkas ditutup.'),
(157, 32, 2, 'b', 'Retensi aktif >2 tahun.'),
(158, 32, 3, 'c', 'Retensi aktif ≤2 tahun.'),
(159, 32, 4, 'd', 'Retensi aktif ≤1 tahun.'),
(160, 32, 5, 'e', 'Tidak melebihi tahun pengawasan.'),
(161, 33, 1, 'a', 'Belum melaksanakan.'),
(162, 33, 2, 'b', 'Membuat folder tetapi belum ada isi.'),
(163, 33, 3, 'c', 'Pemberkasan masuk/keluar.'),
(164, 33, 4, 'd', 'Pemberkasan masuk dan keluar.'),
(165, 33, 5, 'e', 'Pemberkasan sesuai klasifikasi.'),
(166, 34, 1, 'a', 'Belum melaksanakan.'),
(167, 34, 2, 'b', '>0% s.d. 50%.'),
(168, 34, 3, 'c', '>50% s.d. 70%.'),
(169, 34, 4, 'd', '>70% s.d. 90%.'),
(170, 34, 5, 'e', '>90% s.d. 100%.'),
(171, 35, 1, 'a', 'Belum menyusun.'),
(172, 35, 2, 'b', 'Menyusun tapi belum sesuai.'),
(173, 35, 3, 'c', 'Menyusun sesuai ketentuan.'),
(174, 35, 4, 'd', 'Sesuai ketentuan tapi belum rutin.'),
(175, 35, 5, 'e', 'Sesuai ketentuan dan rutin.'),
(176, 36, 1, 'a', 'Belum ada berkas ditutup.'),
(177, 36, 2, 'b', 'Retensi aktif >2 tahun.'),
(178, 36, 3, 'c', 'Retensi aktif ≤2 tahun.'),
(179, 36, 4, 'd', 'Retensi aktif ≤1 tahun.'),
(180, 36, 5, 'e', 'Tidak melebihi tahun pengawasan.'),
(181, 37, 1, 'a', 'Tidak sesuai.'),
(182, 37, 2, 'b', 'Sesuai 0–30%.'),
(183, 37, 3, 'c', 'Sesuai >30–60%.'),
(184, 37, 4, 'd', 'Sesuai >60–<100%.'),
(185, 37, 5, 'e', 'Sesuai 100%.'),
(186, 38, 1, 'a', 'Belum dilakukan.'),
(187, 38, 2, 'b', 'Direncanakan.'),
(188, 38, 3, 'c', 'Memenuhi 1–2 kriteria.'),
(189, 38, 4, 'd', 'Memenuhi 3–4 kriteria.'),
(190, 38, 5, 'e', 'Memenuhi seluruh kriteria.'),
(191, 39, 1, 'a', 'Belum tersedia.'),
(192, 39, 2, 'b', 'Direncanakan.'),
(193, 39, 3, 'c', 'Sudah identifikasi.'),
(194, 39, 4, 'd', 'Sudah ditetapkan.'),
(195, 39, 5, 'e', 'Sudah dilindungi/diproteksi.'),
(196, 40, 1, 'a', 'Belum melaksanakan.'),
(197, 40, 2, 'b', 'Proses penyeleksian.'),
(198, 40, 3, 'c', 'Pengajuan usul pindah.'),
(199, 40, 4, 'd', 'Persetujuan oleh unit kearsipan.'),
(200, 40, 5, 'e', 'Berita acara dan daftar dipindahkan.'),
(201, 41, 1, 'a', 'Belum melaksanakan.'),
(202, 41, 2, 'b', 'Memenuhi 1 prosedur.'),
(203, 41, 3, 'c', 'Memenuhi 2 prosedur.'),
(204, 41, 4, 'd', 'Memenuhi 3–4 prosedur.'),
(205, 41, 5, 'e', 'Memenuhi seluruh prosedur.'),
(206, 42, 1, 'a', 'Belum pernah.'),
(207, 42, 2, 'b', '1 kali.'),
(208, 42, 3, 'c', '2 kali.'),
(209, 42, 4, 'd', '3 kali.'),
(210, 42, 5, 'e', '4 kali.'),
(211, 43, 1, 'a', 'Belum tersedia.'),
(212, 43, 2, 'b', 'Mengusulkan pengadaan.'),
(213, 43, 3, 'c', 'Ada pengelola arsip dengan SK.'),
(214, 43, 4, 'd', 'Ada arsiparis belum tersertifikasi.'),
(215, 43, 5, 'e', 'Ada arsiparis tersertifikasi.'),
(216, 44, 1, 'a', 'Belum ada yang tersertifikasi.'),
(217, 44, 2, 'b', 'Mengusulkan sertifikasi.'),
(218, 44, 3, 'c', 'Dalam proses sertifikasi.'),
(219, 44, 4, 'd', 'Sebagian sudah lulus.'),
(220, 44, 5, 'e', 'Seluruhnya lulus.'),
(221, 45, 1, 'a', 'Belum memenuhi.'),
(222, 45, 2, 'b', 'Diusulkan ikut diklat.'),
(223, 45, 3, 'c', 'Dipastikan akan ikut diklat.'),
(224, 45, 4, 'd', 'Sedang ikut diklat.'),
(225, 45, 5, 'e', 'Sudah ikut dan lulus diklat.'),
(226, 46, 1, 'a', 'Belum sesuai kriteria.'),
(227, 46, 2, 'b', '1 sarana sesuai.'),
(228, 46, 3, 'c', '2 sarana sesuai.'),
(229, 46, 4, 'd', '3 sarana sesuai.'),
(230, 46, 5, 'e', 'Seluruh sarana sesuai.'),
(231, 47, 1, 'a', 'Belum disimpan dengan sarana sesuai.'),
(232, 47, 2, 'b', '>0% s.d. 50% disimpan sesuai.'),
(233, 47, 3, 'c', '>50% s.d. 70% disimpan sesuai.'),
(234, 47, 4, 'd', '>70% s.d. 90% disimpan sesuai.'),
(235, 47, 5, 'e', '>90% s.d. 100% disimpan sesuai.');

-- --------------------------------------------------------

--
-- Table structure for table `tahun`
--

CREATE TABLE `tahun` (
  `id` int NOT NULL,
  `nama_tahun` varchar(4) NOT NULL,
  `aktif` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tahun`
--

INSERT INTO `tahun` (`id`, `nama_tahun`, `aktif`) VALUES
(2, '2025', 1),
(3, '2026', 0),
(4, '2027', 0),
(15, '2028', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tugas_auditor`
--

CREATE TABLE `tugas_auditor` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `auditor_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `unit_kearsipan`
--

CREATE TABLE `unit_kearsipan` (
  `id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `penanggung_jawab` varchar(100) DEFAULT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `unit_pengolah`
--

CREATE TABLE `unit_pengolah` (
  `id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `penanggung_jawab` varchar(100) DEFAULT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level_id` int NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `level_id`, `status`, `created_at`, `updated_at`) VALUES
(6, 'syam', '$2y$10$nw3jzEUsqJL.laME6vwo6e0vO6WmAhjRkfDSSCCyU9u92Sb6/siGm', 'Syamsuddin Ideris', 1, 'aktif', '2025-07-12 10:42:36', '2025-07-12 20:21:45'),
(12, 'ica', '$2y$10$b5LmKCaINEWHteGgU6WpuuPIpUc53yyogrnMfrFEoUsz5MwDuszqu', 'Annisa Rahmalia', 2, 'aktif', '2025-07-14 07:03:01', '2025-07-31 07:10:04'),
(18, 'ramli', '$2y$10$efi7SBrn0FfCByKEROejOuo93FbGJnJn4dUScOdeYaurtWxYEGJSa', 'Muhammad Ramli', 2, 'aktif', '2025-07-31 07:10:19', '2025-07-31 07:10:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_rights`
--
ALTER TABLE `access_rights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `level_id` (`level_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `instrumen`
--
ALTER TABLE `instrumen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`);

--
-- Indexes for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`);

--
-- Indexes for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `instrumen_id` (`instrumen_id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_level` (`nama_level`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `opd`
--
ALTER TABLE `opd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instrumen_id` (`instrumen_id`);

--
-- Indexes for table `tahun`
--
ALTER TABLE `tahun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_tahun` (`nama_tahun`),
  ADD UNIQUE KEY `unique_nama_tahun` (`nama_tahun`);

--
-- Indexes for table `tugas_auditor`
--
ALTER TABLE `tugas_auditor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tahun_id` (`tahun_id`,`auditor_id`,`opd_id`),
  ADD KEY `auditor_id` (`auditor_id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `unit_kearsipan`
--
ALTER TABLE `unit_kearsipan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `unit_pengolah`
--
ALTER TABLE `unit_pengolah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `level_id` (`level_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_rights`
--
ALTER TABLE `access_rights`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instrumen`
--
ALTER TABLE `instrumen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `opd`
--
ALTER TABLE `opd`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=236;

--
-- AUTO_INCREMENT for table `tahun`
--
ALTER TABLE `tahun`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tugas_auditor`
--
ALTER TABLE `tugas_auditor`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `unit_kearsipan`
--
ALTER TABLE `unit_kearsipan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `unit_pengolah`
--
ALTER TABLE `unit_pengolah`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_rights`
--
ALTER TABLE `access_rights`
  ADD CONSTRAINT `access_rights_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `access_rights_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  ADD CONSTRAINT `data_umum_uk_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `data_umum_uk_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  ADD CONSTRAINT `data_umum_up_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `data_umum_up_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `instrumen`
--
ALTER TABLE `instrumen`
  ADD CONSTRAINT `instrumen_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`);

--
-- Constraints for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  ADD CONSTRAINT `jadwal_evaluasi_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_3` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`);

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD CONSTRAINT `pilihan_jawaban_ibfk_1` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tugas_auditor`
--
ALTER TABLE `tugas_auditor`
  ADD CONSTRAINT `tugas_auditor_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tugas_auditor_ibfk_2` FOREIGN KEY (`auditor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tugas_auditor_ibfk_3` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `unit_kearsipan`
--
ALTER TABLE `unit_kearsipan`
  ADD CONSTRAINT `unit_kearsipan_ibfk_1` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `unit_pengolah`
--
ALTER TABLE `unit_pengolah`
  ADD CONSTRAINT `unit_pengolah_ibfk_1` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
