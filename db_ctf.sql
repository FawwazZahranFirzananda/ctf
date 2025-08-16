-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 04, 2025 at 04:09 PM
-- Server version: 10.11.10-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u310459146_db_ctf`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_08_12_160414_create_sessions_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `m_announcement`
--

CREATE TABLE `m_announcement` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` varchar(255) DEFAULT NULL,
  `is_pinned` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `m_announcement`
--

INSERT INTO `m_announcement` (`id`, `user_id`, `title`, `content`, `is_pinned`, `created_at`, `updated_at`) VALUES
(14, 1, 'Selamat datang!', 'Di platform pembelajaran capture the flag.', 1, '2025-07-05 17:46:47', '2025-07-09 10:25:53'),
(15, 1, 'Baru ditambahkan', 'Silahkan cek menu CTF Challenge atau Learning Materials.', 0, '2025-07-05 17:49:18', '2025-07-09 10:25:23'),
(18, 1, 'Penyesuaian Poin', 'Penyesuaian poin pada challenge dengan rentang yang telah disesuaikan pada setiap tingkat kesulitan.', 1, '2025-07-28 14:12:58', '2025-07-28 14:12:58');

-- --------------------------------------------------------

--
-- Table structure for table `m_categories`
--

CREATE TABLE `m_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `m_categories`
--

INSERT INTO `m_categories` (`id`, `category_name`, `description`, `created_at`, `updated_at`) VALUES
(5, 'Cryptography', 'Kategori Crypto berkaitan dengan dunia sandi dan enkripsi.', '2025-05-08 15:55:58', '2025-07-05 17:44:05'),
(6, 'Reverse Engineering', 'Reverse Engineering atau rekayasa balik adalah kategori yang meminta peserta untuk menganalisis dan memahami cara kerja sebuah program tanpa melihat kode sumbernya.', '2025-05-08 15:56:10', '2025-07-05 17:43:43'),
(7, 'Forensics', 'Forensik digital menekankan pada kemampuan untuk menyelidiki dan menganalisis file atau sistem digital.', '2025-05-08 16:01:34', '2025-07-05 17:44:26'),
(9, 'Binary Exploitation', 'Binary eksploitation atau PWN meminta peserta untuk menemukan dan mengeksploitasi kelemahan pada program komputer.', '2025-05-08 16:02:04', '2025-07-05 17:43:08'),
(10, 'Web Exploitation', 'Web Exploitation adalah kategori yang fokus pada keamanan situs web.', '2025-07-05 17:41:20', '2025-07-05 17:44:42');

-- --------------------------------------------------------

--
-- Table structure for table `m_challenges`
--

CREATE TABLE `m_challenges` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `points` int(11) DEFAULT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `is_hidden` int(15) DEFAULT NULL,
  `solved_count` int(15) DEFAULT NULL,
  `failed_count` int(15) DEFAULT 0,
  `difficulty` enum('easy','medium','hard') DEFAULT 'easy',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `m_challenges`
--

INSERT INTO `m_challenges` (`id`, `category_id`, `user_id`, `title`, `description`, `points`, `flag`, `file_url`, `is_hidden`, `solved_count`, `failed_count`, `difficulty`, `created_at`, `updated_at`) VALUES
(22, 7, 1, '07601', 'Kelihatannya ada yang aneh dengan gambar ini. Mungkin ada flag yang tersembunyi di dalamnya.', 200, 'ABCTF{Du$t1nS_D0jo}1r', 'file_challenges/1752062322AGT(07601).png', 0, 1, 0, 'medium', '2025-07-06 10:58:53', '2025-07-13 03:47:18'),
(27, 7, 1, 'Corrupted File', 'Identitas file ini tidak dikenali karena file signature (header) nya telah diubah. Kembalikan header yang benar untuk membuka file ini.', 300, 'flag{g1f_or_j1f}', 'file_challenges/1752062379unopenable(CorruptedFile).gif', 0, 1, 1, 'hard', '2025-07-06 16:30:01', '2025-07-14 06:38:04'),
(28, 7, 1, 'Binwalk', 'Kami yakin ada file lain yang disembunyikan di sini. Coba ekstrak file tersebut untuk melanjutkan.', 100, 'ABCTF{b1nw4lk_is_us3ful}', 'file_challenges/1752056628_PurpleThing (Binwalk).jpeg', 0, 3, 13, 'easy', '2025-07-09 10:23:48', '2025-07-28 14:16:38'),
(29, 7, 1, 'Forensics 101', 'Aku yakin flag-nya ada di suatu tempat di dalam file ini. Maukah kamu membantuku mencarinya?', 100, 'flag{wow!_data_is_cool}', 'file_challenges/1752057602_95f6edfb66ef42d774a5a34581f19052 (Forensics 101).jpg', 0, 4, 2, 'easy', '2025-07-09 10:40:02', '2025-08-04 03:47:21'),
(30, 7, 1, 'Taking LS', 'Silakan periksa file zip ini. Aku yakin kamu hanya akan \'Take the Ls\' dan flag-nya tidak akan pernah ketemu.', 100, 'ABCTF{T3Rm1n4l_is_C00l}', 'file_challenges/1752058181_The Flag (Taking LS).zip', 0, 1, 0, 'easy', '2025-07-09 10:49:41', '2025-07-13 13:01:17'),
(31, 7, 1, 'WOW.... So Meta', 'Target kita meninggalkan sebuah foto. Temukan informasi tersembunyi di dalam data foto ini untuk melacaknya.', 100, 'flag{EEe_x_I_FFf}', 'file_challenges/1752058578_3UWLBAUCb9Z2 (WOW.... So Meta).jpg', 0, 1, 0, 'easy', '2025-07-09 10:56:18', '2025-07-12 19:00:19'),
(32, 7, 1, 'Milk\'s Best Friend', 'There\'s nothing I love more than oreos, lions, and winning.\r\nHave Fun :)\r\n\r\nPetunjuk:\r\n- Kue di dunia web?\r\n- Raja hutan versi sistem operasi.\r\n- Slogan viral seorang aktor di tahun 2011.', 200, 'flag{eat_more_oreos}', 'file_challenges/1752059157_oreo (Milk\'s Best Friend).jpg', 0, 1, 1, 'medium', '2025-07-09 11:05:57', '2025-07-14 06:36:56'),
(33, 7, 1, 'Up For A Little Challenge?', 'Kamu sudah tahu apa yang harus dilakukan...', 196, 'flag{hack_complete}', 'file_challenges/1752059581_Begin Hack (Up For A Little Challenge).jpg', 0, NULL, 0, 'medium', '2025-07-09 11:13:01', '2025-08-03 17:15:09'),
(34, 7, 1, 'Seeing is believing', 'Astronot, Johnny, putus kontak setelah perangkat komunikasinya terbakar diorbit. Satu-satunya yang kami terima darinya adalah sebuah file audio aneh yang terdengar seperti suara bising (noise).\r\nKami yakin ada pesan tersembunyi di dalam sinyal audio ini.', 285, 'the_flag_is{A_sP3c7r0grAm?!}', 'file_challenges/1752060187_message (Seeing is believing).zip', 0, NULL, 0, 'hard', '2025-07-09 11:23:07', '2025-08-03 17:15:19'),
(35, 7, 1, 'Music To My Ears', 'Ditemukan sebuah file audio yang datanya korup sehingga tidak dapat diputar dengan benar. Misi Anda adalah merekonstruksi file audio ini untuk mengekstrak flag yang diucapkan di dalamnya.', 298, 'flag{1_c4n_f1x_it}', 'file_challenges/1752061642_hereisyourflag (Music To My Ears).m4a', 0, NULL, 0, 'hard', '2025-07-09 11:47:22', '2025-08-03 17:15:32'),
(36, 5, 1, 'Character Encoding', 'Teks ini dienkode menggunakan standar Amerika yang populer. Bisakah kamu mengubahnya kembali dari format Heksadesimal ke teks biasa?\r\n41 42 43 54 46 7B 34 35 43 31 31 5F 31 35 5F 55 35 33 46 55 4C 7D', 100, 'ABCTF{45C11_15_U53FUL}', NULL, 0, 10, 0, 'easy', '2025-07-09 13:48:08', '2025-07-25 02:58:52'),
(37, 5, 1, 'Base 2 2 the 6', 'Ada banyak sekali cara untuk melakukan enkode dan dekode informasi saat ini... Salah satunya pasti akan berhasil!\r\nQ1RGe0ZsYWdneVdhZ2d5UmFnZ3l9', 100, 'CTF{FlaggyWaggyRaggy}', NULL, 0, 6, 4, 'easy', '2025-07-09 13:52:52', '2025-07-15 06:52:54'),
(38, 5, 1, 'Morse Code', '..-. .-.. .- --. ... .- -- ..- . .-.. -- --- .-. ... . .. ... -.-. --- --- .-.. -... -.-- - .... . .-- .- -.-- .. .-.. .. -.- . -.-. .... . . ...', 100, 'flagsamuelmorseiscoolbythewayilikechees', NULL, 0, 10, 42, 'easy', '2025-07-09 13:57:58', '2025-07-28 14:41:18'),
(39, 5, 1, 'Reverse Polarity', 'Data flag ini berhasil diselamatkan dari hard drive yang rusak. Awalnya dalam format biner, tapi setelah diubah menjadi teks, sepertinya huruf-hurufnya bergeser. Bisakah kamu memperbaikinya?\r\n0100001101010100010001100111101101000010011010010111010001011111\r\n0100011001101100011010010111000001110000011010010110111001111101', 100, 'CTF{Bit_Flippin}', NULL, 0, 7, 14, 'easy', '2025-07-09 14:10:47', '2025-07-15 14:35:32'),
(40, 5, 1, 'Substitution Cipher', 'Seseorang memberiku file ini, tapi aku sama sekali tidak tahu apa isinya! Bisakah kamu mencari tahu untukku?', 200, 'IFONLYMODERNCRYPTOWASLIKETHIS', 'file_challenges/1752070603_Substitution (Substitution Cipher).txt', 0, NULL, 5, 'medium', '2025-07-09 14:16:43', '2025-07-09 14:16:43'),
(41, 5, 1, 'RSA Noob', 'Seorang narapidana meninggalkan pesan rahasia menggunakan serangkaian angka. Petunjuknya adalah sandi ini sering digunakan untuk berkomunikasi dengan mengetuk dinding. Pecahkan pesannya!', 200, 'abctf{b3tter_up_y0ur_e}', 'file_challenges/1752070854_rsanoob (1) (RSA Noob).txt', 0, NULL, 1, 'medium', '2025-07-09 14:20:54', '2025-07-09 14:20:54'),
(42, 5, 1, '5x5 Crypto', 'Pecahkan kode berikut menggunakan sistem sandi Kotak Polybius 5x5.\r\n\r\n1-3,4-4,2-1,{,4-4,2-3,4-5,3-2,1-2,4-3,_,4-5,3-5,}\r\n\r\nAturan:\r\n- Grid diisi alfabet A-Z, tanpa huruf K.\r\n- Format koordinat adalah Baris-Kolom.\r\n- Hasil dalam huruf kapital.', 200, 'CTF{THUMBS_UP}', NULL, 0, 2, 5, 'medium', '2025-07-09 14:27:39', '2025-07-13 13:51:12'),
(43, 5, 1, 'So many 64s', 'Flash drive-ku dicuri, dan saat kembali, file flag di dalamnya telah diubah menjadi teks yang tidak bisa dibaca. Sepertinya ini dienkripsi. Bantu aku mendekripsinya!', 276, 'ABCTF{pr3tty_b4s1c_r1ght?}', 'file_challenges/1752071532_flag (So many 64s).txt', 0, NULL, 0, 'hard', '2025-07-09 14:32:12', '2025-08-03 17:16:24'),
(44, 5, 1, 'Encryption Master', 'Ini adalah tantangan kriptografi tingkat lanjut. File ini berisi pesan yang telah dienkripsi menggunakan algoritma yang kuat. Temukan cara untuk mendekripsinya dan dapatkan flag-nya.', 300, 'CTF{I_AM_PROUD_OF_YOU}', 'file_challenges/1752071752_Here ya go! (Encryption Master).txt', 0, NULL, 4, 'hard', '2025-07-09 14:35:52', '2025-07-09 14:35:52'),
(45, 5, 1, 'Symbolic Decimals', 'Tahukah kamu bahwa kita bisa menyembunyikan pesan dengan simbol? Sebagai contoh, substitusi !@#$%^&*( bisa mewakili 123456789!\r\nSekarang, coba pecahkan kode ini. Tapi ingat, ini tidak semudah yang kamu kira.\r\n^&,*$,&),!@#,*#,!!^,(&,!!$,(%,$^,(%,*&,(&,!!$,!!%,(%,$^,(%,&),!!!,!!$,(%,$^,(%,&^,!)%,!)@,!)!,!@%', 300, 'CTF{Star_._Wars_._For_._Life}', NULL, 0, 1, 12, 'hard', '2025-07-09 14:42:36', '2025-07-13 03:56:03'),
(46, 6, 1, 'Lost In The Binary', 'Aku kehilangan sebuah flag di dalam file biner ini. Tolong bantu aku menemukannya.\r\nTapi hati-hati, program ini dilengkapi dengan teknik anti-debugging. Jika kamu terdeteksi saat menganalisisnya, kamu mungkin akan diarahkan ke flag yang palsu. Jangan sampai terkecoh!\r\nFormat flag: FLAG-(str)', 276, 'FLAG-21a84f2c7c7fd432edf1686215db05ea', 'file_challenges/1752075509_lost_in_bin (Lost In The Binary)', 0, NULL, 0, 'hard', '2025-07-09 15:38:29', '2025-08-03 17:18:39'),
(47, 6, 1, 'The Super Secure Service', 'Teman saya mengirim tautan ke layanan pengecekan MAC ini. Saya tidak tahu cara kerjanya, tapi layanannya mengklaim bahwa sistemnya aman. Bisakah kamu mencari tahu \'kata sandi\' (kunci rahasia) yang digunakan untuk menandatangani pesan default yang mereka sediakan?\r\nhttps://thekidofarcrania.github.io/MACObs/index.html', 284, 'flag{7631_pR0_0BfuSc4t1on_a3Bn9cQWv}', NULL, 0, NULL, 0, 'hard', '2025-07-09 15:46:45', '2025-08-03 17:18:51'),
(48, 6, 1, 'PIN', 'Bisakah kamu memecahkan PIN saya? Aku yakin kamu tidak akan bisa. Ini filenya.', 197, '333333', 'file_challenges/1752076999_rev1 (PIN)', 0, NULL, 0, 'medium', '2025-07-09 16:03:19', '2025-08-03 17:19:01'),
(49, 6, 1, 'RE_verseDIS', 'Cari ada sebuah kata sandi yang tersembunyi dengan rapi di dalam file ini.', 186, 'AbCTF{r3vers1ng_dud3}', 'file_challenges/1752077301_problem (RE_verseDIS)', 0, NULL, 0, 'medium', '2025-07-09 16:08:21', '2025-08-03 17:19:11'),
(50, 6, 1, 'Bite-code', 'Lakukan dekompilasi pada file bytecode ini. Analisis fungsi checkNum untuk menemukan input integer 32-bit yang akan membuatnya mengembalikan nilai \'true\'. Angka tersebut adalah flag-nya.', 175, '-1352854872', 'file_challenges/1752077631_bitecode (Bite-code).txt', 0, NULL, 0, 'medium', '2025-07-09 16:13:51', '2025-08-03 17:19:20'),
(51, 6, 1, 'Jumper', 'Saya memiliki kode assembly sederhana ini dan butuh bantuanmu. Pada instruksi di alamat 0x80484e2, saya ingin tahu ke mana instruksi call tersebut akan melompat (yaitu, alamat tujuannya) jika pengguna memberikan input \'jump\'.\r\nTulis jawabanmu dalam format heksadesimal yang diawali dengan \'0x\', tanpa angka nol di depan (Contoh: 0x1234). Semoga berhasil!', 200, '0x6D7592', 'file_challenges/1752078472_jump (Jumper).asm', 0, 1, 0, 'medium', '2025-07-09 16:27:52', '2025-08-03 17:19:44'),
(52, 9, 1, 'Cryptoversing', 'Manajerku mengirimiku sebuah file bernama xor.bin. Dia ingin aku memecahkan file ini untuk mendapatkan flag-nya. Nama filenya sepertinya adalah sebuah petunjuk besar.', 300, 'xOr_mUsT_B3_1mp0rt4nT', 'file_challenges/1752079217_xor (Cryptoversing).bin', 0, 1, 0, 'hard', '2025-07-09 16:40:17', '2025-07-17 04:38:47'),
(53, 9, 1, 'Favorite Color', 'Apa warna favoritmu? Aku ingin tahu. Coba beri tahu aku dengan menjalankan perintah ini di terminalmu!\r\nssh color@104.131.79.111 -p 1001\r\n(Kata sandi: guest)', 200, 'flag{c0lor_0f_0verf1ow}', NULL, 0, 1, 0, 'medium', '2025-07-09 17:21:44', '2025-07-28 17:16:53'),
(54, 9, 1, 'Blackbox', 'Berapa hasil 1 + 1? Sepertinya jawaban yang benar ada di dalam \'kotak hitam\' ini. Jalankan perintah berikut untuk mengetahuinya:\r\nssh blackbox@104.131.79.111 -p 1001\r\n(Kata sandi: guest)', 275, 'the_flag_is{A_sP3c7r0grAm?!}', NULL, 0, NULL, 0, 'hard', '2025-07-09 17:25:19', '2025-08-03 17:20:13'),
(55, 9, 1, 'Jenny', 'Program Java ini tidak sesederhana kelihatannya. Logika validasi utamanya tidak berada di dalam bytecode Java, melainkan dipanggil melalui Java Native Interface (JNI). Lakukan reverse engineering pada komponen native-nya untuk menemukan flag.', 265, 'N0w_1_kn0w_wh0_jen1_1s!11JNI_IS_SO_COOL!', 'file_challenges/1752082252_Jenny (Jenny).class', 0, NULL, 0, 'hard', '2025-07-09 17:30:52', '2025-08-03 17:20:23'),
(56, 10, 1, 'AudioEdit', 'Aku punya situs keren ini untuk mengedit file audio. Coba lihat apakah kamu bisa menemukan celah keamanan dan mengeksploitasinya untuk mendapatkan flag?\r\nhttp://web.ctflearn.com/audioedit/', 295, 'ABCTF{m3t4_inj3cti00n}', NULL, 0, NULL, 0, 'hard', '2025-07-09 17:41:33', '2025-08-03 17:21:35'),
(57, 10, 1, 'Calculat3 M3', 'Aku lupa bagaimana kalkulator ini melakukan perhitungannya, tapi aku punya firasat caranya sangat tidak aman. Coba periksa situs ini.\r\nhttp://web.ctflearn.com/web7/', 300, 'ctf{watch_0ut_f0r_th3_m0ng00s3}', NULL, 0, 2, 0, 'hard', '2025-07-09 17:46:32', '2025-07-13 14:01:57'),
(58, 10, 1, 'Don\'t Bump Your Head(er)', 'Server ini membatasi akses berdasarkan informasi dari pengunjungnya. Temukan cara untuk memanipulasi permintaanmu agar server memberimu akses ke flag.\r\nhttp://165.227.106.113/header.php', 200, 'flag{did_this_m3ss_with_y0ur_h34d}', NULL, 0, 1, 0, 'medium', '2025-07-09 17:49:15', '2025-07-28 17:16:27'),
(59, 10, 1, 'POST Practice', 'Backend untuk otentikasi di situs ini masih berfungsi, tetapi formulir login di halaman depannya telah dirusak dan disembunyikan. Analisis kode sumber halaman untuk merekonstruksi permintaan POST yang valid dan dapatkan akses.\r\nhttp://165.227.106.113/post.php', 200, 'flag{p0st_d4t4_4ll_d4y}', NULL, 0, 1, 0, 'medium', '2025-07-09 17:53:04', '2025-07-28 17:15:49'),
(60, 10, 1, 'Inj3ction Time', 'Aplikasi web ini mengambil data dari database untuk ditampilkan. Sepertinya ada flag yang tersembunyi di suatu tempat di dalam database tersebut. Mungkin perintah UNION bisa membantumu menemukannya?\r\nhttp://web.ctflearn.com/web8/', 300, 'abctf{uni0n_1s_4_gr34t_c0mm4nd}', NULL, 0, 1, 0, 'hard', '2025-07-09 17:58:04', '2025-07-13 14:00:19'),
(61, 10, 1, 'My Blog', 'Hai, aku Noxtal! Aku menyembunyikan sebuah flag di suatu tempat di Cyberworld-ku (alias blog)... kamu mungkin akan menemukan aplikasi yang bagus untuk memorimu. ;)\r\n\r\nLink di sini untuk mengaksesnya, selamat menjelajahi blogku! Cheers!\r\nhttps://www.playandsecure.com/docs/NoxtalsCyberworld.html\r\n\r\nPetunjuk Format Flag: ganti bagian flag{}.', 100, 'flag{n7f_l0c4l_570r463_15n7_53cur3_570r463}', NULL, 0, 2, 1, 'easy', '2025-07-09 18:09:09', '2025-07-15 14:57:10'),
(62, 10, 1, 'Basic Injection', 'Coba lihat apakah kamu bisa membocorkan seluruh isi database menggunakan pengetahuanmu tentang Injeksi SQL.\r\nhttps://web.ctflearn.com/web4/\r\n\r\nJika kamu bingung harus mulai dari mana, kamu bisa melihat referensi dari SQL Injection Lab.\r\nhttps://ctflearn.com/lab/sql-injection-part-1', 90, 'th4t_is_why_you_n33d_to_sanitiz3_inputs', NULL, 0, NULL, 1, 'easy', '2025-07-09 18:12:50', '2025-07-29 12:33:18'),
(63, 6, 1, 'Vault-door-training', 'Sederhananya, untuk membuka \"pintu brankas\" ini, Anda hanya perlu membaca kode sumbernya. Kata sandi tidak disembunyikan sama sekali, melainkan ditulis secara terang-terangan di dalam program. Anda hanya perlu mengetik password123 saat diminta, dan program akan memberikan \"Akses diberikan.\"', 95, 'w4rm1ng_Up_w1tH_jAv4_eec0716b713', 'file_challenges/1753792989_VaultDoorTraining.java', 0, NULL, 0, 'easy', '2025-07-29 12:43:09', '2025-07-29 12:43:09'),
(64, 6, 1, 'Vault-door-1', 'Untuk menemukan kata sandi yang benar, anda tidak perlu menebak. Jadi anda hanya perlu membalik proses pengacakan untuk menemukan kata sandi asli.', 150, 'd35cr4mbl3_tH3_cH4r4cT3r5_f6daf4', 'file_challenges/1753793650_VaultDoor1.java', 0, NULL, 0, 'medium', '2025-07-29 12:54:10', '2025-07-29 12:54:10'),
(65, 9, 1, 'Accumulator', '\"Aku akan memberimu sebuah flag jika kamu bisa menghasilkan angka negatif hanya dengan menjumlahkan angka-angka positif.\"\r\nPerintah koneksi: nc rivit.dev 10009', 97, 'CTFlearn{n3x7_7yp3_0f_0v3rf0w}', 'file_challenges/1753794731_task.tar.gz', 0, 1, 0, 'easy', '2025-07-29 13:12:11', '2025-08-04 03:48:03'),
(66, 9, 1, 'Lazy Game Challenge', '\"Aku menemukan sebuah game yang menarik buatan seseorang bernama \"John_123\". Aku sudah membuat sedikit perbaikan pada gamenya; coba lihat apakah kamu masih bisa meretasnya dan mencuri $1.000.000 dariku!\"\r\n\r\n\"Untuk mendapatkan flag, retas server di: nc thekidofarcrania.com 10001\"', 98, 'CTFlearn{d9029a08c55b936cbc9a30_i_wish_real_betting_games_were_like_this!}', NULL, 0, NULL, 0, 'easy', '2025-07-29 15:11:28', '2025-07-29 15:11:28'),
(67, 9, 1, 'Poor Login', '\"Meretas Heap itu mudah, kan? Ini ada sesuatu untuk dilihat.\"\r\nPerintah koneksi: nc thekidofarcrania.com 13226\r\n\r\n(Catatan: \"Heap pwning\" adalah istilah teknis untuk jenis peretasan tingkat lanjut yang menargetkan cara program mengelola memori.)', 160, 'CTFlearn{I_sh0uldve_done_a_ref_counter!!_:PPPPP}', 'file_challenges/1753802289_login.tar.gz', 0, NULL, 0, 'medium', '2025-07-29 15:18:09', '2025-07-29 15:18:09'),
(68, 9, 1, 'RIP my bof', '\"Oke, jadi kita punya sebuah bof (Buffer Overflow). Bisakah kita membuatnya mengalihkan IP (Instruction Pointer) ke tempat lain?\"\r\n\r\n\"Jika kamu kesulitan, LiveOverflow akan membantumu lagi!\"\r\n\r\nPerintah koneksi: nc thekidofarcrania.com 4902', 88, 'CTFlearn{c0ntr0ling_r1p_1s_n0t_t00_h4rd_abjkdlfa}', 'file_challenges/1753802605_simple-rip.tar.gz', 0, NULL, 0, 'easy', '2025-07-29 15:23:25', '2025-07-29 15:23:25'),
(69, 9, 1, 'Simple bof', '\"Ingin tahu rahasia para peretas? Coba hancurkan buffer ini!\"\r\n\r\n\"Butuh panduan? Tonton saja video dari Mr. LiveOverflow. Dia membuat video-video bagus yang sebaiknya kamu tonton jika belum pernah.\"\r\n\r\nPerintah koneksi: nc thekidofarcrania.com 35235', 66, 'CTFlearn{buffer_0verflows_4re_c00l!}', 'file_challenges/1753802838_bof.c', 0, NULL, 0, 'easy', '2025-07-29 15:27:18', '2025-07-29 15:27:18'),
(70, 5, 1, '3\'s or 16\'s?', '\"Ide utama untuk menemukan flag-nya adalah melakukan Dekripsi Heksadesimal secara berkali-kali.\"', 50, 'CTF{U_Is_Hex_Master}', 'file_challenges/1753803331_3\'s or 16\'s.txt', 0, NULL, 0, 'easy', '2025-07-29 15:35:31', '2025-07-29 15:35:31'),
(71, 5, 1, 'ALEXCTF CR2: Many time secrets', '\"Kali ini Fady belajar dari kesalahan lamanya dan memutuskan untuk menggunakan teknik enkripsi one-time pad. Tapi, dia tidak pernah tahu kenapa orang-orang menyebutnya one-time pad (alas sekali pakai)!\"\r\n\r\n\"Flag akan dimulai dengan ALEXCTF{.\"', 155, 'ALEXCTF{HERE_GOES_THE_KEY}', 'file_challenges/1753803602_msg (4)', 0, NULL, 0, 'medium', '2025-07-29 15:40:02', '2025-07-29 15:40:02'),
(72, 5, 1, 'BruXOR', '\"Ada sebuah teknik yang disebut brute force. Pesannya adalah: q{vpln\'bH_varHuebcrqxetrHOXEj\"\r\n\r\n\"Tidak ada kunci! Cukup brute .. brute .. brute ... (coba paksa)\"', 72, 'flag{y0u_Have_bruteforce_XOR}', NULL, 0, NULL, 0, 'easy', '2025-07-29 15:43:22', '2025-07-29 15:43:22'),
(73, 5, 1, 'CoppeRSA Lattice', '\"Ada banyak sekali bit acak di dalam kunci ini. Pasti aman!\"\r\n\"Aku sangat percaya diri, sampai-sampai aku akan membagikan cuplikan implementasiku:\"', 297, 'CTFlearn{n0t_th4t_s3cur3_4ft3r_4ll}', 'file_challenges/1753804152_CoppeRSA Lattice.txt', 0, NULL, 0, 'hard', '2025-07-29 15:49:12', '2025-07-29 15:49:12'),
(74, 5, 1, 'Defying Hell', '\"Alice telah berbagi pesan rahasia terenkripsi dengan Bob. Aku sangat ingin tahu apa isi pesan itu...\"\r\n\r\n\"Aku menghubungi teman baikku Eve, seorang penguping yang terkenal. Dia mengirimiku angka-angka yang dia temukan di awal percakapan mereka. Kelihatannya, ini seperti pertukaran kunci. Jika kita bisa menemukan kuncinya, kita akan bisa mendekripsi setiap pesan yang mereka enkripsi dengannya!\"\r\n\r\n\"Bantu aku menemukan kedua kunci privat. Untuk mengirimkan flag, dekripsi keduanya dengan benar dan bungkus dalam format CTFlearn{<Alice>_<Bob>}.\"\r\n\r\n\"Petunjuk: judul tantangan ini adalah sebuah plesetan (pun)... Aku tidak bisa memberitahumu lebih banyak ;)\"', 272, 'CTFlearn{H3ll0_Fr13nd}', 'file_challenges/1753804715_data.txt', 0, NULL, 0, 'hard', '2025-07-29 15:58:35', '2025-07-29 15:58:35'),
(75, 5, 1, 'Hextroadinary', 'Lakukan sesuatu pada nilai-nilai hex di bawah ini untuk menghasilkan sebuah kode rahasia. Jawabanmu harus dimulai dengan 0x.\r\n0xc4115 0x4cf8', 78, '0xc0ded', NULL, 0, NULL, 0, 'easy', '2025-07-29 16:07:42', '2025-07-29 16:07:42'),
(76, 5, 1, 'HyperStream Test #2', 'I love the smell of bacon in the morning! ABAAAABABAABBABBAABBAABAAAAAABAAAAAAAABAABBABABBAAAAABBABBABABBAABAABABABBAABBABBAABB', 60, 'ILOUEBACONDONTYOU', NULL, 0, NULL, 0, 'easy', '2025-07-29 16:13:13', '2025-07-29 16:13:13'),
(77, 5, 1, 'Image Editing', '\"Aku mengirim beberapa gambar ke temanku, untuk diedit. Masalahnya adalah dia hanya mengirim kembali 1 gambar! Bisakah kamu membantuku mencari tahu apa yang terjadi dengan gambar yang lain? Juga, entah kenapa, gambar yang dikembalikan memiliki rona kemerahan.\"', 277, 'CTFlearn{1_kn3W_tH3_r3D_w4s_0ff}', 'file_challenges/1753805809_final.png', 0, NULL, 0, 'hard', '2025-07-29 16:16:49', '2025-07-29 16:16:49'),
(78, 5, 1, 'Modern Gaius Julius Caesar', '\"Salah satu sandi termudah dan paling awal yang diketahui, tetapi dengan sentuhan abad ke-21! Zaman sekarang tidak ada yang pakai Alfabet, kan? Kenapa harus pakai itu jika kamu punya keyboard?\"\r\n\r\nPesan terenkripsi: BUH\'tdy,|Bim5y~Bdt76yQ', 63, 'CTFlearn{Cyb3r_Cae54r}', NULL, 0, NULL, 0, 'easy', '2025-07-29 16:22:28', '2025-07-29 16:22:28'),
(79, 5, 1, 'MD5', 'bafa3de6dac066cebe8c0e5670d98935', 55, 'CTF{MD5_is_Nasty}', NULL, 0, NULL, 0, 'easy', '2025-07-29 16:24:51', '2025-07-29 16:24:51'),
(80, 5, 1, 'RSA Beginner', '\"Aku menemukan ini tertulis di secarik kertas. Bisakah kamu memahaminya?\"', 150, 'abctf{rs4_is_aw3s0m3}', 'file_challenges/1753806459_rsa (1).txt', 0, NULL, 0, 'medium', '2025-07-29 16:27:39', '2025-07-29 16:27:39'),
(81, 5, 1, 'Skynet Is (Almost) Taking Over', '\"Skynet menggunakan daftar bilangan prima yang sangat kecil untuk tujuan enkripsi gaya RSA. Faktanya, ukuran daftar mereka hanyalah sebesar bilangan prima ganjil terkecil. Salah satu robot mengirim sebuah pesan ke tiga robot lainnya. Mereka adalah robot futuristik dengan kemampuan komputasi kuantum sehingga mereka tidak masalah dengan faktorisasi prima angka-angka raksasa. Tapi kamu tidak bisa melakukan itu. Cari tahu pesan apa yang dikirim robot itu ke teman-temannya. Flag ada dalam format flag{}.\"', 296, 'flag{will_he_be_back}', 'file_challenges/1753806783_Skynet.txt', 0, NULL, 0, 'hard', '2025-07-29 16:33:03', '2025-07-29 16:33:03'),
(82, 5, 1, 'Suspecious message', 'Decrypt: \"MQDzqdor{Ix4Oa41W_1F_B00h_m1YlqPpPP}\" dan gambar.', 53, 'CTFlearn{Pl4Yf41R_1S_C00l_c1PheRrRR}', 'file_challenges/1753807090_photo.png', 0, NULL, 0, 'easy', '2025-07-29 16:38:10', '2025-07-29 16:38:10'),
(83, 5, 1, 'The Simpsons', '\"Kau tahu, aku sedang berpikir... bukankah The Simpsons akan menggunakan sistem oktal sebagai sistem bilangan mereka? Mereka punya 8 jari... Oh, ya! Soalnya! Ummm, ada yang aneh dengan gambar ini...\"', 280, 'wearenumberone', 'file_challenges/1753807259_ItsKrumpingTime.jpg', 0, NULL, 0, 'hard', '2025-07-29 16:40:59', '2025-07-29 16:40:59'),
(84, 5, 1, 'Tone dialing', '\"Pada jam 1 siang, aku menelepon pamanku yang berumur 64 tahun pada 10 bulan yang lalu, tapi hanya itu yang kudengar. Kemudian, aku mulai berpikir tentang jam 24 jam.\"\r\n\r\n\"Aku harap kamu akan membantuku memecahkan masalah ini.\"', 54, 'CTFlean{CRYPTOGRAPHY}', 'file_challenges/1753807514_you_know_what_to_do.wav', 0, NULL, 0, 'easy', '2025-07-29 16:45:14', '2025-07-29 16:45:14'),
(85, 5, 1, 'Vigenere Cipher', '\"Sandi Vigenère adalah metode untuk mengenkripsi teks alfabet dengan menggunakan serangkaian sandi Caesar yang saling terkait berdasarkan huruf-huruf dari sebuah kata kunci.\"\r\n\r\n\"Aku tidak yakin apa artinya ini, tapi ini tertinggal begitu saja: blorpy\"\r\ngwox{RgqssihYspOntqpxs}', 32, 'flag{CiphersAreAwesome}', NULL, 0, NULL, 0, 'easy', '2025-07-29 16:49:59', '2025-07-29 16:49:59'),
(86, 5, 1, 'Zippy.zip', '\"Aku membagi flag-nya menjadi beberapa bagian dan mengemasnya menggunakan ZIP dengan kata sandi yang sangat sangat KUAT. Aku yakin kamu tidak akan bisa mendapatkan flag-nya kembali!\"', 160, 'CTFlearn{s0m3t1m35_u$1ng_h4rd_p4s5w0rd_i5_n0t_3n0ugh}', 'file_challenges/1753807994_flag_parts.zip', 0, NULL, 0, 'medium', '2025-07-29 16:53:14', '2025-07-29 16:53:14'),
(87, 5, 1, 'otpyrC', 'Reverse string\r\nd733432373937303734373666343730373937323733343b7644534', 36, 'CryptotpyrC', NULL, 0, NULL, 0, 'easy', '2025-07-29 16:55:29', '2025-07-29 16:55:29'),
(88, 7, 1, 'A CAPture of a Flag', 'Base 64 decode: \r\nZmxhZ3tBRmxhZ0luUENBUH0=', 37, 'flag{AFlagInPCAP}', NULL, 0, NULL, 0, 'easy', '2025-07-29 17:14:43', '2025-07-29 17:14:43'),
(89, 7, 1, 'Blank Page', '\"Aku baru saja lulus dari Sekolah Agen Super. Ini hari pertamaku sebagai mata-mata. Sang Master-Mind mengirimiku pesan rahasia, tapi aku tidak ingat cara membacanya. Tolong!\"', 31, 'CTFlearn{If_y0u_r3/\\d_thi5_you_pa553d}', 'file_challenges/1753809745_TheMessage.txt', 0, NULL, 0, 'easy', '2025-07-29 17:22:25', '2025-07-29 17:22:25'),
(90, 7, 1, 'Bobby Toe\'s iPad', '\"Ini foto temanku, Bobby Toe. Meskipun dia senang memberimu iPad-nya, dia tidak begitu rela memberimu flag-nya. Bisakah kamu mendapatkannya darinya?\"', 287, 'you_thinkyougotskillshuh', 'file_challenges/1753809964_bobbytoesipad.png', 0, NULL, 0, 'hard', '2025-07-29 17:26:04', '2025-07-29 17:26:04'),
(91, 7, 1, 'Brute Force is Fun!', '\"Kamu akan memerlukan Brute Force untuk menyelesaikan ini. Mengetahui Python juga akan membantu. Oh! Dan tentu saja enkripsi Base64! Temukan flag-nya!\"\r\n\r\nHash: e82a4b4a0386d5232d52337f36d2ab73', 244, 'FLAG{may_the_brute_force_be_with_you}', 'file_challenges/1753810170_legotroopers.jpg', 0, NULL, 0, 'hard', '2025-07-29 17:29:30', '2025-07-29 17:29:30'),
(92, 7, 1, 'Chalkboard', '\"Pecahkan persamaan-persamaan yang tersemat di dalam file JPEG untuk menemukan flag-nya. Selesaikan masalah ini sebelum menyelesaikan tantangan \'Scope\'-ku yang bernilai 100 poin.', 41, 'CTFlearn{I_Like_Math_2_5}', 'file_challenges/1753810464_math.jpg', 0, NULL, 0, 'easy', '2025-07-29 17:34:24', '2025-07-29 17:34:24'),
(93, 7, 1, 'Digital Camouflage', '\"Kita perlu mendapatkan akses ke beberapa router. Mari kita coba lihat apakah kita bisa menemukan kata sandi di dalam data jaringan yang berhasil direkam:\"\r\n\r\nPetunjuk 1: Sepertinya seseorang telah login dengan kata sandi mereka sebelumnya. Di manakah data login biasanya berada di dalam sebuah rekaman jaringan?\r\nPetunjuk 2: Jika kamu merasa sudah menemukan flag-nya tetapi tidak berhasil, pertimbangkan bahwa datanya mungkin terenkripsi.', 164, 'PApdsjRTae', 'file_challenges/1753810632_data.pcap', 0, NULL, 0, 'medium', '2025-07-29 17:37:12', '2025-07-29 17:37:12'),
(94, 7, 1, 'Dumpster', 'Aku menemukan sebuah flag, tetapi terenkripsi! Sistem kami mendeteksi bahwa seseorang telah berhasil mendekripsi flag ini, dan kami diam-diam mengambil heap dump dari program (dalam bahasa Java) yang digunakannya. Bisakah kamu memulihkan flag itu? Berikut adalah kode sumber program Java dan heap dump-nya:', 166, 'stCTF{h34p_6ump5_r_c00l!11!!}', 'file_challenges/1754235661_dumpster.zip', 0, NULL, 0, 'medium', '2025-08-03 15:41:01', '2025-08-03 15:41:01'),
(95, 7, 1, 'Exif', 'Andai saja kata sandinya ada di dalam gambar ini? Kamu benar-benar bisa menemukannya dengan exif.', 46, 'flag{3l1t3_3x1f_4uth0r1ty_dud3br0}', 'file_challenges/1754237249_Computer-Password-Security-Hacker - Copy.jpg', 0, NULL, 0, 'easy', '2025-08-03 16:07:29', '2025-08-03 16:07:29'),
(96, 7, 1, 'GandalfTheWise', 'Ekstrak flag dari file Gandalf.jpg. Kamu mungkin perlu menulis sebuah skrip singkat untuk menyelesaikannya.', 84, 'CTFlearn{Gandalf.BilboBaggins}', 'file_challenges/1754237744_Gandalf.jpg', 0, NULL, 0, 'easy', '2025-08-03 16:15:44', '2025-08-03 16:15:44'),
(97, 7, 1, 'Git Is Good', 'Flag-nya dulu ada di sana. Tapi kemudian aku menyensornya. Semoga berhasil.', 77, 'flag{protect_your_git}', 'file_challenges/1754237949_gitIsGood.zip', 0, NULL, 0, 'easy', '2025-08-03 16:19:09', '2025-08-03 16:19:09'),
(98, 7, 1, 'HailCaesar!', 'Kamu mungkin perlu menulis beberapa baris kode Python untuk menyelesaikan tantangan ini. Mungkin ada enkripsi yang terlibat. Semoga berhasil!', 154, 'CTFlearn{Maximus.Decimus.Meridius}', 'file_challenges/1754238573_HailCaesar.jpg', 0, NULL, 0, 'medium', '2025-08-03 16:29:33', '2025-08-03 16:29:33'),
(99, 7, 1, 'I\'m a dump', 'Kata kuncinya adalah hexadecimal, dan menghapus H.E.H.U.H.E. yang tidak berguna dari flag. Flag ada dalam format CTFlearn{*}', 50, 'CTFlearn{fl4ggyfl4g}', 'file_challenges/1754238720_file', 0, NULL, 0, 'easy', '2025-08-03 16:32:00', '2025-08-03 16:32:00'),
(100, 7, 1, 'Jakarta', 'Tantangan ini menggabungkan forensik, kripto, dan pemrograman. Sebuah kunci RSA 4096-bit digunakan untuk mengenkripsi flag, dan baik kunci terenkripsi maupun flag terenkripsi disembunyikan di dalam file JPEG. Skrip Python juga disediakan untuk membantu mendekripsi kunci RSA yang telah di-XOR dengan byte dari file JPEG. Skrip Python yang sama ini dapat digunakan sebagai bagian dari penyelesaian tantangan \'Scope\'-ku yang bernilai 100 poin. Semoga berhasil! Kamu mungkin ingin menyelesaikan tantangan \'MountainMan\'-ku terlebih dahulu jika mengalami kesulitan menemukan kunci dan flag yang tersembunyi di dalam JPEG.', 165, 'CTFlearn{Jakarta_Ind0nes1a}', 'file_challenges/1754238852_Jakarta.jpg', 0, NULL, 0, 'medium', '2025-08-03 16:34:12', '2025-08-03 16:34:12'),
(101, 7, 1, 'Minions', 'Hei! Para Minion telah mencuri flag-ku, mengenkodenya beberapa kali dengan satu sandi yang sama, lalu menyembunyikannya di suatu tempat di sini:\r\n\r\n\"Bisakah kamu membantuku?\"\r\n\r\nTIPS: Dekode flag-nya sampai kamu mendapatkan sebuah kalimat yang bisa dibaca.', 45, 'CTF{M1NI0NS_ARE_C00L}', 'file_challenges/1754239065_Hey_You.png', 0, 1, 0, 'easy', '2025-08-03 16:37:45', '2025-08-04 03:49:02'),
(102, 7, 1, 'MountainMan', 'Jangan tertipu oleh dua penanda 0xffd9. xor adalah temanmu.', 150, 'CTFlearn{ubuntu_r0ck5}4.', 'file_challenges/1754239424_MountainMan.jpg', 0, NULL, 0, 'medium', '2025-08-03 16:43:44', '2025-08-03 16:43:44'),
(103, 7, 1, 'Mr.Bin', 'Mr. Bin ada di sini untuk membantumu, bisakah kamu menemukan flag-nya?', 154, 'CTFlearn{y0u_n4il3d_it}', 'file_challenges/1754239583_image.jpg', 0, NULL, 0, 'medium', '2025-08-03 16:46:23', '2025-08-03 16:46:23'),
(104, 7, 1, 'Naughty Cat', 'Sepertinya kucingku menyembunyikan sesuatu...', 175, 'f0r3n51cs_ma5t3r', 'file_challenges/1754239763_cut3_c4t.png', 0, NULL, 0, 'medium', '2025-08-03 16:49:23', '2025-08-03 16:49:23'),
(105, 7, 1, 'PDF by fdpumyp', 'Hai, seperti yang kita bicarakan saat istirahat, ini ada file untukmu dan tolong periksa apakah ada yang salah dengannya. Hanya ini satu-satunya hal aneh yang kami temukan pada tersangka ini, kuharap akan ada kata sandi untuk hard drive eksternalnya.\r\n\r\n\"Sampai jumpa.\"', 52, 'CTFlearn{)_1l0w3y0Um00my123}', 'file_challenges/1754240267_dontopen.pdf', 0, NULL, 0, 'easy', '2025-08-03 16:57:47', '2025-08-03 16:57:47'),
(106, 10, 1, 'Gobustme', 'Beberapa hantu membuat situs ini, sedikit menyeramkan tapi ada banyak hal tersembunyi di sekitarnya.\r\nSitus: gobustme.ctflearn.com', 38, 'CTFlearn{gh0sbu5t3rs_4ever}', NULL, 0, NULL, 0, 'easy', '2025-08-03 17:52:50', '2025-08-03 17:52:50'),
(107, 10, 1, 'Grid It!', 'Bisakah kamu melewati langkah-langkah keamanan di situs ini dan menemukan flag-nya? Aku ragu kamu bisa.\r\nSitus: http://web.ctflearn.com/grid', 261, 'ctflearn{obj3ct_inj3ct1on}', NULL, 0, NULL, 0, 'hard', '2025-08-03 17:59:23', '2025-08-03 17:59:23'),
(108, 6, 1, 'Every Bit Counts', 'Rekan kerjaku adalah seorang pengembang C senior dan dia punya pengalaman buruk dalam tugas kerjanya. Dia mengembangkan aplikasi untuk sebuah sistem operasi real-time embedded bernama \"Buggy OS™\". Dia harus mengimplementasikan solusi alternatif untuk menghindari penggunaan pustaka standar C dalam beberapa kasus. Contohnya, memcmp tidak boleh digunakan untuk menguji argumen baris perintah karena alasan yang tidak jelas yang mengakibatkan beberapa bit tidak diperiksa. Sebagai gantinya, dia mengimplementasikan fungsinya sendiri untuk memeriksa setiap bit dari baris perintah dan itu bekerja dengan baik.\r\n\r\nUntuk menunjukkan betapa menyakitkannya hal itu, dia menunjukkan salah satu aplikasinya yang mengimplementasikan fungsi barunya, tetapi dia lupa parameter baris perintah yang didukung.', 286, 'CTFlearn{w0w_you_f0und_My_Fl@g_y0u_Ar3_so_much_n1c3}', 'file_challenges/1754244954_every_bit_counts', 0, NULL, 0, 'hard', '2025-08-03 18:15:54', '2025-08-03 18:15:54'),
(109, 6, 1, 'Finish The Flag', 'Aku menerima sebuah surat aneh melalui pos, ketika aku membuka dokumen di dalamnya, aku menemukan barcode matriks ini. Bisakah kamu mencari tahu apa isinya?', 56, 'CTFlearn{QR_v30}', 'file_challenges/1754245095_letter.zip', 0, NULL, 0, 'easy', '2025-08-03 18:18:15', '2025-08-03 18:18:15'),
(110, 6, 1, 'PyDis', 'Kamu suka python kan, tapi apakah kamu suka python jenis dis.\r\nIni akan membantu: https://docs.python.org/3/library/dis.html', 143, 'CTFlearn{Python_Reversing_Is_Pretty_Easy}', 'file_challenges/1754245401_dis.txt', 0, NULL, 0, 'medium', '2025-08-03 18:23:21', '2025-08-03 18:23:21'),
(111, 6, 1, 'Ramada', 'Ini adalah Tantangan Reversing untuk pemula. Ini dibuat dengan tingkat optimasi diatur ke 0 agar kode assembler-nya lebih mudah dibaca. Jika kamu baru dalam dunia reversing, harap diingat bahwa untuk menyelesaikan tantangan Reversing, kamu mungkin perlu tahu sedikit tentang C/C++, Assembler, dan juga punya pengalaman dengan gdb (GNU debugger). Dan mungkin Ghidra. Jadi tantangan ini adalah tempat yang bagus untuk memulai Reversing, tapi sayangnya ini hanya bernilai 10 poin karena lebih mudah daripada tantangan reversing lainnya. Ini mungkin membutuhkan lebih banyak keterampilan daripada menyelesaikan masalah Forensik 10 poin seperti RubberDuck. Jika kamu menyelesaikan tantangan ini, kamu bisa menggunakan flag-nya untuk mendekripsi kode sumber dan melihat bagaimana tantangan ini dibuat.', 60, 'CTFlearn{+Lip1zzaner_Stalli0ns}', 'file_challenges/1754245721_Ramada.zip', 0, NULL, 0, 'easy', '2025-08-03 18:28:41', '2025-08-03 18:28:41'),
(112, 6, 1, 'Rangoon', 'Ini adalah yang ketiga dari seri Tantangan Reversing untuk pemula; Reyjkavik, Riyadh, dan Rangoon. Ini dirancang untuk orang-orang yang baru dalam dunia Reversing. Sedikit pengetahuan tentang gdb, C, dan Assembler seharusnya sudah cukup untuk menyelesaikan tantangan ini. Semoga berhasil!\"\r\n\r\n\"Perhatikan bahwa setelah kamu menyelesaikan tantangan ini, kamu bisa menggunakan flag-nya untuk mendekripsi file sumber yang digunakan untuk membuat tantangan jika kamu tertarik melihat program C aslinya.\"\r\n\r\n\"Kanal LiveOverflow di YouTube memiliki beberapa tutorial hebat tentang reversing, video ini memiliki hampir semua yang kamu butuhkan untuk menyelesaikan tantangan ini: https://www.youtube.com/watch?v=VroEiMOJPm8', 47, 'CTFlearn{Princess_Maha_Devi}', 'file_challenges/1754245868_Rangoon.zip', 0, NULL, 0, 'easy', '2025-08-03 18:31:08', '2025-08-03 18:31:08'),
(113, 6, 1, 'Raspberry', 'Tantangan ini dibuat khusus untuk orang-orang yang baru dalam dunia reversing dan pemrograman bahasa assembly. Kamu bisa menyelesaikannya terlebih dahulu menggunakan Ghidra atau IDA jika kamu hanya ingin mendapatkan flag-nya dan menyelesaikan tantangan.\r\n\r\nJika kamu ingin mulai belajar pemrograman bahasa assembly untuk membangun keterampilan yang dibutuhkan untuk menyelesaikan beberapa tantangan reversing yang lebih sulit, maka jalankan programnya langkah demi langkah menggunakan debugger dan periksa register untuk melihat bagaimana setiap huruf dalam flag ditentukan benar atau salah.\r\n\r\nTantangan ini memberi orang yang baru dalam pemrograman bahasa assembly kesempatan untuk mempelajari instruksi mov, xor, cmp, jmp, call, add, sub, mul, div, dan shl ketika beroperasi pada satu byte (untuk sebagian besar huruf dalam flag).', 40, 'CTFlearn{+Fruit123}', 'file_challenges/1754245989_Raspberry.zip', 0, NULL, 0, 'easy', '2025-08-03 18:33:09', '2025-08-03 18:33:09'),
(114, 6, 1, 'Reverse Me', 'Sebuah tantangan rekayasa balik yang sederhana.', 185, 'CTFLearn{reversing_is_fun}', 'file_challenges/1754246270_reverseme', 0, NULL, 0, 'medium', '2025-08-03 18:37:50', '2025-08-03 18:37:50'),
(115, 6, 1, 'Reykjavik', 'Tantangan Reversing untuk pemula yang bagus - langsung masuk ke gdb dan mulailah mencari flag!', 54, 'CTFlearn{Eye_L0ve_Iceland_U}', 'file_challenges/1754246400_Reykjavik.zip', 0, NULL, 0, 'easy', '2025-08-03 18:40:00', '2025-08-03 18:40:00'),
(116, 5, 1, 'Caesar\'s Shift', 'Kaisar Romawi suka mengirim pesan rahasia. Dia menggeser setiap huruf sebanyak 3 langkah ke depan dalam alfabet. Pecahkan pesannya!\r\nIODF{FODDOH_LDP_LV_IXQ}', 20, 'FLAG{MIDDLE_CAP_IS_FUN}', NULL, 0, NULL, 0, 'easy', '2025-08-03 18:48:57', '2025-08-03 18:48:57'),
(117, 5, 1, 'Base Knowledge', 'Terkadang, data hanya disandikan, bukan dienkripsi. Temukan teks asli dari string Base64 ini.\r\nRkxBR3tCQTNFRTRfSVMfTk9UX0VOQ1JZUFRJT059', 40, 'FLAG{BA5E64_IS_NOT_ENCRYPTION}', NULL, 0, NULL, 0, 'easy', '2025-08-04 02:37:27', '2025-08-04 02:37:27'),
(118, 5, 1, 'Rotation Fun', 'ROT13 adalah bentuk sederhana dari sandi substitusi. Setiap huruf diputar sebanyak 13 posisi. Apa pesan tersembunyi di sini?\r\nSYNT{EBG13_VF_GUR_FRPERG}', 60, 'FLAG{ROT13_IS_THE_SECRET}', NULL, 0, NULL, 0, 'easy', '2025-08-04 02:38:48', '2025-08-04 02:38:48'),
(119, 5, 1, 'Dots and Dashes', 'Sebuah pesan diterima melalui telegraf tua. Terjemahkan sinyal Morse ini untuk mendapatkan benderanya.\r\n..-. .-.. .- --. {-... . . .--. ..--... -... --- --- .--.}', 80, 'FLAG{BEEP_BOOP}', NULL, 0, NULL, 0, 'easy', '2025-08-04 02:40:28', '2025-08-04 02:40:28'),
(120, 5, 1, 'Binary World', 'Komputer berbicara dalam 0 dan 1. Terjemahkan kode biner ini ke dalam teks yang dapat dibaca.\r\n01000110 01001100 01000001 01000111 01111011 01000010 01001001 01001110 01000001 01010010 01011001 01011111 01001001 01010011 01011111 01000101 01000001 01010011 01011001 01111101', 90, 'FLAG{BINARY_IS_EASY}', NULL, 0, NULL, 0, 'easy', '2025-08-04 02:41:18', '2025-08-04 02:41:18'),
(121, 5, 1, 'Hexa Puzzle', 'Selain biner, heksadesimal adalah bahasa lain yang sering digunakan dalam komputasi. Konversikan kode heksadesimal ini.\r\n464c41477b484558415f49535f434f4f4c7d', 120, 'FLAG{HEXA_IS_COOL}', NULL, 0, NULL, 0, 'medium', '2025-08-04 02:42:30', '2025-08-04 02:42:30'),
(122, 5, 1, 'Vigenère\'s Veil', 'Sandi Vigenère menggunakan kata kunci untuk mengenkripsi pesan. Gunakan kunci KUNCI untuk mendekripsi teks di bawah ini.\r\nHPVT{GIZDIRIV_GMW_FIZIVX}', 150, 'FLAG{VIGENERE_WAS_SECRET}', NULL, 0, NULL, 0, 'medium', '2025-08-04 02:43:33', '2025-08-04 02:43:33'),
(123, 5, 1, 'Ancient Numerals', 'Romawi tidak hanya meninggalkan arsitektur megah, tetapi juga sistem angka. Apa flag yang tersembunyi dalam angka Romawi ini? (Pisahkan dengan underscore).\r\nFLAG{VI_XX_MCMXCIX_CD}', 180, 'FLAG{6_20_1999_400}', NULL, 0, NULL, 0, 'medium', '2025-08-04 02:44:57', '2025-08-04 02:44:57'),
(124, 5, 1, 'The Key is the Key', 'Ini adalah sandi Vigenère, tapi kuncinya tersembunyi di dalam judul tantangan ini. Temukan kuncinya dan pecahkan sandinya.\r\nPetunjuk: Kunci yang digunakan adalah KEY.\r\nTJGE{RIF_OEVR_MW_XLI_OEC}', 220, 'FLAG{THE_KEY_IS_THE_KEY}', NULL, 0, NULL, 0, 'hard', '2025-08-04 02:45:59', '2025-08-04 02:45:59'),
(125, 5, 1, 'RSA Riddle', 'Dalam kriptografi RSA, Anda memiliki sepasang kunci: publik dan privat. Jika pesan dienkripsi menggunakan kunci publik, kunci mana yang digunakan untuk mendekripsinya?\r\n\r\nPertanyaan: Kunci apa yang digunakan untuk mendekripsi pesan yang dienkripsi dengan kunci publik?', 280, 'FLAG{PRIVATE_KEY}', NULL, 0, NULL, 0, 'hard', '2025-08-04 02:46:43', '2025-08-04 02:46:43');

-- --------------------------------------------------------

--
-- Table structure for table `m_competitions`
--

CREATE TABLE `m_competitions` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `is_active` int(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `m_competitions`
--

INSERT INTO `m_competitions` (`id`, `user_id`, `title`, `description`, `start_time`, `end_time`, `is_active`, `password`, `created_at`, `updated_at`) VALUES
(9, 1, 'Easy Competition', 'Kompetisi kripto dan forensik basic.', '2025-07-10 00:00:00', '2025-07-31 23:59:00', 1, NULL, '2025-07-09 18:39:30', '2025-07-11 10:01:03');

-- --------------------------------------------------------

--
-- Table structure for table `m_learning`
--

CREATE TABLE `m_learning` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `overview` varchar(255) DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `is_active` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `m_learning`
--

INSERT INTO `m_learning` (`id`, `name`, `overview`, `file_url`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'Cryptography (Kriptografi)', 'Kategori ini berfokus pada pemecahan sandi atau enkode.', 'learning_images/gac6owI8VSBDHu3sxZLG8na50CWKcddgash0dy3R.jpg', 1, '2025-07-09 18:46:59', '2025-07-15 18:04:34'),
(5, 'Forensics (Forensik Digital)', 'Kategori ini berfokus pada investigasi dan pemulihan data dari sebuah file.', 'learning_images/fXL4UWJtnRu4XXYSaylWSkaC4a4dijXRW5lhT57T.jpg', 1, '2025-07-15 17:57:54', '2025-07-15 18:00:25'),
(6, 'Reverse Engineering (Rekayasa Balik)', 'Kategori ini berfokus pada pembongkaran program untuk memahami cara kerjanya.', 'learning_images/HkOcHmfGZmyZFG35zK1tH8rYFq90cM0fZymT7KTg.jpg', 1, '2025-07-15 18:03:42', '2025-07-15 18:03:42'),
(7, 'Web Exploitation (Keamanan Web)', 'Kategori ini berfokus pada pencarian dan eksploitasi kerentanan pada situs web.', 'learning_images/TAIQcpjCt60pzcXVjef2ClV1YsRAG55wDHW9Mi86.jpg', 1, '2025-07-15 18:07:49', '2025-07-15 18:07:49'),
(8, 'Lain-lain (Miscellaneous)', 'Materi untuk kategori soal lainnya.', 'learning_images/QEIcM9CQI3RTdykN1bKmMK9j8wQAn7mCLHA31Lur.jpg', 1, '2025-07-15 18:14:56', '2025-07-15 18:14:56');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('fawwazpsr@gmail.com', '$2y$12$SiC/GJVTaNU1.n24sPJ3W..kmBpngPpma/WS/jD1Y32qBxQen17li', '2025-07-15 10:01:17');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0QpSkhtVoHaGBgAcFSpJN1OGVNZsqH7x6fqxAE3b', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1dIS3UzVm5jdGo3cXJDZW8xN2JJa2JFR1puVVpqRGt2eEhabDl6USI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754291777),
('1SG4PdM2gnZ35Mq9LShfTkQeQbmj1r898zsnHetD', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR0tyRlZScmEwNURGVzIyRDBTNnFOeHBhS1Vpem5zT1JhSGp5ckVraSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754288429),
('9RhojSJxgWIgV5wvcK0cPAfJPNVbNECMpCZU8No1', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUlFMUHhqNGF6bG1wUG5LaDYyMHU1ZXlnUlJzU0o1S25JV0FWTk9ldiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cHM6Ly9wYXdjdGYuc2l0ZS9jb21wZXRpdGlvbnMiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMjoiaHR0cHM6Ly9wYXdjdGYuc2l0ZS9jb21wZXRpdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754286919),
('b5tzQkf6xSNAYXAjFljyhgCEMUHqopIdPcdA8L7q', NULL, '118.195.165.218', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicWZCUWZHeWpaczU2bzdKWDRvNXFZbkN1ZlNDdWY2dlBBQ3hHTmpobiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHBzOi8vcGF3Y3RmLnNpdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754303373),
('DWFER8xLMml2UHlB8Xgexc43t175yZe31ytD7O5H', 61, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidWl4SmRnclBMZ3l6NjU4RUI2Y0NxRmM0OEtTVkplOHVaZXFwWFdteiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbGVhZGVyYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo2MTtzOjQ6ImF1dGgiO2E6MTp7czoyMToicGFzc3dvcmRfY29uZmlybWVkX2F0IjtpOjE3NTQyNzkxMTI7fX0=', 1754288016),
('eQ1z9NfzyfW9P4zoquzQJ8JvJkNIDBGAeicnLPbC', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWE1Na3hWREgwRkZCUXVTUGFpeURtMERBb2h6WGdaQjY0V3N2T3d6WSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9wYXdjdGYuc2l0ZS9jaGFsbGVuZ2VzP3BhZ2U9OSI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM3OiJodHRwczovL3Bhd2N0Zi5zaXRlL2NoYWxsZW5nZXM/cGFnZT05Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754288428),
('eUHwImg3aYGocRrbNPuEYFnhrfopH9Izsnm0Magi', 70, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibk9ZdGI1ZHIwUWV6REJmSlRsbEZyRmNMMlpvSFZFR3VOTDVINXZ2USI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvY2hhbGxlbmdlcy11c2VyIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NzA7fQ==', 1754287995),
('gP9xZHJNPHiSWiMsub49Fm8PX1gt92CtgnGHEBvb', 23, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSEN4alU2QWxVZjNKQ0J5SkZIUHN3c2JwbEFLOWk4eWlpSlY5Qjl0NyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvY2hhbGxlbmdlcy11c2VyIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjM7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzU0Mjc5MDEzO319', 1754287973),
('Is9FjgUnPWn5GFTTibrjMxR4TLIAoRF50ktnFF8b', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWGV3OVZvM3RvNE91V3AwT0t3WEE4Mklqbndlemg5Z2pZZ0tUWnJKSSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cHM6Ly9wYXdjdGYuc2l0ZS9sZWFkZXJib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwczovL3Bhd2N0Zi5zaXRlL2xlYWRlcmJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754291777),
('j73p0GYDtTWgOtC6a8IcqeP3hmQntMOHvjQiJAM2', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZFVhTlNMdTBvZGRLa3BhMzg4eXFqQmlvUjhGNGtOemVVOE1wZEtzcyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754291502),
('MAZUL8dx6aBMrGntjucjWhjonJIdJMcCorh8EQRQ', NULL, '124.221.245.78', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSVNsWjY5UVh6Y0xWTHo2Rzh4WWhZVVhBRFFEM0FJN3VyVms2aXVRWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vd3d3LnBhd2N0Zi5zaXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754314996),
('myMvn00l2LcJVGBZ3U7I4KkVno7FiaJbm5hyG1p6', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUFNBeXZZaHBVaWRubUwwcVpwWnBWOWlhU0lIZXp1eGQwR3hDTFlRZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754286919),
('p2oZKz4Co3EAPMIvXn7WVF9i7R2WOaavw2yr8cRs', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibHRkR3E0WmRuclZhNEx5eXU4a0JPdkpPcm03ZFo5MUdiazd4NFFIaiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cHM6Ly9wYXdjdGYuc2l0ZS9zdWJtaXNzaW9ucyI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwczovL3Bhd2N0Zi5zaXRlL3N1Ym1pc3Npb25zIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754291499),
('pCIgs5JnDwe40UZ0GCpQZ4CeG5ErGHPnMoiLJc51', NULL, '66.249.79.193', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.7204.183 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSk5icmtmM2g2blkwM3RVQXZaNFdhUnhBcExRaWk3SnZyUjBKMTR6TSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHBzOi8vcGF3Y3RmLnNpdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754305072),
('qwjQqrm1SsEaax1Q7LjLybrg65t7tFPvcB48LbG9', NULL, '124.221.245.78', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieGhvMXk5MzM5Q2FJU0FidnhwaEhaTm1BQ0pUcGQ4cUJlZE1rTTJaaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vd3d3LnBhd2N0Zi5zaXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754291842),
('Svl9tsApBXcrHwTFOVyB0CiPyrva723DOzsC9jRN', NULL, '54.213.230.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)AppleWebKit/537.36 (KHTML, like Gecko) Chrome/66.0.3359.181 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiODJTSzFYSjZGNEQ0aDBrYU9RUVFlTmkwY21JenFCc0RZalF4VmdFYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHBzOi8vcGF3Y3RmLnNpdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754307051),
('uf4ZjrSj7Ju710DVYQsyRyYqsbQyuDbwW0LYQzit', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS25xY1BOYkc1U2pKZG1wNmFmZll5dnpwZG1GbHpEbFlyTU1ZRXA3ZyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cHM6Ly9wYXdjdGYuc2l0ZS9jaGFsbGVuZ2VzIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvY2hhbGxlbmdlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1754291502),
('VNhKigYQF1bktcOHu9MjyL526de9nmKvNpEtzOde', 1, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoickNBSjdlMzN0RWR0WGhlVWZqejd1NkZnZWhFWlNOUDNrMXQ2VEkzRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvY2hhbGxlbmdlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzU0Mjc0NDk4O319', 1754287928),
('VZfytLzfnl2YNJLCp2dnWHXWwKC2oJsXoXAEW6TP', NULL, '157.55.39.49', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVVpTDhyU2tWZEJJcmlUV1VMTDN5YXc0d0xnWEVObk1Fd1lrVkgwWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754286045),
('xnkzmUUuWVJLznp9m91LzszvRLjDDegOry78HUOT', NULL, '54.213.230.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)AppleWebKit/537.36 (KHTML, like Gecko) Chrome/66.0.3359.181 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEhJRzNSSzhIdEQ4SlJzajlMUU5hS2JJU0Z0Tk9WR3c5OGF2djVUWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHBzOi8vcGF3Y3RmLnNpdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754307049),
('YL04N8uCjwHF1wW3KHaMyftBeEOII4kUEuddOv5W', NULL, '114.6.25.184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMTNrTzZSWmtBN0FxQlNWdU9VRUlIMXBneUg2TTF4b3ZYcDhYVWFQMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vcGF3Y3RmLnNpdGUvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754291499);

-- --------------------------------------------------------

--
-- Table structure for table `t_competition_details`
--

CREATE TABLE `t_competition_details` (
  `id` int(11) NOT NULL,
  `competition_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `points` int(11) DEFAULT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `is_hidden` int(11) DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `order` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `t_competition_details`
