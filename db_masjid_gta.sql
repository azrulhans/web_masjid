-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Okt 2025 pada 14.05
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
-- Database: `db_masjid_gta`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `beritas`
--

CREATE TABLE `beritas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul_berita` varchar(255) NOT NULL,
  `isi_berita` longtext NOT NULL,
  `gambar_berita` varchar(255) DEFAULT NULL,
  `tanggal_publikasi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `beritas`
--

INSERT INTO `beritas` (`id`, `judul_berita`, `isi_berita`, `gambar_berita`, `tanggal_publikasi`, `created_at`, `updated_at`) VALUES
(4, 'Qurban 12131', 'qwqwqw', '1759045188_1000838.jpg', '2025-09-03', '2025-09-27 23:54:44', '2025-09-28 00:39:48'),
(5, 'Qurban11', 'alhamdulillahh', '1759045142_bt.jpeg', '2025-09-09', '2025-09-28 00:38:45', '2025-09-28 00:39:37'),
(6, 'kegiatan 1 muharram', 'Kegiatan Peringatan 1 Muharram diselenggarakan dalam rangka menyambut Tahun Baru Islam 1447 H. Momentum ini dimanfaatkan untuk memperkuat ukhuwah islamiyah, menumbuhkan semangat hijrah menuju kebaikan, serta mengingatkan kembali makna perjalanan hijrah Rasulullah ﷺ sebagai tonggak perjuangan umat Islam.\r\n\r\nAcara diisi dengan berbagai rangkaian kegiatan keagamaan, di antaranya:\r\n\r\nDoa dan dzikir bersama, sebagai wujud rasa syukur atas kesempatan memasuki tahun baru hijriyah.\r\n\r\nCeramah atau tausiyah, yang mengangkat tema hijrah, semangat memperbaiki diri, serta meneladani perjuangan Nabi Muhammad ﷺ.\r\n\r\nKegiatan sosial dan kebersamaan, seperti santunan anak yatim/piatu, gotong royong, atau kegiatan bakti sosial sebagai bentuk kepedulian terhadap sesama.\r\n\r\nKreativitas anak-anak dan remaja, seperti pawai obor, lomba islami, atau pentas seni religi, yang bertujuan menanamkan nilai-nilai Islam sejak dini dengan cara yang menyenangkan.\r\n\r\nMelalui kegiatan ini, jamaah diharapkan dapat mengambil hikmah dari peringatan 1 Muharram, memperkokoh iman dan takwa, serta menjadikan momentum tahun baru Islam sebagai langkah nyata untuk hijrah menuju kehidupan yang lebih baik dan lebih bermanfaat bagi umat.', '1759114817_msjid.PNG', '2025-09-24', '2025-09-28 20:00:17', '2025-09-28 20:00:17'),
(7, 'kegiatan mabit', 'MABIT (Malam Bina Iman dan Taqwa) merupakan salah satu kegiatan pembinaan rohani yang biasanya dilaksanakan oleh lembaga pendidikan Islam, masjid, remaja masjid, ataupun organisasi keagamaan. Kegiatan ini dilakukan dengan cara menginap (bermalam) di masjid atau tempat tertentu dengan tujuan mempererat kebersamaan sekaligus menumbuhkan semangat ibadah dan keimanan.\r\n\r\nRangkaian acara MABIT biasanya meliputi:\r\n\r\nShalat berjamaah (Maghrib, Isya, Tahajjud, dan Subuh) untuk melatih kekhusyukan serta kedisiplinan dalam ibadah.\r\n\r\nTausiyah atau kajian keislaman, yang membahas tema-tema akhlak, iman, dan peningkatan ketakwaan.\r\n\r\nDzikir, doa bersama, dan tilawah Al-Qur’an sebagai penguat ikatan hati dengan Allah SWT.\r\n\r\nKegiatan motivasi dan pembinaan karakter, berupa diskusi kelompok, sharing, atau permainan edukatif yang menumbuhkan ukhuwah Islamiyah.\r\n\r\nMuhasabah malam, renungan diri untuk mendekatkan hati kepada Allah, meningkatkan rasa syukur, dan memperbaiki diri.\r\n\r\nMelalui kegiatan MABIT, peserta diharapkan dapat:\r\nMenumbuhkan kecintaan terhadap ibadah.\r\nMenguatkan iman dan takwa.\r\nMembiasakan akhlak yang baik dalam kehidupan sehari-hari.\r\nMempererat persaudaraan di antara sesama muslim.\r\n\r\nDengan demikian, MABIT bukan hanya sekadar kegiatan bermalam bersama, tetapi juga menjadi sarana pembinaan spiritual, penguatan karakter, serta bekal dalam menghadapi tantangan kehidupan dengan iman dan takwa.', '1759116662_ustaz-hanan-attaki.jpg', '2025-09-14', '2025-09-28 20:31:02', '2025-09-28 20:31:02'),
(8, 'Sosialisasi Pengurus', 'Sosialisasi pengurus masjid merupakan kegiatan yang dilaksanakan dengan tujuan memperkenalkan struktur kepengurusan masjid kepada jamaah serta menyampaikan program kerja yang akan dijalankan. Melalui kegiatan ini, jamaah diharapkan dapat lebih mengenal para pengurus, memahami peran serta tanggung jawab masing-masing bidang, serta mengetahui arah kebijakan pengelolaan masjid.\r\n\r\nSelain sebagai ajang perkenalan, sosialisasi juga menjadi sarana komunikasi antara pengurus dengan jamaah, sehingga tercipta hubungan yang harmonis, transparan, dan penuh rasa tanggung jawab. Dalam kegiatan ini, pengurus menyampaikan visi, misi, serta rencana kegiatan keagamaan, sosial, pendidikan, dan pemberdayaan yang akan dilaksanakan untuk kemaslahatan umat.\r\n\r\nDengan adanya sosialisasi ini, diharapkan jamaah dapat memberikan dukungan, partisipasi aktif, serta masukan yang konstruktif demi tercapainya tujuan bersama, yaitu menjadikan masjid sebagai pusat ibadah, pendidikan, dakwah, dan pengembangan masyarakat.', '1759126514_ban1.png', '2025-09-29', '2025-09-28 23:15:14', '2025-09-28 23:15:14'),
(9, 'Sosialisasi Masyarakat', 'Sosialisasi masyarakat adalah kegiatan yang bertujuan memberikan pemahaman, penyuluhan, serta informasi penting kepada warga terkait suatu program, kebijakan, atau isu tertentu. Melalui kegiatan ini, masyarakat diajak untuk lebih memahami hak, kewajiban, serta peran aktif mereka dalam mendukung pembangunan dan menciptakan lingkungan yang lebih baik.\r\n\r\nSosialisasi juga menjadi wadah komunikasi dua arah antara penyelenggara dengan masyarakat, sehingga terjadi keterbukaan informasi, peningkatan kesadaran, serta terciptanya partisipasi aktif dalam setiap kegiatan sosial maupun pembangunan. Dengan adanya sosialisasi masyarakat, diharapkan tercipta kebersamaan, kepedulian, serta peningkatan kualitas hidup yang berkelanjutan.', '1759126893_Leonardo_Phoenix_09_An_illustration_of_a_banner_with_the_text_1.jpg', '2025-09-28', '2025-09-28 23:21:33', '2025-09-28 23:21:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_kajians`
--

