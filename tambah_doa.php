<?php
// 1. KONEKSI KE DATABASE (Sesuaikan nama database kamu jika berbeda)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_suara_doa"; // Sesuaikan dengan nama DB yang dibuat oleh buat_data.php

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. PROSES BACKEND INPUT DATA (CREATE) VIA METHOD POST
$pesan = "";
if (isset($_POST['submit'])) {
    // Mengambil data dari form input dan melakukan sanitasi string
    $nama_doa       = mysqli_real_escape_string($koneksi, $_POST['nama_doa']);
    $teks_arab       = mysqli_real_escape_string($koneksi, $_POST['teks_arab']);
    $teks_latin      = mysqli_real_escape_string($koneksi, $_POST['teks_latin']);
    $arti_indonesia  = mysqli_real_escape_string($koneksi, $_POST['arti_indonesia']);
    $file_audio      = mysqli_real_escape_string($koneksi, $_POST['file_audio']);

    // Query SQL Insert Data ke dalam tabel
    // Sesuaikan nama tabel kamu (misal: 'daftar_doa' atau 'doa')
    $query = "INSERT INTO daftar_doa (nama_doa, teks_arab, teks_latin, arti_indonesia, file_audio) 
              VALUES ('$nama_doa', '$teks_arab', '$teks_latin', '$arti_indonesia', '$file_audio')";

    if (mysqli_query($koneksi, $query)) {
        $pesan = "<div class='alert alert-success'>✨ Mantap Dinda! Data doa baru berhasil ditambahkan ke database!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Gagal menambah data: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Doa - Tambah Data Doa</title>
    <!-- Bootstrap 5 CSS untuk Tampilan Menarik -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #16a085, #2c3e50);
            min-height: 100vh;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <!-- Tombol Kembali ke Menu Belajar -->
            <a href="belajar.php" class="btn btn-light mb-3">⬅️ Kembali ke Menu Belajar</a>

            <div class="card p-4">
                <h3 class="text-center mb-4 text-success font-weight-bold">📝 Form Input Data Doa Baru</h3>
                
                <!-- Menampilkan notifikasi sukses/gagal -->
                <?= $pesan; ?>

                <!-- FORM INPUT -->
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Doa</label>
                        <input type="text" name="nama_doa" class="form-gradient form-control" placeholder="Contoh: Doa Sebelum Tidur" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teks Arab</label>
                        <input type="text" name="teks_arab" class="form-control" placeholder="Masukkan teks arab di sini" required style="direction: rtl; font-size: 1.2rem;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teks Latin</label>
                        <input type="text" name="teks_latin" class="form-control" placeholder="Contoh: Bismika allahumma ahya..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Arti Indonesia</label>
                        <textarea name="arti_indonesia" class="form-control" rows="2" placeholder="Masukkan arti doa harian..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File Audio (.mp3)</label>
                        <input type="text" name="file_audio" class="form-control" placeholder="Kosongkan jika ingin memakai fitur Google Speech otomatis">
                        <small class="text-muted">*Jika ada file mp3 fisiknya, ketik nama filenya (misal: doa_tidur.mp3)</small>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" name="submit" class="btn btn-success btn-lg">💾 Simpan Data Doa</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>