--

INSERT INTO `t_competition_details` (`id`, `competition_id`, `title`, `description`, `points`, `flag`, `is_hidden`, `file_url`, `order`, `created_at`, `updated_at`) VALUES
(14, 9, 'Hextroadinary', 'Kenalkan ROXy, seorang koder yang terobsesi untuk menjadi peretas terbaik dunia secara eksklusif.\r\n\r\nDia ahli dalam membuat kode rahasia yang singkat dan sulit dipecahkan. Sebagai contoh, dia melakukan sesuatu pada dua nilai heksadesimal di bawah ini untuk menghasilkan sebuah kode rahasia. Bisakah kamu mencari tahu apa hasilnya?\r\n\r\n0xc4115 0x4cf8\r\n\r\nJawabanmu harus diawali dengan 0x.', 100, '0xc0ded', 0, NULL, 1, '2025-07-09 18:39:30', '2025-07-11 10:01:03'),
(15, 9, 'Vigenere Cipher', 'Sandi Vigenère adalah metode enkripsi yang menggunakan sebuah kata kunci untuk melakukan serangkaian pergeseran huruf.\r\n\r\nGunakan kata kunci yang diberikan untuk mendekripsi pesan rahasia berikut.\r\n- Kata Kunci: blorpy\r\n- Pesan Terenkripsi: gwox{RgqssihYspOntqpxs}', 100, 'flag{CiphersAreAwesome}', 0, NULL, 2, '2025-07-09 18:39:30', '2025-07-11 10:01:03'),
(16, 9, 'BruXOR', 'Ada sebuah teknik yang disebut brute force. Berikut adalah pesannya:\r\nq{vpln\'bH_varHuebcrqxetrHOXEj\r\n\r\nTidak ada kunci! Lakukan saja. :)', 100, 'flag{y0u_Have_bruteforce_XOR}', 0, NULL, 3, '2025-07-09 18:39:30', '2025-07-11 10:01:03'),
(17, 9, 'Exif', 'Andai saja kata sandinya ada di dalam gambar ini...\r\n\r\nPetunjuk: Kamu bisa benar-benar \'memilikinya\' dengan exif.', 100, 'flag{3l1t3_3x1f_4uth0r1ty_dud3br0}', 0, 'file_competition/1752086370_Computer-Password-Security-Hacker - Copy (Exif).jpg', 4, '2025-07-09 18:39:30', '2025-07-11 10:01:03'),
(18, 9, 'Git Is Good', 'Aku mencoba menyembunyikan sebuah flag di file ini dengan menutupinya pakai kotak hitam. Seharusnya sekarang sudah aman. Atau jangan-jangan belum?', 100, 'flag{protect_your_git}', 0, 'file_competition/1752086370_gitIsGood (Git Is Good).zip', 5, '2025-07-09 18:39:30', '2025-07-11 10:01:03');

