<?php
// 1. Koneksi langsung di dalam file agar mandiri
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_suara_doa";

$koneksi = mysqli_connect($host, $user, $pass);

// Buat database jika belum ada
mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS $db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
mysqli_select_db($koneksi, $db);

// Buat tabel jika belum ada
$buat_tabel = "CREATE TABLE IF NOT EXISTS `tabel_doa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_doa` VARCHAR(100) NOT NULL,
  `teks_arab` TEXT NOT NULL,
  `teks_latin` TEXT NOT NULL,
  `arti_indonesia` TEXT NOT NULL,
  `audio_file` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($koneksi, $buat_tabel);

// Kosongkan tabel dulu agar tidak duplikat saat di-refresh
mysqli_query($koneksi, "TRUNCATE TABLE `tabel_doa`");

// 2. Data 20 Doa Lengkap
$sql = "INSERT INTO `tabel_doa` (`id`, `nama_doa`, `teks_arab`, `teks_latin`, `arti_indonesia`, `audio_file`) VALUES
(1, 'Doa Sebelum Tidur', 'بِاسْمِكَ اللّٰهُمَّ اَحْيَا وَبِاسْمِكَ اَمُوْتُ', 'Bismika allahumma ahya wa bismika amut', 'dengan namamu ya allah aku hidup dan dengan namamu aku mati', 'doa_sebelum_tidur.mp3'),
(2, 'Doa Bangun Tidur', 'اَلْحَمْدُ لِلّٰهِ الَّذِىْ اَحْيَانَا بَعْدَمَا اَمَاتَنَا وَاِلَيْهِ النُّشُوْرُ', 'Alhamdulillahil ladzi ahyana ba''da ma amatana wa ilaihin nusyur', 'segala puji bagi allah yang telah menghidupkan kami setelah mematikan kami dan kepada nyalah kami kembali', '2_bangun_tidur.mp3'),
(3, 'Doa Sebelum Makan', 'اَللّٰهُمَّ بَارِكْ لَنَا فِيْمَا رَزَقْتَنَا وَقِنَا عَذَابَ النَّارِ', 'Allahumma barik lana fima razaqtana waqina ''adzaban nar', 'ya allah berkahilah kami dalam rezeki yang telah engkau berikan kepada kami dan peliharalah kami dari siksa api neraka', '3_sebelum_makan.mp3'),
(4, 'Doa Sesudah Makan', 'اَلْحَمْدُ لِلّٰهِ الَّذِىْ اَطْعَمَنَا وَسَقَانَا وَجَعَلَنَا مُسْلِمِيْنَ', 'Alhamdulillahil ladzi ath''amana wa saqana wa ja''alana muslimin', 'segala puji bagi allah yang telah memberi kami makan dan minum serta menjadikan kami orang orang muslim', '4_sesudah_makan.mp3'),
(5, 'Doa Sebelum Masuk Kamar Mandi', 'اَللّٰهُمَّ اِنِّىْ اَعُوْذُبِكَ مِنَ الْخُبُثِ وَالْخَبَائِثِ', 'Allahumma inni a''udzubika minal khubutsi wal khabaits', 'ya allah aku memohon perlindungan kepada mu dari godaan setan laki laki dan setan perempuan', '5_masuk_wc.mp3'),
(6, 'Doa Setelah Keluar dari Kamar Mandi', 'غُفْرَانَكَ الْحَمْدُ لِلّٰهِ الَّذِىْ اَذْهَبَ عَنِّى الْاَذٰى وَعَافَانِيْ', 'Ghufranakal hamdu lillahil ladzi adzhaba ''annil adza wa ''afani', 'dengan mengharap ampunan mu segala puji bagi allah yang telah menghilangkan penyakit dari tubuhku dan menjaga kesehatanku', '6_keluar_wc.mp3'),
(7, 'Doa Sebelum Belajar', 'رَبِّ زِدْنِيْ عِلْمًا وَارْزُقْنِيْ فَهْمًا', 'Rabbi zidni ''ilman warzuqni fahman', 'ya tuhanku tambahkanlah kepadaku ilmu dan berilah aku karunia untuk memahaminya', '7_sebelum_belajar.mp3'),
(8, 'Doa Sesudah Belajar', 'اَللّٰهُمَّ اِنِّى اِسْتَوْدِعُكَ مَا عَلَّمْتَنِيْهِ فَارْدُدْهُ اِلَيَّ عِنْدَ حَاجَتِىْ وَلاَ تَنْسَنِيْهِ', 'Allahumma inni istaudi''uka ma ''allamtanihi fardudhu ilayya ''inda hajati wala tansanihi', 'ya allah sesungguhnya aku titipkan kepada mu apa yang telah engkau ajarkan kepadaku maka kembalikanlah ia kepadaku saat aku membutuhkannya dan janganlah engkau pusingkan aku darinya', '8_sesudah_belajar.mp3'),
(9, 'Doa Untuk Kedua Orang Tua', 'رَبِّ اغْفِرْ لِيْ وَلِوَالِدَيَّ وَارْحَمْهُمَا كَمَا رَبَّيَانِيْ صَغِيْرًا', 'Rabbighfir li waliwalidayya warhamhuma kama rabbayani saghira', 'ya tuhanku ampunilah dosaku dan dosa kedua orang tuaku dan sayangilah mereka sebagaimana mereka menyayangiku di waktu kecil', '9_orang_tua.mp3'),
(10, 'Doa Bercermin', 'اَللّٰهُمَّ كَمَا حَسَّنْتَ خَلْقِيْ فَحَسِّنْ خُلُقِيْ', 'Allahumma kama hassanta khalqi fahassin khuluqi', 'ya allah sebagaimana engkau telah memperindah kejadianku maka perindahlah pula akhlakku', '10_bercermin.mp3'),
(11, 'Doa Sebelum Masuk Rumah', 'اَللّٰهُمَّ اِنِّىْ اَسْأَلُكَ خَيْرَ الْمَوْلِجِ وَخَيْرَ الْمَخْرَجِ بِسْمِ اللّٰهِ وَلَجْنَا وَبِسْمِ اللّٰهِ خَرَجْنَا وَعَلَى اللّٰهِ رَبِّنَا تَوَكَّلْنَا', 'Allahumma inni as''aluka khairal mauliji wa khairal makhraji bismillahi walajna wa bismillahi kharajna wa ''alallahi rabbina tawakkalna', 'ya allah aku memohon kepada mu kebaikan tempat masuk dan kebaikan tempat keluar dengan nama allah kami masuk dan dengan nama allah kami keluar dan kepada allah tuhan kami kami berserah diri', '11_masuk_rumah.mp3'),
(12, 'Doa Keluar Rumah', 'بِسْمِ اللّٰهِ تَوَكَّلْتُ عَلَى اللّٰهِ لاَحَوْلَ وَلاَقُوَّةَ اِلاَّ بِاللّٰهِ', 'Bismillahi tawakkaltu ''alallahi la hawla wala quwwata illa billah', 'dengan nama allah aku berserah diri kepada allah tiada daya dan upaya melainkan dengan pertolongan allah', '12_keluar_rumah.mp3'),
(13, 'Doa Bepergian', 'سُبْحَانَ الَّذِىْ سَخَّرَلَنَا هٰذَا وَمَا كُنَّا لَهُ مُقْرِنِيْن وَاِنَّا اِلٰى رَبِّنَا لَمُنْقَلِبُوْنَ', 'Subhanal ladzi sakhkhara lana hadza wama kunna lahu muqrinin wa inna ila rabbina lamunqalibun', 'maha suci allah yang telah menundukkan semua ini bagi kami padahal kami sebelumnya tidak mampu menguasainya dan sesungguhnya kami akan kembali kepada tuhan kami', '13_bepergian.mp3'),
(14, 'Doa Saat Memakai Pakaian', 'اَلْحَمْدُ لِلّٰهِ الَّذِىْ كَسَانِىْ هٰذَا وَرَزَقَنِيْهِ مِنْ غَيْرِ حَوْلٍ مِنِّىْ وَلاَقُوَّةٍ', 'Alhamdulillahil ladzi kasani hadza wa razaqanihi min ghairi hawlin minni wala quwwah', 'segala puji bagi allah yang telah memakaikan pakaian ini kepadaku dan memberi rezeki tanpa daya dan kekuatan dari diriku', '14_memakai_pakaian.mp3'),
(15, 'Doa Saat Memakai Pakaian Baru', 'اَللّٰهُمَّ لَكَ الْحَمْدُ اَنْتَ كَسَوْتَنِيْهِ اَسْأَلُكَ خَيْرَهُ وَخَيْرَ مَا صُنِعَ لَهُ وَاَعُوْذُبِكَ مِنْ شَرِّهِ وَشَرِّ مَاعُنِعَ لَهُ', 'Allahumma lakal hamdu anta kasautanihi as''aluka khairahu wa khaira ma suni''a lahu wa a''udzubika min syarrihi wa syarri ma suni''a lahu', 'ya allah segala puji bagi mu engkau yang telah memakaikan pakaian ini kepadaku aku memohon kepada mu kebaikannya dan kebaikan dari tujuan dibuatnya dan aku berlindung kepada mu dari keburukannya dan keburukan tujuan dibuatnya', '15_pakaian_baru.mp3'),
(16, 'Doa Ketika Turun Hujan', 'اَللّٰهُمَّ صَيِّبًا نَافِعًا', 'Allahumma shayyiban nafi''an', 'ya allah turunkanlah pada kami hujan yang bermanfaat', '16_turun_hujan.mp3'),
(17, 'Doa Ketika Mendengar Petir', 'سُبْحَانَ الَّذِىْ يُسَبِّحُ الرَّعْدُ بِحَمْدِهِ وَالْمَلَائِكَةُ مِنْ خِيْفَتِهِ', 'Subhanal ladzi yusabbihur ra''du bihamdihi wal malaikatu min khifatih', 'maha suci allah yang petir bertasbih dengan memuji nya begitu juga para malaikat karena takut kepada nya', 'doa_mendengar_petir.mp3'),
(18, 'Doa Niat Sebelum Wudhu', 'بِسْمِ اللّٰهِ الْعَظِيْمِ وَالْحَمْدُ لِلّٰهِ عَلَى دِيْنِ الْاِسْلاَمِ', 'Bismilahil ''adzimi walhamdulillahi ''ala dinil islam', 'dengan nama allah yang maha agung dan segala puji bagi allah atas agama islam', '18_sebelum_wudhu.mp3'),
(19, 'Doa Setelah Wudhu', 'اَشْهَدُ اَنْ لاَ اِلٰهَ اِلاَّ اللّٰهُ وَحْدَهُ لاَشَرِيْكَ لَهُ وَاَشْهَدُ اَنَّ مُحَمَّدًا عَبْدُهُ وَرَسُوْلُهُ اَللّٰهُمَّ اجْعَلْنِيْ مِنَ التَّوَّابِيْنَ وَاجْعَلْنِيْ مِنَ الْمُتَطَهِّرِيْنَ', 'Asyhadu alla ilaha illallahu wahdahu la syarika lahu wa asyhadu anna muhammadan ''abduhu wa rasuluhu allahummaj ''alni minat tawwabina waj''alni minal mutathahhirin', 'aku bersaksi tiada tuhan selain allah yang maha esa tiada sekutu bagi nya dan aku bersaksi bahwa muhammad adalah hamba dan utusan nya ya allah jadikanlah aku termasuk orang orang yang bertaubat dan jadikanlah aku termasuk orang orang yang menyucikan diri', '19_setelah_wudhu.mp3'),
(20, 'Doa Selamat Dunia Akhirat', 'رَبَّنَا اٰتِنَا فِى الدُّنْيَا حَسَنَةً وَفِى الْاٰخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ', 'Rabbana atina fid dunya hasanataw wa fil akhirati hasanataw waqina ''adzaban nar', 'ya tuhan kami berilah kami kebaikan di dunia dan kebaikan di akhirat dan lindungilah kami dari siksaan api neraka', '20_selamat.mp3')";

if (mysqli_query($koneksi, $sql)) {
    echo "<h2 style='color:green; font-family:sans-serif;'>🎉 Mantap Dinda! Database, Tabel, dan 20 Data Doa BERHASIL dibuat secara otomatis tanpa phpMyAdmin!</h2>";
    echo "<p>Silakan lanjut ke tahap berikutnya.</p>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>