CREATE TABLE `jadwal_kajians` (
  `id` bigint(20) NOT NULL,
  `pekan` int(20) NOT NULL,
  `hari` varchar(100) NOT NULL,
  `waktu` varchar(100) NOT NULL,
  `tema_kajian` varchar(100) NOT NULL,
  `pemateri` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_kajians`
--

INSERT INTO `jadwal_kajians` (`id`, `pekan`, `hari`, `waktu`, `tema_kajian`, `pemateri`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rabu', 'Dhuha', 'Tadabbur Al-Qur’ani', 'Ust. Herfi G Faizi, Lc, M.Ag', '2025-10-07 00:42:09', '2025-10-07 00:42:09'),
(2, 1, 'Kamis', 'Dhuha', 'Kajian Muslimah : Fiqih', 'Ust. Abdullah Haidir, Lc.', '2025-10-07 00:42:55', '2025-10-07 00:44:15'),
(3, 1, 'Jumat', 'Ba’da Maghrib', 'Kajian Aqidah Tematik”', 'Ust. Farid Nu\'man Hasan, S.S', '2025-10-07 00:43:49', '2025-10-07 00:43:49'),
(4, 1, 'Sabtu', 'Ba’da Shubuh', 'Ngopi Sambil Ngaji', 'tbd', '2025-10-07 00:44:52', '2025-10-07 00:44:52'),
(5, 1, 'Sabtu', 'Ba’da Maghrib', 'Fiqih Manhaji  Asy-Syafi\'iyah', 'Ust. Hidayatullah  Asy-Syirbuniy, Lc', '2025-10-07 00:46:03', '2025-10-07 00:46:03'),
(6, 1, 'Ahad', 'Ba’da Shubuh', 'Fikih Siroh Nabawiyyah', 'Ust. Iman Matin, Lc., M.Pd', '2025-10-07 00:46:48', '2025-10-07 00:46:48'),
(7, 1, 'Ahad', 'Ba’da Maghrib', 'Prinsip Al-Quran Yang Ditinggalkan', 'Ust. Fathuddin Ja\'far, M.A', '2025-10-07 00:47:21', '2025-10-07 00:47:21'),
(8, 2, 'Senin', 'qsq', 'dwdw', 'dww', '2025-10-07 01:05:46', '2025-10-07 01:05:46'),
(9, 2, 'Selasa', 'Ba’da Maghrib', 'Fikih Siroh Nabawiyyah', 'aaa', '2025-10-09 07:59:13', '2025-10-09 07:59:56'),
(10, 3, 'Rabu', 'sdas', 'dsada', 'adsa', '2025-10-09 08:00:16', '2025-10-09 08:00:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_kegiatans`
--

CREATE TABLE `jadwal_kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kegiatan` varchar(255) NOT NULL,
  `waktu` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `ustadz_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_09_27_233633_create_ustadzs_table', 1),
(6, '2025_09_27_234055_create_jadwal_kegiatans_table', 1),
(7, '2025_09_27_234635_create_beritas_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajars`
--

CREATE TABLE `pengajars` (
  `id` bigint(20) NOT NULL,
  `nama_pengajar` varchar(255) NOT NULL,
  `foto_pengajar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajars`
--

INSERT INTO `pengajars` (`id`, `nama_pengajar`, `foto_pengajar`, `created_at`, `updated_at`) VALUES
(1, 'Ust Herfi Ghulam Faizi, Lc, M.Ag', '1759819042_herfi.jpg', '2025-10-06 23:37:22', '2025-10-06 23:37:33'),
(2, 'Ust Abdullah Haidir, Lc', '1759819073_abdullah.jpg', '2025-10-06 23:37:53', '2025-10-06 23:41:25'),
(3, 'Ust Abdurrahman Dani, Lc', '1759819093_abdurrahman.jpg', '2025-10-06 23:38:13', '2025-10-06 23:41:32'),
(4, 'Ustadzah Rufidah (ifi)', '1759819202_ifi.jpg', '2025-10-06 23:38:28', '2025-10-06 23:40:02'),
(5, 'Ustadzah Poppy Yuditya', '1759819124_poppy.jpg', '2025-10-06 23:38:44', '2025-10-09 08:01:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Masjid', 'admin@gmail.com', '2025-09-27 16:54:10', '$2y$12$ka8FYMpfKWMww6/hNePF.OV8aus4pYN257wi3Q1ViyxfEmyOHtWw.', '1uKF8aPuyqulvv4UKp4HZauzuGnbLv6IY2Q2u0pbFsYdIbavkloirXlblZ06', '2025-09-27 16:54:11', '2025-09-27 16:54:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ustadzs`
--

CREATE TABLE `ustadzs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_ustadz` varchar(255) NOT NULL,
  `foto_ustadz` varchar(255) DEFAULT NULL,
  `keahlian` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ustadzs`
--

INSERT INTO `ustadzs` (`id`, `nama_ustadz`, `foto_ustadz`, `keahlian`, `created_at`, `updated_at`) VALUES
(1, 'Ust Hidayatullah Asy-Syirbuniy, Lc', '1759065691_1.png', 'Fiqih Manhaji Asy-Syafi\'iyah', '2025-09-28 06:21:31', '2025-09-28 06:21:31'),
(2, 'Ust Sulam Mustareja', '1759066300_2.png', 'Aqidah Ahlussunah Waljama’ah', '2025-09-28 06:31:40', '2025-09-28 06:31:40'),
(3, 'Ust Dr. Abdur Rochim, M.A', '1759066349_3.png', 'Kitab Al-Riyadh Al-Shalihin', '2025-09-28 06:32:29', '2025-09-28 06:32:29'),
(4, 'Ust Dr. Muhammad Ardiansyah', '1759066401_4.png', 'Kitab Ayyuhal Walad', '2025-09-28 06:33:21', '2025-09-28 06:33:21'),
(5, 'Ust Abu Syakir (Darwo Maryono, S.Pd.I, M.Ag)', '1759066527_5.png', 'Kajian Aqidah Aswaja', '2025-09-28 06:35:27', '2025-09-28 06:35:27'),
(6, 'Ust KH Dr. Muhammad Rahman, Lc., M.A', '1759066590_6.png', 'Tadabbur Al-Quran Tematik', '2025-09-28 06:36:30', '2025-09-28 06:36:30'),
(7, 'Ust KH. Dr. Muslih Abdul Karim, M.A', '1759066661_7.png', 'Majlis Tafsir Al-Quran', '2025-09-28 06:37:41', '2025-09-28 06:37:41'),
(8, 'Ust Fathuddin Ja\'far, M.A', '1759066709_8.png', 'Prinsip Al-Quran Yang Ditinggalkan', '2025-09-28 06:38:29', '2025-09-28 06:38:29'),
(9, 'Ust Iman Matin, Lc., M.Pd', '1759066814_9.png', 'Fikih Siroh Nabawiyyah', '2025-09-28 06:40:14', '2025-09-28 06:40:14'),
(10, 'Ust Farid Nu’man, SS., M.Sos', '1759066881_10.png', 'Kajian Aqidah Tematik', '2025-09-28 06:41:21', '2025-09-28 06:41:21'),
(11, 'Ust. Agung Waspodo', '1759066940_11.png', 'Kitab Tarikh Dunia Islami', '2025-09-28 06:42:20', '2025-09-28 06:42:20'),
(12, 'Ust Muhammad Ihsan Tandjung, Lc', '1759066980_12.png', 'Ensiklopedia Akhir Jaman', '2025-09-28 06:43:00', '2025-09-28 06:43:00'),
(13, 'Ust Muhammad Arif Sulle, Lc', '1759067050_13.png', 'Fikih Perbandingan Mazhab', '2025-09-28 06:44:10', '2025-09-28 06:44:10'),
(14, 'Ust Ardhan Misa Tonadisiki, Lc', '1759067104_14.png', 'Kitab Al-Adab Al-Mufrod', '2025-09-28 06:45:04', '2025-09-28 06:45:04'),
(15, 'Gus Yusron (KH. Muhammad Yusron Shidqi, M.A)', '1759067228_15.png', 'Koeksistensi', '2025-09-28 06:47:08', '2025-09-29 00:21:13'),
(16, 'Ust Valentino Dinsi, S.E., M.M., M.B.A', '1759067260_16.png', 'Kontemporer Tematik', '2025-09-28 06:47:40', '2025-09-29 00:20:01'),
(17, 'Ust Najmi Umar Bakkar', '1759067331_17.png', 'Kitab 50 Sebab Terhindar Dari Siksa Kubur', '2025-09-28 06:48:51', '2025-09-29 00:19:21');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `beritas`
--
ALTER TABLE `beritas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jadwal_kajians`
--
ALTER TABLE `jadwal_kajians`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal_kegiatans`
--
ALTER TABLE `jadwal_kegiatans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_kegiatans_ustadz_id_foreign` (`ustadz_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pengajars`
--
ALTER TABLE `pengajars`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `ustadzs`
--
ALTER TABLE `ustadzs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `beritas`
--
ALTER TABLE `beritas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jadwal_kajians`
--
ALTER TABLE `jadwal_kajians`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `jadwal_kegiatans`
--
ALTER TABLE `jadwal_kegiatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pengajars`
--
ALTER TABLE `pengajars`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ustadzs`
--
ALTER TABLE `ustadzs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jadwal_kegiatans`
--
ALTER TABLE `jadwal_kegiatans`
  ADD CONSTRAINT `jadwal_kegiatans_ustadz_id_foreign` FOREIGN KEY (`ustadz_id`) REFERENCES `ustadzs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