-- --------------------------------------------------------

--
-- Table structure for table `t_competition_submissions`
--

CREATE TABLE `t_competition_submissions` (
  `id` int(11) NOT NULL,
  `competition_id` int(11) DEFAULT NULL,
  `competition_detail_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `is_correct` int(11) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `t_competition_submissions`
--

INSERT INTO `t_competition_submissions` (`id`, `competition_id`, `competition_detail_id`, `user_id`, `flag`, `is_correct`, `submitted_at`, `created_at`, `updated_at`) VALUES
(126, 9, 14, 46, '0xbf31d', 0, '2025-07-13 11:42:31', '2025-07-13 11:42:31', '2025-07-13 11:42:31'),
(127, 9, 14, 46, '0xbf31d', 0, '2025-07-13 11:43:33', '2025-07-13 11:43:33', '2025-07-13 11:43:33'),
(128, 9, 14, 46, '0xbf31d', 0, '2025-07-13 11:44:26', '2025-07-13 11:44:26', '2025-07-13 11:44:26'),
(129, 9, 14, 46, '0xbf31d', 0, '2025-07-13 11:44:51', '2025-07-13 11:44:51', '2025-07-13 11:44:51'),
(130, 9, 15, 46, 'gwox{QvcbdkgNeyZpsfbgd}', 0, '2025-07-13 11:45:59', '2025-07-13 11:45:59', '2025-07-13 11:45:59'),
(131, 9, 16, 46, '?', 0, '2025-07-13 11:47:23', '2025-07-13 11:47:23', '2025-07-13 11:47:23'),
(132, 9, 17, 46, 'aasad', 0, '2025-07-13 11:47:46', '2025-07-13 11:47:46', '2025-07-13 11:47:46'),
(133, 9, 18, 46, 'ffff', 0, '2025-07-13 11:47:56', '2025-07-13 11:47:56', '2025-07-13 11:47:56'),
(134, 9, 14, 23, '0xc0ded', 1, '2025-07-24 23:50:49', '2025-07-24 23:50:49', '2025-07-24 23:50:49');

-- --------------------------------------------------------

--
-- Table structure for table `t_learning_detail`
--

CREATE TABLE `t_learning_detail` (
  `id` int(11) NOT NULL,
  `learning_id` int(11) DEFAULT NULL,
  `title` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `t_learning_detail`
--

INSERT INTO `t_learning_detail` (`id`, `learning_id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(6, 4, 'Encoding Dasar:', '- Konsep: Mengubah data dari satu format ke format lain, seperti Hex ke ASCII, Binary ke ASCII, atau Base64 ke teks.\r\n\r\n- Petunjuk Umum: Format data itu sendiri (misalnya, 41 42 43... adalah Hex; 0101... adalah Biner; Q1RGe... adalah Base64).\r\n\r\n- Alat: Konverter online (misalnya, CyberChef).', '2025-07-09 18:46:59', '2025-07-09 18:46:59'),
(7, 4, 'Sandi Klasik:', '- Konsep: Sandi sederhana seperti Caesar Cipher (ROT-n), Vigenère Cipher, dan Polybius Square.\r\n\r\n- Petunjuk Umum: \"brute force tanpa kunci\" (Caesar), \"diberikan kata kunci\" (Vigenère), \"sistem kotak 5x5\" (Polybius).\r\n\r\n- Alat: Dekoder online.', '2025-07-09 18:46:59', '2025-07-09 18:46:59'),
(8, 4, 'Operasi Logika Bitwise:', '- Konsep: Menggunakan operasi seperti XOR untuk mengenkripsi/dekripsi.\r\n\r\n- Petunjuk Umum: Permainan kata seperti \"ROXy\" atau \"eksklusif\".', '2025-07-09 18:46:59', '2025-07-09 18:46:59'),
(9, 5, 'Analisis Metadata EXIF', '- Konsep: Menemukan informasi tersembunyi (lokasi GPS, nama pemilik, model kamera) di dalam data sebuah gambar.\r\n\r\n- Petunjuk Umum: \"Foto diambil oleh target\", \"own it with exif\".\r\n\r\n- Alat: exiftool.', '2025-07-15 17:57:54', '2025-07-15 17:57:54'),
(10, 5, 'File Header Rusak (Corrupted Header)', '- Konsep: File tidak bisa dibuka karena beberapa byte pertama (magic number) yang mengidentifikasi jenis file telah diubah.\r\n\r\n- Petunjuk Umum: \"File tidak bisa dibuka\", \"ada yang salah dengan headernya\".\r\n\r\n- Alat: Hex Editor (untuk memperbaiki byte header).', '2025-07-15 18:00:25', '2025-07-15 18:00:25'),
(11, 5, 'Redaksi yang Gagal (Failed Redaction)', '- Konsep: Informasi sensitif (flag) ditutupi dengan kotak hitam, tetapi tidak benar-benar dihapus. Kotak hitam tersebut hanya sebuah lapisan di atas teks asli.\r\n\r\n- Petunjuk Umum: \"Aku merevisinya (redact)\", \"ditutupi tinta hitam\".\r\n\r\n- Alat: GIMP, Photoshop, Inkscape (untuk menghapus atau menyembunyikan lapisan atas).', '2025-07-15 18:00:25', '2025-07-15 18:00:25'),
(12, 5, 'Steganografi', '- Konsep: Menyembunyikan file atau pesan di dalam file lain (biasanya gambar atau audio).\r\n\r\n- Petunjuk Umum: \"Pesan tersembunyi\", \"ada password di dalam gambar\".\r\n\r\n- Alat: steghide, zsteg, stegsolve.', '2025-07-15 18:00:25', '2025-07-15 18:00:25'),
(13, 5, 'Forensik Audio', '- Konsep: Menganalisis file audio untuk menemukan pesan tersembunyi. Bisa berupa audio yang dibalik, dipercepat/diperlambat, atau pesan visual di dalam spektogram. Termasuk juga format sinyal seperti SSTV (mengubah suara menjadi gambar).\r\n\r\n- Petunjuk Umum: \"Audio rusak\", \"suaranya aneh\", \"sinyal dari luar angkasa\".\r\n\r\n- Alat: Audacity, Sonic Visualiser, QSSTV.', '2025-07-15 18:00:25', '2025-07-15 18:00:25'),
(14, 5, 'Perbandingan File (Diffing)', '- Konsep: Menemukan perbedaan antara dua file yang terlihat mirip untuk mengungkap flag.\r\n\r\n- Petunjuk Umum: \"Flag-nya diubah\", \"file lama vs. file baru\".\r\n\r\n- Alat: Perintah diff di Linux, alat pembanding teks online.', '2025-07-15 18:00:25', '2025-07-15 18:00:25'),
(15, 6, 'Analisis Statis & Dinamis:', '- Konsep: Membaca kode assembly tanpa menjalankan program (statis) atau menjalankannya dengan debugger (dinamis).\r\n\r\n- Petunjuk Umum: Diberikan file biner (.exe atau ELF) dan diminta menemukan flag di dalamnya.', '2025-07-15 18:03:42', '2025-07-15 18:03:42'),
(16, 6, 'Bypass Anti-Debugging:', '- Konsep: Program memiliki jebakan yang akan memberikan flag palsu jika dijalankan dengan debugger. Peserta harus mem-patch biner untuk melumpuhkan jebakan ini.\r\n\r\n- Petunjuk Umum: \"Hati-hati dengan debugger\", \"ada flag palsu\".\r\n\r\n- Alat: Ghidra, IDA Pro, x64dbg.', '2025-07-15 18:03:42', '2025-07-15 18:03:42'),
(17, 6, 'Dekompilasi Bytecode:', '- Konsep: Mengubah file Java (.class) atau Python (.pyc) kembali menjadi kode yang bisa dibaca.\r\n\r\n- Petunjuk Umum: \"Apa itu bytecode?\", diberikan file .class/.pyc.\r\n\r\n- Alat: JD-GUI (untuk Java), uncompyle6 (untuk Python).', '2025-07-15 18:03:42', '2025-07-15 18:03:42'),
(18, 6, 'Java Native Interface (JNI):', '- Konsep: Jebakan di mana logika utama program Java sebenarnya berada di dalam library native (C/C++) yang dipanggil melalui JNI.\r\n\r\n- Petunjuk Umum: Permainan kata seperti \"Jeni\".', '2025-07-15 18:03:42', '2025-07-15 18:03:42'),
(19, 7, 'Injeksi SQL (SQL Injection):', '- Konsep: Menyuntikkan kueri SQL melalui input pengguna untuk memanipulasi database, seringkali menggunakan UNION untuk membocorkan data.\r\n\r\n- Petunjuk Umum: \"UNION mungkin membantu\", \"bocorkan databasenya\".', '2025-07-15 18:07:49', '2025-07-15 18:07:49'),
(20, 7, 'Injeksi Perintah (Command Injection):', '- Konsep: Menyisipkan perintah sistem melalui input yang tidak divalidasi (seperti nama file saat unggah).\r\n\r\n- Petunjuk Umum: \"Situs untuk memproses file\", \"eksploitasi situs ini\".', '2025-07-15 18:07:49', '2025-07-15 18:07:49'),
(21, 7, 'Manipulasi Klien & Header:', '- Konsep: Mengubah data di sisi klien, seperti memanipulasi HTTP Header (User-Agent, Referer) untuk bypass akses, atau mengeksploitasi fungsi eval() di JavaScript.\r\n\r\n- Petunjuk Umum: \"Bypass keamanan\", \"kalkulator tidak aman\", header.php.\r\n\r\n- Alat: curl, Burp Suite, Developer Tools di browser.', '2025-07-15 18:07:49', '2025-07-15 18:07:49'),
(22, 8, 'Konektivitas:', '- Konsep: Soal sederhana yang hanya meminta peserta terhubung ke layanan jarak jauh menggunakan SSH atau netcat.\r\n\r\n- Petunjuk Umum: Diberikan perintah, alamat IP, port, dan kata sandi.', '2025-07-15 18:14:56', '2025-07-15 18:14:56'),
(23, 8, 'Brute Force:', '- Konsep: Mencoba semua kemungkinan kombinasi untuk memecahkan sesuatu, biasanya PIN (angka) atau kata sandi yang lemah.\r\n\r\n- Petunjuk Umum: \"Pecahkan PIN saya\", \"brute force\".\r\n\r\n- Alat: fcrackzip, skrip kustom.', '2025-07-15 18:14:56', '2025-07-15 18:14:56'),
(24, 8, 'OSINT (Open-Source Intelligence):', '- Konsep: Mencari informasi atau flag di sumber-sumber yang tersedia untuk umum (blog, media sosial, dll.).\r\n\r\n- Petunjuk Umum: Diberikan tautan ke situs web nyata dan diminta mencari sesuatu yang tersembunyi di kontennya.', '2025-07-15 18:14:56', '2025-07-15 18:14:56');

-- --------------------------------------------------------

--
-- Table structure for table `t_submissions`
--

CREATE TABLE `t_submissions` (
  `id` int(11) NOT NULL,
  `user_id` bigint(11) UNSIGNED NOT NULL,
  `challenge_id` int(11) DEFAULT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `is_correct` int(11) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `t_submissions`
--

INSERT INTO `t_submissions` (`id`, `user_id`, `challenge_id`, `flag`, `is_correct`, `submitted_at`, `created_at`, `updated_at`) VALUES
(46, 25, 28, 'oooo', 2, '2025-07-11 04:17:25', '2025-07-11 04:17:25', '2025-07-11 04:17:25'),
(47, 25, 28, 'ABCTF[b1nw4lk_is_us3ful]', 2, '2025-07-11 04:18:34', '2025-07-11 04:18:34', '2025-07-11 04:18:34'),
(48, 25, 28, 'ABCTFb1nw4lk_is_us3ful}', 2, '2025-07-11 04:18:47', '2025-07-11 04:18:47', '2025-07-11 04:18:47'),
(49, 25, 28, 'ABCTF{b1nw4lk_is_us3ful}', 1, '2025-07-11 04:18:51', '2025-07-11 04:18:51', '2025-07-11 04:18:51'),
(50, 23, 28, 'tes', 2, '2025-07-11 09:58:10', '2025-07-11 09:58:10', '2025-07-11 09:58:10'),
(51, 30, 38, 'wretrhrgjhjk.jkhjghdfsra', 2, '2025-07-12 14:51:00', '2025-07-12 14:51:00', '2025-07-12 14:51:00'),
(52, 30, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-12 14:51:04', '2025-07-12 14:51:04', '2025-07-12 14:51:04'),
(53, 30, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-12 14:51:06', '2025-07-12 14:51:06', '2025-07-12 14:51:06'),
(54, 30, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-12 14:51:08', '2025-07-12 14:51:08', '2025-07-12 14:51:08'),
(55, 30, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-12 14:51:10', '2025-07-12 14:51:10', '2025-07-12 14:51:10'),
(56, 30, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-12 14:52:01', '2025-07-12 14:52:01', '2025-07-12 14:52:01'),
(57, 30, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-12 14:55:59', '2025-07-12 14:55:59', '2025-07-12 14:55:59'),
(58, 30, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-12 15:25:57', '2025-07-12 15:25:57', '2025-07-12 15:25:57'),
(59, 32, 44, 'Nice! Now keep going.', 2, '2025-07-12 15:32:10', '2025-07-12 15:32:10', '2025-07-12 15:32:10'),
(60, 32, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-12 15:36:17', '2025-07-12 15:36:17', '2025-07-12 15:36:17'),
(61, 32, 37, 'sdsd', 2, '2025-07-12 15:36:37', '2025-07-12 15:36:37', '2025-07-12 15:36:37'),
(62, 32, 37, 'CTF{FlaggyWaggyRaggy', 2, '2025-07-12 15:37:01', '2025-07-12 15:37:01', '2025-07-12 15:37:01'),
(63, 32, 37, 'CTF{FlaggyWaggyRaggy', 2, '2025-07-12 15:37:02', '2025-07-12 15:37:02', '2025-07-12 15:37:02'),
(64, 32, 37, 'CTF{FlaggyWaggyRaggy}', 1, '2025-07-12 15:37:07', '2025-07-12 15:37:07', '2025-07-12 15:37:07'),
(65, 33, 39, 'Bit_Flipin', 2, '2025-07-12 18:56:26', '2025-07-12 18:56:26', '2025-07-12 18:56:26'),
(66, 33, 39, 'CTF{Bit_Flipin}', 2, '2025-07-12 18:56:43', '2025-07-12 18:56:43', '2025-07-12 18:56:43'),
(67, 33, 39, 'CTF{Bit_Flipin}', 2, '2025-07-12 18:56:46', '2025-07-12 18:56:46', '2025-07-12 18:56:46'),
(68, 33, 39, 'CTF{Bit_Flipin}', 2, '2025-07-12 18:56:55', '2025-07-12 18:56:55', '2025-07-12 18:56:55'),
(69, 33, 39, 'CTF{Bit_Flipin}', 2, '2025-07-12 18:57:08', '2025-07-12 18:57:08', '2025-07-12 18:57:08'),
(70, 33, 39, 'Bit_Flipin', 2, '2025-07-12 18:57:21', '2025-07-12 18:57:21', '2025-07-12 18:57:21'),
(71, 33, 31, 'flag{EEe_x_I_FFf}', 1, '2025-07-12 19:00:19', '2025-07-12 19:00:19', '2025-07-12 19:00:19'),
(72, 33, 39, 'CTF{Bit_Flippin}', 1, '2025-07-12 19:05:38', '2025-07-12 19:05:38', '2025-07-12 19:05:38'),
(73, 33, 37, 'CTF{FlaggyWaggyRaggy}', 1, '2025-07-12 19:06:20', '2025-07-12 19:06:20', '2025-07-12 19:06:20'),
(74, 34, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 03:38:58', '2025-07-13 03:38:58', '2025-07-13 03:38:58'),
(75, 34, 38, 'flag samuel morse is cool by the way i like cheese', 2, '2025-07-13 03:39:30', '2025-07-13 03:39:30', '2025-07-13 03:39:30'),
(76, 34, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 03:39:52', '2025-07-13 03:39:52', '2025-07-13 03:39:52'),
(77, 34, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 03:39:54', '2025-07-13 03:39:54', '2025-07-13 03:39:54'),
(78, 34, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 03:40:22', '2025-07-13 03:40:22', '2025-07-13 03:40:22'),
(79, 34, 38, 'flag samuel morse is cool by the way i like cheese', 2, '2025-07-13 03:40:57', '2025-07-13 03:40:57', '2025-07-13 03:40:57'),
(80, 34, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 03:43:19', '2025-07-13 03:43:19', '2025-07-13 03:43:19'),
(81, 34, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-13 03:43:37', '2025-07-13 03:43:37', '2025-07-13 03:43:37'),
(82, 34, 42, 'CTFTHUMBSUP', 2, '2025-07-13 03:44:56', '2025-07-13 03:44:56', '2025-07-13 03:44:56'),
(83, 34, 42, 'ctfhumbsub', 2, '2025-07-13 03:45:14', '2025-07-13 03:45:14', '2025-07-13 03:45:14'),
(84, 34, 42, 'ctfthumbsub', 2, '2025-07-13 03:45:25', '2025-07-13 03:45:25', '2025-07-13 03:45:25'),
(85, 34, 42, 'ctfthumbsup', 2, '2025-07-13 03:46:27', '2025-07-13 03:46:27', '2025-07-13 03:46:27'),
(86, 34, 42, 'ctfthumbsup', 2, '2025-07-13 03:46:45', '2025-07-13 03:46:45', '2025-07-13 03:46:45'),
(87, 35, 22, 'ABCTF{Du$t1nS_D0jo}1r', 1, '2025-07-13 03:47:18', '2025-07-13 03:47:18', '2025-07-13 03:47:18'),
(88, 34, 42, 'CTF{THUMBS_UP}', 1, '2025-07-13 03:49:26', '2025-07-13 03:49:26', '2025-07-13 03:49:26'),
(89, 34, 45, 'CTF{Star_.Wars_.For_.Life}', 2, '2025-07-13 03:50:13', '2025-07-13 03:50:13', '2025-07-13 03:50:13'),
(90, 34, 45, 'Star Wars For Life', 2, '2025-07-13 03:50:37', '2025-07-13 03:50:37', '2025-07-13 03:50:37'),
(91, 34, 45, 'Star_.Wars_.For_.Life', 2, '2025-07-13 03:50:49', '2025-07-13 03:50:49', '2025-07-13 03:50:49'),
(92, 34, 45, 'CTF{Star_.Wars_.For_.Life}', 2, '2025-07-13 03:51:08', '2025-07-13 03:51:08', '2025-07-13 03:51:08'),
(93, 34, 45, 'CTF{Star Wars For Life}', 2, '2025-07-13 03:51:20', '2025-07-13 03:51:20', '2025-07-13 03:51:20'),
(94, 34, 57, 'ctf{watch_0ut_f0r_th3_m0ng00s3}', 1, '2025-07-13 03:52:37', '2025-07-13 03:52:37', '2025-07-13 03:52:37'),
(95, 34, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-13 03:54:32', '2025-07-13 03:54:32', '2025-07-13 03:54:32'),
(96, 34, 37, 'CTF{FlaggyWaggyRaggy}', 1, '2025-07-13 03:55:06', '2025-07-13 03:55:06', '2025-07-13 03:55:06'),
(97, 34, 45, 'CTF{Star_._Wars_._For_._Life}', 1, '2025-07-13 03:56:03', '2025-07-13 03:56:03', '2025-07-13 03:56:03'),
(98, 34, 39, 'CTF{Bit_Flipin}', 2, '2025-07-13 03:57:49', '2025-07-13 03:57:49', '2025-07-13 03:57:49'),
(99, 34, 39, 'CTF{Bit_Flippin}', 1, '2025-07-13 03:58:00', '2025-07-13 03:58:00', '2025-07-13 03:58:00'),
(100, 34, 61, 'CTFlearn{n7f_l0c4l_570r463_15n7_53cur3_570r463}', 2, '2025-07-13 03:58:58', '2025-07-13 03:58:58', '2025-07-13 03:58:58'),
(101, 36, 28, 'Binwalk', 2, '2025-07-13 03:59:11', '2025-07-13 03:59:11', '2025-07-13 03:59:11'),
(102, 34, 61, 'flag{n7f_l0c4l_570r463_15n7_53cur3_570r463}', 1, '2025-07-13 03:59:14', '2025-07-13 03:59:14', '2025-07-13 03:59:14'),
(103, 36, 28, 'PurpleThing', 2, '2025-07-13 03:59:19', '2025-07-13 03:59:19', '2025-07-13 03:59:19'),
(104, 36, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-13 04:01:01', '2025-07-13 04:01:01', '2025-07-13 04:01:01'),
(105, 34, 62, 'fl4g_giv3r', 2, '2025-07-13 04:01:27', '2025-07-13 04:01:27', '2025-07-13 04:01:27'),
(106, 36, 37, 'CTF{FlaggyWaggyRaggy}', 1, '2025-07-13 04:01:39', '2025-07-13 04:01:39', '2025-07-13 04:01:39'),
(107, 36, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 04:02:03', '2025-07-13 04:02:03', '2025-07-13 04:02:03'),
(108, 36, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 04:02:06', '2025-07-13 04:02:06', '2025-07-13 04:02:06'),
(109, 36, 39, 'CTF{Bit_Flippin}', 1, '2025-07-13 04:02:35', '2025-07-13 04:02:35', '2025-07-13 04:02:35'),
(110, 38, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 04:34:04', '2025-07-13 04:34:04', '2025-07-13 04:34:04'),
(111, 38, 38, 'SAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 04:51:23', '2025-07-13 04:51:23', '2025-07-13 04:51:23'),
(112, 38, 38, 'SAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 04:51:24', '2025-07-13 04:51:24', '2025-07-13 04:51:24'),
(113, 38, 39, 'CTF{Bit_Flippin}', 1, '2025-07-13 04:52:02', '2025-07-13 04:52:02', '2025-07-13 04:52:02'),
(114, 37, 28, 'AbcTF{binw4lk_is_useful}', 2, '2025-07-13 05:25:49', '2025-07-13 05:25:49', '2025-07-13 05:25:49'),
(115, 37, 28, 'AbcTF{binw4lk_is_us3ful}', 2, '2025-07-13 05:26:04', '2025-07-13 05:26:04', '2025-07-13 05:26:04'),
(116, 37, 28, 'ABCTF{binw4lk_is_us3ful}', 2, '2025-07-13 05:26:09', '2025-07-13 05:26:09', '2025-07-13 05:26:09'),
(117, 37, 28, 'ABCTF{binw4lk_is_us3ful}', 2, '2025-07-13 05:26:11', '2025-07-13 05:26:11', '2025-07-13 05:26:11'),
(118, 37, 28, 'ABCTF{b1nw4lk_is_us3ful}', 1, '2025-07-13 05:26:25', '2025-07-13 05:26:25', '2025-07-13 05:26:25'),
(119, 40, 39, '60', 2, '2025-07-13 05:56:27', '2025-07-13 05:56:27', '2025-07-13 05:56:27'),
(120, 40, 39, 'Enam puluh', 2, '2025-07-13 05:56:39', '2025-07-13 05:56:39', '2025-07-13 05:56:39'),
(121, 40, 39, 'Enam puluh', 2, '2025-07-13 05:56:43', '2025-07-13 05:56:43', '2025-07-13 05:56:43'),
(122, 40, 39, 'Enam puluh', 2, '2025-07-13 05:56:45', '2025-07-13 05:56:45', '2025-07-13 05:56:45'),
(123, 39, 38, 'RLAMSAMUERSISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 06:26:14', '2025-07-13 06:26:14', '2025-07-13 06:26:14'),
(124, 39, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 06:26:49', '2025-07-13 06:26:49', '2025-07-13 06:26:49'),
(125, 39, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 06:26:52', '2025-07-13 06:26:52', '2025-07-13 06:26:52'),
(126, 39, 38, 'FLAG SAMUEL MORSE IS COO LBY THE WAY I LIKE CHEES', 2, '2025-07-13 06:27:16', '2025-07-13 06:27:16', '2025-07-13 06:27:16'),
(127, 39, 38, 'FLAG SAMUEL MORSE IS COO LBY THE WAY I LIKE CHEESE', 2, '2025-07-13 06:27:20', '2025-07-13 06:27:20', '2025-07-13 06:27:20'),
(128, 39, 38, 'FLAG SAMUEL MORSE IS COOL BY THE WAY I LIKE CHEESE', 2, '2025-07-13 06:27:27', '2025-07-13 06:27:27', '2025-07-13 06:27:27'),
(129, 39, 38, 'FLAG SAMUEL MORSE IS COOL BY THE WAY I LIKE CHEESE', 2, '2025-07-13 06:27:28', '2025-07-13 06:27:28', '2025-07-13 06:27:28'),
(130, 39, 38, 'FLAG SAMUEL MORSE IS COOL BY THE WAY I LIKE CHEESE', 2, '2025-07-13 06:27:28', '2025-07-13 06:27:28', '2025-07-13 06:27:28'),
(131, 39, 38, 'FLAG SAMUEL MORSE IS COOL BY THE WAY I LIKE CHEESE', 2, '2025-07-13 06:40:27', '2025-07-13 06:40:27', '2025-07-13 06:40:27'),
(132, 39, 38, 'flag samuel morse is cool by the way i like cheese', 2, '2025-07-13 06:41:29', '2025-07-13 06:41:29', '2025-07-13 06:41:29'),
(133, 39, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 06:42:49', '2025-07-13 06:42:49', '2025-07-13 06:42:49'),
(134, 39, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 06:42:50', '2025-07-13 06:42:50', '2025-07-13 06:42:50'),
(135, 39, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 06:42:51', '2025-07-13 06:42:51', '2025-07-13 06:42:51'),
(136, 39, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-13 06:48:24', '2025-07-13 06:48:24', '2025-07-13 06:48:24'),
(137, 42, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-13 06:54:38', '2025-07-13 06:54:38', '2025-07-13 06:54:38'),
(138, 44, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-13 08:56:53', '2025-07-13 08:56:53', '2025-07-13 08:56:53'),
(139, 45, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-13 09:02:17', '2025-07-13 09:02:17', '2025-07-13 09:02:17'),
(140, 48, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-13 12:42:55', '2025-07-13 12:42:55', '2025-07-13 12:42:55'),
(141, 48, 29, 'wow!_data_is_cool', 2, '2025-07-13 12:56:58', '2025-07-13 12:56:58', '2025-07-13 12:56:58'),
(142, 48, 29, 'wow! data is cool', 2, '2025-07-13 12:57:14', '2025-07-13 12:57:14', '2025-07-13 12:57:14'),
(143, 48, 29, 'flag{wow!_data_is_cool}', 1, '2025-07-13 12:57:40', '2025-07-13 12:57:40', '2025-07-13 12:57:40'),
(144, 48, 30, 'ABCTF{T3Rm1n4l_is_C00l}', 1, '2025-07-13 13:01:17', '2025-07-13 13:01:17', '2025-07-13 13:01:17'),
(145, 49, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 13:02:11', '2025-07-13 13:02:11', '2025-07-13 13:02:11'),
(146, 49, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 13:02:31', '2025-07-13 13:02:31', '2025-07-13 13:02:31'),
(147, 49, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 13:03:23', '2025-07-13 13:03:23', '2025-07-13 13:03:23'),
(148, 49, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 13:03:43', '2025-07-13 13:03:43', '2025-07-13 13:03:43'),
(149, 49, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-13 13:04:00', '2025-07-13 13:04:00', '2025-07-13 13:04:00'),
(150, 50, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-13 13:09:51', '2025-07-13 13:09:51', '2025-07-13 13:09:51'),
(151, 32, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-13 13:39:13', '2025-07-13 13:39:13', '2025-07-13 13:39:13'),
(152, 32, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 13:39:33', '2025-07-13 13:39:33', '2025-07-13 13:39:33'),
(153, 32, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-13 13:39:35', '2025-07-13 13:39:35', '2025-07-13 13:39:35'),
(154, 32, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEES', 2, '2025-07-13 13:40:19', '2025-07-13 13:40:19', '2025-07-13 13:40:19'),
(155, 32, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-13 13:41:34', '2025-07-13 13:41:34', '2025-07-13 13:41:34'),
(156, 32, 45, 'CTF{Star_Wars_For_Life}', 2, '2025-07-13 13:44:54', '2025-07-13 13:44:54', '2025-07-13 13:44:54'),
(157, 32, 45, 'CTF{Star_Wars_For_Life}', 2, '2025-07-13 13:45:17', '2025-07-13 13:45:17', '2025-07-13 13:45:17'),
(158, 32, 45, 'CTF{Star_Wars_For_Life}', 2, '2025-07-13 13:45:18', '2025-07-13 13:45:18', '2025-07-13 13:45:18'),
(159, 32, 45, 'CTF{Star_Wars_For_Life}', 2, '2025-07-13 13:45:19', '2025-07-13 13:45:19', '2025-07-13 13:45:19'),
(160, 32, 45, 'CPJ{Star_Wars_L}', 2, '2025-07-13 13:46:23', '2025-07-13 13:46:23', '2025-07-13 13:46:23'),
(161, 32, 45, 'CTF{Star_Wars_For_Life}', 2, '2025-07-13 13:47:09', '2025-07-13 13:47:09', '2025-07-13 13:47:09'),
(162, 32, 45, 'CTF{Star_Wars_For_Life}', 2, '2025-07-13 13:50:33', '2025-07-13 13:50:33', '2025-07-13 13:50:33'),
(163, 32, 42, 'CTF{THUMBS_UP}', 1, '2025-07-13 13:51:12', '2025-07-13 13:51:12', '2025-07-13 13:51:12'),
(164, 32, 40, 'CTF{SECRET_MESSAGE_SENT_ENCRYPTED}', 2, '2025-07-13 13:52:26', '2025-07-13 13:52:26', '2025-07-13 13:52:26'),
(165, 32, 41, 'CTF{SECRET_MESSAGE_SENT_ENCRYPTED}', 2, '2025-07-13 13:52:36', '2025-07-13 13:52:36', '2025-07-13 13:52:36'),
(166, 32, 40, 'CTF{SECRET_MESSAGE_SENT_ENCRYPTED}', 2, '2025-07-13 13:52:42', '2025-07-13 13:52:42', '2025-07-13 13:52:42'),
(167, 32, 40, 'ctf{secret_message_sent_encrypted}', 2, '2025-07-13 13:53:13', '2025-07-13 13:53:13', '2025-07-13 13:53:13'),
(168, 32, 40, 'CTF{secret_message_sent_encrypted}', 2, '2025-07-13 13:53:18', '2025-07-13 13:53:18', '2025-07-13 13:53:18'),
(169, 32, 40, 'CTF{SECRET_MESSAGE_SENT_ENCRYPTED}', 2, '2025-07-13 13:53:33', '2025-07-13 13:53:33', '2025-07-13 13:53:33'),
(170, 32, 39, 'CTF{Ahs_Ekhoohm}', 2, '2025-07-13 13:54:26', '2025-07-13 13:54:26', '2025-07-13 13:54:26'),
(171, 32, 44, 'NOT_THIS_EASY', 2, '2025-07-13 13:56:20', '2025-07-13 13:56:20', '2025-07-13 13:56:20'),
(172, 32, 44, 'CTF{NOT_THIS_EASY}', 2, '2025-07-13 13:56:34', '2025-07-13 13:56:34', '2025-07-13 13:56:34'),
(173, 32, 44, 'CTF{NOT_THIS_EASY}', 2, '2025-07-13 13:56:35', '2025-07-13 13:56:35', '2025-07-13 13:56:35'),
(174, 32, 29, 'flag{wow!_data_is_cool}', 1, '2025-07-13 13:58:02', '2025-07-13 13:58:02', '2025-07-13 13:58:02'),
(175, 32, 60, 'abctf{uni0n_1s_4_gr34t_c0mm4nd}', 1, '2025-07-13 14:00:19', '2025-07-13 14:00:19', '2025-07-13 14:00:19'),
(176, 32, 57, 'ctf{watch_0ut_f0r_th3_m0ng00s3}', 1, '2025-07-13 14:01:57', '2025-07-13 14:01:57', '2025-07-13 14:01:57'),
(177, 51, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-13 14:06:30', '2025-07-13 14:06:30', '2025-07-13 14:06:30'),
(178, 52, 39, 'ctf{bit_flippin}', 2, '2025-07-13 16:06:23', '2025-07-13 16:06:23', '2025-07-13 16:06:23'),
(179, 52, 39, 'CTF{bit_flippin}', 2, '2025-07-13 16:06:32', '2025-07-13 16:06:32', '2025-07-13 16:06:32'),
(180, 52, 39, 'CTF{Bit_Flippin}', 1, '2025-07-13 16:06:41', '2025-07-13 16:06:41', '2025-07-13 16:06:41'),
(181, 53, 28, 'abc', 2, '2025-07-14 05:49:56', '2025-07-14 05:49:56', '2025-07-14 05:49:56'),
(182, 54, 32, 'eat_more_oreos', 2, '2025-07-14 06:36:47', '2025-07-14 06:36:47', '2025-07-14 06:36:47'),
(183, 54, 32, 'flag{eat_more_oreos}', 1, '2025-07-14 06:36:56', '2025-07-14 06:36:56', '2025-07-14 06:36:56'),
(184, 54, 27, 'flag(g1f_or_j1f)', 2, '2025-07-14 06:37:59', '2025-07-14 06:37:59', '2025-07-14 06:37:59'),
(185, 54, 27, 'flag{g1f_or_j1f}', 1, '2025-07-14 06:38:04', '2025-07-14 06:38:04', '2025-07-14 06:38:04'),
(186, 56, 38, 'flagsamuelmorseiscoolbythewayilikeches', 2, '2025-07-15 05:30:31', '2025-07-15 05:30:31', '2025-07-15 05:30:31'),
(187, 56, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-15 05:30:42', '2025-07-15 05:30:42', '2025-07-15 05:30:42'),
(188, 57, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-15 05:41:28', '2025-07-15 05:41:28', '2025-07-15 05:41:28'),
(189, 59, 37, 'FlaggyWaggyRaggy', 2, '2025-07-15 06:29:42', '2025-07-15 06:29:42', '2025-07-15 06:29:42'),
(190, 59, 37, 'CTF{FlaggyWaggyRaggy}', 1, '2025-07-15 06:29:50', '2025-07-15 06:29:50', '2025-07-15 06:29:50'),
(191, 47, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-15 06:52:14', '2025-07-15 06:52:14', '2025-07-15 06:52:14'),
(192, 47, 37, 'CTF{FlaggyWaggyRaggy}', 1, '2025-07-15 06:52:54', '2025-07-15 06:52:54', '2025-07-15 06:52:54'),
(193, 47, 38, 'FLAGSAMUELMORSEISCOOLBYTHEWAYILIKECHEESE', 2, '2025-07-15 06:53:28', '2025-07-15 06:53:28', '2025-07-15 06:53:28'),
(194, 47, 38, 'flagsamuelmorseiscoolbythewayilikecheese', 2, '2025-07-15 06:53:53', '2025-07-15 06:53:53', '2025-07-15 06:53:53'),
(195, 47, 39, 'CTF{Bit_Flippin}', 1, '2025-07-15 06:54:31', '2025-07-15 06:54:31', '2025-07-15 06:54:31'),
(196, 60, 28, 'flag{ctf}', 2, '2025-07-15 09:21:08', '2025-07-15 09:21:08', '2025-07-15 09:21:08'),
(197, 63, 28, 'tes', 2, '2025-07-15 14:30:00', '2025-07-15 14:30:00', '2025-07-15 14:30:00'),
(198, 63, 39, 'CTF{Bit_Flippin}', 1, '2025-07-15 14:35:32', '2025-07-15 14:35:32', '2025-07-15 14:35:32'),
(199, 64, 61, 'flag{n7f_l0c4l_570r463_15n7_53cur3_570r463}', 1, '2025-07-15 14:57:10', '2025-07-15 14:57:10', '2025-07-15 14:57:10'),
(200, 65, 29, 'flag{wow!_data_is_cool}', 1, '2025-07-16 03:12:02', '2025-07-16 03:12:02', '2025-07-16 03:12:02'),
(201, 32, 52, 'xOr_mUsT_B3_1mp0rt4nT', 1, '2025-07-17 04:38:47', '2025-07-17 04:38:47', '2025-07-17 04:38:47'),
(202, 23, 36, 'ABCTF{45C11_15_U53FUL}', 1, '2025-07-25 02:58:52', '2025-07-25 02:58:52', '2025-07-25 02:58:52'),
(203, 23, 28, 'ABCTF{b1nw4lk_is_us3ful}', 1, '2025-07-28 14:16:38', '2025-07-28 14:16:38', '2025-07-28 14:16:38'),
(204, 23, 38, 'flagsamuelmorseiscoolbythewayilikechees', 1, '2025-07-28 14:41:18', '2025-07-28 14:41:18', '2025-07-28 14:41:18'),
(205, 23, 59, 'flag{p0st_d4t4_4ll_d4y}', 1, '2025-07-28 17:15:49', '2025-07-28 17:15:49', '2025-07-28 17:15:49'),
(206, 23, 58, 'flag{did_this_m3ss_with_y0ur_h34d}', 1, '2025-07-28 17:16:27', '2025-07-28 17:16:27', '2025-07-28 17:16:27'),
(207, 23, 53, 'flag{c0lor_0f_0verf1ow}', 1, '2025-07-28 17:16:53', '2025-07-28 17:16:53', '2025-07-28 17:16:53'),
(208, 23, 51, '0x6D7592', 1, '2025-07-28 17:17:24', '2025-07-28 17:17:24', '2025-07-28 17:17:24'),
(209, 70, 29, 'flag{wow!_data_is_cool}', 1, '2025-08-04 03:47:21', '2025-08-04 03:47:21', '2025-08-04 03:47:21'),
(210, 70, 65, 'CTFlearn{n3x7_7yp3_0f_0v3rf0w}', 1, '2025-08-04 03:48:03', '2025-08-04 03:48:03', '2025-08-04 03:48:03'),
(211, 70, 101, 'CTF{M1NI0NS_ARE_C00L}', 1, '2025-08-04 03:49:02', '2025-08-04 03:49:02', '2025-08-04 03:49:02');

-- --------------------------------------------------------

--
-- Table structure for table `t_user_stats`
--

CREATE TABLE `t_user_stats` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `score` int(11) DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  `challenges_solved` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `t_user_stats`
--

INSERT INTO `t_user_stats` (`id`, `user_id`, `score`, `rank`, `challenges_solved`, `created_at`, `updated_at`) VALUES
(8, 25, 100, 12, 1, '2025-07-11 04:18:51', '2025-08-04 03:48:03'),
(9, 30, 200, 10, 2, '2025-07-12 14:55:59', '2025-08-04 03:49:02'),
(10, 32, 1500, 1, 8, '2025-07-12 15:36:17', '2025-07-17 04:38:47'),
(11, 33, 300, 5, 3, '2025-07-12 19:00:19', '2025-07-28 17:15:49'),
(12, 34, 1300, 2, 8, '2025-07-13 03:43:37', '2025-07-17 04:38:47'),
(13, 35, 200, 10, 1, '2025-07-13 03:47:18', '2025-08-04 03:49:02'),
(14, 36, 300, 5, 3, '2025-07-13 04:01:01', '2025-07-28 17:15:49'),
(15, 38, 100, 12, 1, '2025-07-13 04:52:02', '2025-08-04 03:48:03'),
(16, 37, 100, 12, 1, '2025-07-13 05:26:25', '2025-08-04 03:48:03'),
(17, 39, 100, 12, 1, '2025-07-13 06:48:24', '2025-08-04 03:48:03'),
(18, 42, 100, 12, 1, '2025-07-13 06:54:38', '2025-08-04 03:48:03'),
(19, 44, 100, 12, 1, '2025-07-13 08:56:53', '2025-08-04 03:48:03'),
(20, 45, 100, 12, 1, '2025-07-13 09:02:17', '2025-08-04 03:48:03'),
(21, 48, 300, 5, 3, '2025-07-13 12:42:55', '2025-07-28 17:15:49'),
(22, 49, 100, 12, 1, '2025-07-13 13:04:00', '2025-08-04 03:48:03'),
(23, 50, 100, 12, 1, '2025-07-13 13:09:51', '2025-08-04 03:48:03'),
(24, 51, 100, 12, 1, '2025-07-13 14:06:30', '2025-08-04 03:48:03'),
(25, 52, 100, 12, 1, '2025-07-13 16:06:41', '2025-08-04 03:48:03'),
(26, 54, 500, 4, 2, '2025-07-14 06:36:56', '2025-07-28 17:16:27'),
(27, 56, 100, 12, 1, '2025-07-15 05:30:42', '2025-08-04 03:48:03'),
(28, 57, 100, 12, 1, '2025-07-15 05:41:28', '2025-08-04 03:48:03'),
(29, 59, 100, 12, 1, '2025-07-15 06:29:50', '2025-08-04 03:48:03'),
(30, 47, 300, 5, 3, '2025-07-15 06:52:14', '2025-07-28 17:15:49'),
(31, 63, 100, 12, 1, '2025-07-15 14:35:32', '2025-08-04 03:48:03'),
(32, 64, 100, 12, 1, '2025-07-15 14:57:10', '2025-08-04 03:48:03'),
(33, 65, 100, 12, 1, '2025-07-16 03:12:02', '2025-08-04 03:48:03'),
(34, 23, 1100, 3, 7, '2025-07-25 02:58:52', '2025-07-28 17:17:24'),
(35, 70, 242, 9, 3, '2025-08-04 03:47:21', '2025-08-04 03:49:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `avatar` text DEFAULT NULL,
  `bio` text NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `avatar`, `bio`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@admin.com', NULL, '$2y$12$ezlrWsU2OgUfXB/wUw/97.Y9qzdLWKgM9gPuJbWVRQY1M/JAPykkW', 'admin', 'avatars/cr12D7SbngVuhahsQS2a0SpHV1YOyiXUdDxdb3VR.png', '', NULL, '2025-05-06 21:47:32', '2025-07-06 10:37:45'),
(23, 'fawwaz', 'fawwaz@mail.com', NULL, '$2y$12$kgLTb81xFFOHRfvyUIP3F.yXAB.p7fWjsFY9UZ2PHtCmDyNSo7heS', 'user', 'avatars/gmN4HzIfCRteYxqiCYS0cuShJtVsGL5Vlmsniy6I.jpg', 'paaww', NULL, '2025-07-05 17:37:24', '2025-07-08 18:45:28'),
(25, 'meyti', 'meyti24@gmail.com', NULL, '$2y$12$ht7jejLom8yrd4VHUT5y5.e2BIluzyOebjzTRFCgnRdRjzTxUCMLq', 'user', NULL, '-', NULL, '2025-07-08 05:02:35', '2025-07-11 04:15:52'),
(26, 'meyti24', 'meytieka@polinema.ac.id', NULL, '$2y$12$VBFzkdU6VU1visz3g5sJTOC/bjTA2vctc2BDfEkADWluY2m/pdLZG', 'user', NULL, '-', NULL, '2025-07-10 03:58:06', '2025-07-10 03:58:06'),
(30, 'Shovinas Hanun', 'shovinashanun@gmail.com', NULL, '$2y$12$I0Qzg9P8RF/FdDQQ0INPYO./Ixh6ub6QOqo4VSJGjRPrk/4YeWXHK', 'user', NULL, '-', NULL, '2025-07-12 14:44:22', '2025-07-12 14:44:22'),
(31, 'alvian7968', 'alvianfirdaus896@gmail.com', NULL, '$2y$12$NQH/qfcLXdNlcaulBqSLJeZP.vRdpqr7OomhG8bAqmxpBQpJXL7EK', 'user', NULL, '-', NULL, '2025-07-12 14:57:43', '2025-07-12 14:57:43'),
(32, 'Sir Lukas', 'lukasvalentino971@gmail.com', NULL, '$2y$12$1wGevjUQc61zE9HLc8ZT8OODCpqy0JnI7iZL713sOvEv0XXwEuN6i', 'user', 'avatars/XLhmrjQiFWJFr23yj9qRmNxwei9QLzkgOh4Vnq48.png', '-', NULL, '2025-07-12 15:27:20', '2025-07-13 14:00:48'),
(33, 'Azis Ilham Kurniawan', 'azisilhamkurniawan542@gmail.com', NULL, '$2y$12$.iSSRpbcKr2YQ0f/KsconemTzDP0Hk2Q809/hklb9nkkUWZGiFvpW', 'user', NULL, '-', NULL, '2025-07-12 18:03:29', '2025-07-12 18:03:29'),
(34, 'SYAIKHUL SHAFWAN R JAGO CTF', 'heymepoo@gmail.com', NULL, '$2y$12$3kJ3/xPE9tbHEy4vtpkQGuyZsLGVFajZNj9pnujZk3GAZ3FwKDlVG', 'user', 'avatars/7dikIFws6Paq6oGSblFCXEr1J0NklI7JLz6RrmMj.png', '-Alpha Tester', NULL, '2025-07-13 03:36:12', '2025-07-13 04:04:48'),
(35, 'IndriPutri', 'pindri289@gmail.com', NULL, '$2y$12$BbbxlQ5n6T/u75J08AgeEe25jvqBtx0v0IRRg6J3L8egC9sgPb8Km', 'user', 'avatars/d1nzN5HBFdhN9m4O3BjNdr3MefHa1iEfE826ozQ2.jpg', '-', NULL, '2025-07-13 03:37:11', '2025-07-13 03:41:36'),
(36, 'arhan0908', 'bintang135.bp@gmail.com', NULL, '$2y$12$pKDD6F0M/J.t4wGa.v/YJeGpjjm7bnpbhV8hnkcPuv2OUg1Pzx5qi', 'user', NULL, '-', NULL, '2025-07-13 03:54:20', '2025-07-13 03:54:20'),
(37, 'maidypj', 'maidyputri13@gmail.com', NULL, '$2y$12$rozy9e0BurYGR3esJ1TSw..HwgqvbkwkRLdPx7U.K7G0yYqjk6bnG', 'user', 'avatars/oK33FtlxF6dCvfHU7AyYbR5uER4AYids0Y3PWhu5.jpg', '-', NULL, '2025-07-13 04:02:18', '2025-07-13 05:35:04'),
(38, 'danirtg', 'febriandani00@gmail.com', NULL, '$2y$12$VPPy7VuKoUKBfGxgSXxtlO1eP3uytXEuNwrBYk/4ipMgh2Xey5OpG', 'user', NULL, '-', NULL, '2025-07-13 04:28:12', '2025-07-13 04:28:12'),
(39, 'Rendy Septian Pradana', 'rendy.septianp02@gmail.com', NULL, '$2y$12$1sI5m9vYxbNynxY3UhPSZup8y.pH/W5u6MyKp4zDvED7YgHsO9kwS', 'user', NULL, '-', NULL, '2025-07-13 05:28:14', '2025-07-13 05:28:14'),
(40, 'Tris', 'tris@gmail.com', NULL, '$2y$12$bG6ZQKFL6T576llaXWcUM.viaS6Xz78GMhT0V6lHNkP8OmqSVPzKq', 'user', NULL, '-', NULL, '2025-07-13 05:52:17', '2025-07-13 05:52:17'),
(41, 'ahmad', 'ahmad@gmail.com', NULL, '$2y$12$y1ZWCO3lsoTOsYOmffAzSuqexEeP8JDy9RhgmLitgahUkqRn9OgXO', 'user', NULL, '-', NULL, '2025-07-13 06:03:35', '2025-07-13 06:03:35'),
(42, 'admin', '2141720143@student.polinema.ac.id', NULL, '$2y$12$5yQZn1Uj9TJChIi4ZPXmpOfMsOQc02Rf2T7hqv.ikYYa.UfVShgTq', 'user', NULL, '-', NULL, '2025-07-13 06:53:52', '2025-07-13 06:53:52'),
(43, 'alimurrofid', 'alimurrofid77@gmail.com', NULL, '$2y$12$2JfTq/hrkD60avVihx6EBuxBN9SOHkp9.TW4N3qwFgu86hGgQONgC', 'user', NULL, '-', NULL, '2025-07-13 07:27:57', '2025-07-13 07:27:57'),
(44, 'Sabna', 'sabnadevi2409@gmail.com', NULL, '$2y$12$N96BlUHRkGDdOkUWVAcLWuNYpEOfFRGLlsXWEiy.ZKbTgJyHt0nC2', 'user', NULL, '-', NULL, '2025-07-13 08:51:16', '2025-07-13 08:51:16'),
(45, 'Iqbal Fatoni', 'mohiqbalfatoni10@gmail.com', NULL, '$2y$12$ewHzP7mmVT3XxiWOPNZecefuyicDux8G.NaGIxqgnXisRyDfAaStO', 'user', 'avatars/1Oe8dkwK1i8AcCrNwmiLGbFACTVueyfv4t4q5nWs.jpg', '-', NULL, '2025-07-13 08:57:09', '2025-07-13 08:57:59'),
(46, 'supermeng', 'test@gmail.com', NULL, '$2y$12$0QS27bvy1TBDJzTVWzt0eOLxaSj/GUd7PVHsf29LOzURbuis/em3u', 'user', NULL, '-', NULL, '2025-07-13 11:36:54', '2025-07-13 11:36:54'),
(47, 'cak_suku', 'ilzammulkhaq85@gmail.com', NULL, '$2y$12$mlB24EWMc6wEYTkZfuORGube4KWWdvrGMV7R5XipZ95MrLYvA1zSO', 'user', NULL, '-', NULL, '2025-07-13 12:38:45', '2025-07-15 05:58:52'),
(48, 'sukma', 'sukmagladysv@gmail.com', NULL, '$2y$12$R0duvZF.pCkCjrFOR0z0yO0yL9/MLeP0Dvr7WAGJNFFtSrgy7AzVC', 'user', NULL, '-', NULL, '2025-07-13 12:39:00', '2025-07-13 12:39:00'),
(49, 'Mellitya', '2141720018@student.polinema.ac.id', NULL, '$2y$12$S4xxA/qHJmhwGQsWV77JaeDkUNszokOMID30N4sAnowpnpTpx8dEC', 'user', NULL, '-', NULL, '2025-07-13 12:54:42', '2025-07-13 12:54:42'),
(50, 'Rizaldy', 'alirizaldy357@gmail.com', NULL, '$2y$12$fTeog4CBBMJd/vipBESOee43wViMLeWv9WTSxKx1oXUt1.4p3DO0u', 'user', NULL, '-', NULL, '2025-07-13 13:07:55', '2025-07-13 13:07:55'),
(51, 'Tris', 'trisinus@gmail.com', NULL, '$2y$12$ntwd9L.gq1NMB/qMBOLsoeyT.NfG9Imiy5GwJPad41fynt5X7KdfC', 'user', NULL, '-', NULL, '2025-07-13 14:00:55', '2025-07-13 14:00:55'),
(52, 'Agilar Gumilar', '2141720106@student.polinema.ac.id', NULL, '$2y$12$wBXn6oF4cY6t/gyh0t5dau4NVHsMH8GM75LnJL0vYmfW.NBCpSV.W', 'user', NULL, '-', NULL, '2025-07-13 16:05:55', '2025-07-13 16:05:55'),
(53, 'Arya', '2141720207@student.polinema.ac.id', NULL, '$2y$12$z5o.xi2/HlyDCHbo0f8orehRoSNrzng2lyTGZJdx/koDP/blOIYtm', 'user', NULL, '-', NULL, '2025-07-14 04:01:28', '2025-07-14 04:01:28'),
(54, 'faizallivai', 'faizallivai@gmail.com', NULL, '$2y$12$mIy40yppPYBIXxGDufZTWOFSFh38a89gX2sS6LH0OLSN/VOyGIlgK', 'user', NULL, '-', NULL, '2025-07-14 06:33:08', '2025-07-14 06:33:08'),
(55, 'as', 'as@gmail.com', NULL, '$2y$12$yhIWuIYE8BSF0w6hILuBVOPzqiipUXYLXzIi/E.eOn6xb3mq6hwM.', 'user', NULL, '-', NULL, '2025-07-14 12:02:57', '2025-07-14 12:02:57'),
(56, 'joe', 'joe@example.com', NULL, '$2y$12$u/4S0vg0vmxXcR8FeFfXfuECf5DqEoSlQvCskWRsEpcoHJeDywvfa', 'user', NULL, '-', NULL, '2025-07-15 05:28:56', '2025-07-15 05:28:56'),
(57, 'Brilliyand', 'brilliyandnoval@gmail.com', NULL, '$2y$12$eFtG6z7PIn.Ts/xdkowvuOfIo8t0JREo/irB0Mvrv0vcJDJKILg2W', 'user', NULL, '-', NULL, '2025-07-15 05:40:53', '2025-07-15 05:40:53'),
(58, 'revenclaw', 'revenclaw248@gmail.com', NULL, '$2y$12$fgJJCipV0It84xJXhzogBOjMzdz4Jf5s8J3zOEgrxBkWvJzBLRH/q', 'user', NULL, '-', NULL, '2025-07-15 06:23:48', '2025-07-15 06:23:48'),
(59, 'nadi', 'nadi@gmail.com', NULL, '$2y$12$zi7zR/uDTFBkhKNAa2xu/OSceOdktggutemlHtSSmTFTR5GpK50aC', 'user', 'avatars/dm3G9sggMYHg0Fq8gpQ2dMTckLn3FMHYY0I7wxWr.png', '-', NULL, '2025-07-15 06:27:56', '2025-07-15 06:30:37'),
(60, 'Iqbal', 'tawakaliqbal576@gmail.com', NULL, '$2y$12$uJ8h0Vzl40T9nor.BQsy8eeFTX/2sV4iQ/0cMlpJNcZdZlA2xdVZ2', 'user', NULL, '-', NULL, '2025-07-15 09:18:49', '2025-07-15 09:18:49'),
(61, 'Paaww', 'fawwazpsr@gmail.com', NULL, '$2y$12$fMERCR/Tn7moX3AsNPlPa.gDK.49wUBX/.WncyEyCGXXvKySMw0U.', 'user', NULL, '-', NULL, '2025-07-15 10:00:51', '2025-07-15 10:00:51'),
(62, 'caca', '2141720017@student.polinema.ac.id', NULL, '$2y$12$XhGLqECsB1bEI93Pus2RwOVlfpdMg2PeCTQ.kWD2Tc.ImtgM4puRa', 'user', NULL, '-', NULL, '2025-07-15 14:27:30', '2025-07-15 14:27:30'),
(63, 'caca', 'marcyalvina@gmail.com', NULL, '$2y$12$Vgti9AukbSBzyg2T3Dg33.os/8JJU81IZw7gw2JkIHWh6KgEMHHji', 'user', NULL, '-', NULL, '2025-07-15 14:28:12', '2025-07-15 14:28:12'),
(64, 'Raden Rizki', 'rizkiraden616@gmail.com', NULL, '$2y$12$WqMbWZ/w3C03b97Gr/06beFJx4E.b5UGV7zZ2FbH3J4I4M.zmwMGO', 'user', NULL, '-', NULL, '2025-07-15 14:52:04', '2025-07-15 14:52:04'),
(65, 'lourenzer', '2131710044@student.polinema.ac.id', NULL, '$2y$12$WUzBoNxq0KXHAWPzAJvLUuuBz9FHHsYd.NeVe1qPCIk/etvjwvBpO', 'user', NULL, '-', NULL, '2025-07-16 03:07:29', '2025-07-16 03:07:29'),
(66, 'Risma', 'ikarisma577@gmail.com', NULL, '$2y$12$SH6HhQY5Siya6n67UiNWcORziMREbIKHdM3hRjL7uZLhWbW8a/./m', 'user', NULL, '-', NULL, '2025-07-16 05:07:01', '2025-07-16 05:07:01'),
(67, 'intandhayu', 'dhayuintan@gmail.com', NULL, '$2y$12$Mk.hBmsvnrhulPymf1qFWOMUXW77WZTpTknptKOHOnOGMhi00.DIe', 'user', NULL, '-', NULL, '2025-07-16 10:56:21', '2025-07-16 10:56:21'),
(68, 'nat', 'nat@gmail.com', NULL, '$2y$12$0f4/oxSxQ8Xxk4MyBnBr..ewh7sochqMlUOdhHc4zAMoXrZu82Xy6', 'user', NULL, '-', NULL, '2025-07-16 11:34:35', '2025-07-16 11:34:35'),
(69, 'dio', 'maulidio1234@gmail.com', NULL, '$2y$12$GvZMNTpenU0HFy4BZN.slenXPF7jmym8OA5ae2tD8n0sIPLqHissa', 'user', NULL, '-', NULL, '2025-07-17 03:35:55', '2025-07-17 03:35:55'),
(70, 'Faw', 'faw@mail.com', NULL, '$2y$12$nKbux6PNB0sCKss.hOBE4uAlTT9FNLSE1bMb5emu7n.3G4dzixtu2', 'user', NULL, '-', NULL, '2025-08-04 03:46:21', '2025-08-04 03:46:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_announcement`
--
ALTER TABLE `m_announcement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_m_announcement_users` (`user_id`);

--
-- Indexes for table `m_categories`
--
ALTER TABLE `m_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_challenges`
--
ALTER TABLE `m_challenges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_m_challenges_m_categories` (`category_id`),
  ADD KEY `fk_user_challenge` (`user_id`);

--
-- Indexes for table `m_competitions`
--
ALTER TABLE `m_competitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_competitions_user` (`user_id`);

--
-- Indexes for table `m_learning`
--
ALTER TABLE `m_learning`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `t_competition_details`
--
ALTER TABLE `t_competition_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK__m_competition` (`competition_id`);

--
-- Indexes for table `t_competition_submissions`
--
ALTER TABLE `t_competition_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_t_competition_submissions_m_competition` (`competition_id`),
  ADD KEY `FK_t_competition_submissions_t_competition_detail` (`competition_detail_id`),
  ADD KEY `FK_t_competition_submissions_users` (`user_id`);

--
-- Indexes for table `t_learning_detail`
--
ALTER TABLE `t_learning_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_t_learning_detail_m_learning` (`learning_id`);

--
-- Indexes for table `t_submissions`
--
ALTER TABLE `t_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_t_submissions_users` (`user_id`),
  ADD KEY `FK_t_submissions_m_challenges` (`challenge_id`);

--
-- Indexes for table `t_user_stats`
--
ALTER TABLE `t_user_stats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_user_stats_users` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `m_announcement`
--
ALTER TABLE `m_announcement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `m_categories`
--
ALTER TABLE `m_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `m_challenges`
--
ALTER TABLE `m_challenges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=126;

--
-- AUTO_INCREMENT for table `m_competitions`
--
ALTER TABLE `m_competitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `m_learning`
--
ALTER TABLE `m_learning`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_competition_details`
--
ALTER TABLE `t_competition_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `t_competition_submissions`
--
ALTER TABLE `t_competition_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `t_learning_detail`
--
ALTER TABLE `t_learning_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `t_submissions`
--
ALTER TABLE `t_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=212;

--
-- AUTO_INCREMENT for table `t_user_stats`
--
ALTER TABLE `t_user_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `m_announcement`
--
ALTER TABLE `m_announcement`
  ADD CONSTRAINT `FK_m_announcement_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `m_challenges`
--
ALTER TABLE `m_challenges`
  ADD CONSTRAINT `FK_m_challenges_m_categories` FOREIGN KEY (`category_id`) REFERENCES `m_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_user_challenge` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `m_competitions`
--
ALTER TABLE `m_competitions`
  ADD CONSTRAINT `fk_competitions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `t_competition_details`
--
ALTER TABLE `t_competition_details`
  ADD CONSTRAINT `FK__m_competition` FOREIGN KEY (`competition_id`) REFERENCES `m_competitions` (`id`);

--
-- Constraints for table `t_competition_submissions`
--
ALTER TABLE `t_competition_submissions`
  ADD CONSTRAINT `FK_t_competition_submissions_m_competition` FOREIGN KEY (`competition_id`) REFERENCES `m_competitions` (`id`),
  ADD CONSTRAINT `FK_t_competition_submissions_t_competition_detail` FOREIGN KEY (`competition_detail_id`) REFERENCES `t_competition_details` (`id`),
  ADD CONSTRAINT `FK_t_competition_submissions_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `t_learning_detail`
--
ALTER TABLE `t_learning_detail`
  ADD CONSTRAINT `FK_t_learning_detail_m_learning` FOREIGN KEY (`learning_id`) REFERENCES `m_learning` (`id`);

--
-- Constraints for table `t_submissions`
--
ALTER TABLE `t_submissions`
  ADD CONSTRAINT `FK_t_submissions_m_challenges` FOREIGN KEY (`challenge_id`) REFERENCES `m_challenges` (`id`),
  ADD CONSTRAINT `FK_t_submissions_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `t_user_stats`
--
ALTER TABLE `t_user_stats`
  ADD CONSTRAINT `FK_user_stats_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
