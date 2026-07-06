<?php
session_start();
include 'koneksi.php';

// PERBAIKAN: Mengambil data dari 'tbl_skor' dan diurutkan berdasarkan skor tertinggi (DESC)
// Catatan: Jika nanti eror kolom tidak ditemukan, pastikan nama kolom di phpMyAdmin kamu adalah 'nama' dan 'skor'
$query = "SELECT * FROM tbl_skor ORDER BY skor DESC LIMIT 10";
$hasil = mysqli_query($koneksi, $query);

if (!$hasil) {
    die("Eror query database: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Doa - Papan Peringkat</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #16a085, #2c3e50);
            min-height: 100vh;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
        }
        .leaderboard-card {
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .table-leaderboard thead {
            background-color: #16a085;
            color: white;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            
            <!-- Tombol Navigasi -->
            <div class="mb-3 d-flex justify-content-between">
                <a href="belajar.php" class="btn btn-light shadow-sm">⬅️ Kembali Belajar</a>
                <a href="ujian.php" class="btn btn-warning shadow-sm fw-bold">🎮 Ujian Lagi</a>
            </div>

            <div class="leaderboard-card p-4 text-start">
                <h2 class="text-center mb-4 text-success fw-bold">🏆 Papan Peringkat Kuis Doa</h2>
                
                <?php if (isset($_GET['selesai'])): ?>
                    <div class="alert alert-success text-center fw-bold animate__animated animate__bounceIn">
                        🎉 Selamat! Kamu sudah menyelesaikan ujian! Namamu sudah dicatat di papan peringkat.
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover table-striped table-leaderboard align-middle text-center">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Peringkat</th>
                                <th style="text-align: left; padding-left: 20px;">Nama Anak</th>
                                <th style="width: 25%;">Skor Kuis</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($hasil)): 
                                // Variasi ikon juara untuk 3 besar
                                $medali = $no;
                                if ($no == 1) $medali = "🥇";
                                if ($no == 2) $medali = "🥈";
                                if ($no == 3) $medali = "🥉";
                            ?>
                                <tr>
                                    <td class="fw-bold fs-5"><?= $medali; ?></td>
                                    <!-- Menyesuaikan pemanggilan kolom nama (gunakan sesuai nama kolom di phpMyAdmin kamu) -->
                                    <td style="text-align: left; padding-left: 20px;" class="fw-bold text-dark">
                                        <?= htmlspecialchars($row['nama_lengkap']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success px-3 py-2 fs-6"><?= htmlspecialchars($row['skor']); ?> Poin</span>
                                    </td>
                                </tr>
                            <?php 
                                $no++;
                            endwhile; 
                            
                            if (mysqli_num_rows($hasil) == 0) {
                                echo "<tr><td colspan='3' class='text-muted py-4'>Belum ada data skor kuis. Yuk jadi yang pertama!</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>