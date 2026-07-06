<?php
session_start();
include 'koneksi.php';

// Ambil data 20 doa dari database phpMyAdmin secara berurutan
$query = "SELECT * FROM tabel_doa ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

$daftar_doa = [];
while ($row = mysqli_fetch_assoc($result)) {
    $daftar_doa[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Doa - Mode Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #16a085 0%, #2c3e50 100%);
            color: white;
            border-radius: 0 0 30px 30px;
            padding: 50px 20px;
        }
        .card-doa {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-doa:hover {
            transform: translateY(-5px);
        }
        .teks-arab {
            font-family: 'Amiri', 'Lateef', 'Scheherazade', 'Times New Roman', serif;
            font-size: 2.1rem;
            font-weight: 500;
            color: #2d3748;
            direction: rtl;
            line-height: 1.8;
        }
        .btn-suara {
            background-color: #16a085;
            color: white;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-suara:hover {
            background-color: #148f77;
            color: white;
        }
        .btn-suara.playing {
            background-color: #e67e22 !important;
            color: white;
        }
        .btn-suara.playing:hover {
            background-color: #d35400 !important;
        }
        .action-box-bottom {
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: 0 auto;
        }
        .btn-navigasi {
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="hero-section text-center mb-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Menu Belajar Doa Anak</h1>
        <p class="lead opacity-75 mb-0">Yuk pelajari dan hafalkan 20 doa harian di bawah ini sebelum menguji kemampuanmu!</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <?php foreach ($daftar_doa as $row): ?>
            <div class="col-md-6 d-flex align-items-stretch">
                <div class="card card-doa w-100 p-4 d-flex flex-column">
                    <div class="mb-3">
                        <span class="badge bg-success mb-2">Doa Ke-<?= $row['id']; ?></span>
                        <h5 class="fw-bold text-dark"><?= htmlspecialchars($row['nama_doa']); ?></h5>
                    </div>
                    
                    <div class="my-2 text-end">
                        <p class="teks-arab"><?= htmlspecialchars($row['teks_arab']); ?></p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1"><em>Lafal Latin:</em></small>
                        <p class="text-secondary small fw-medium"><?= htmlspecialchars($row['teks_latin']); ?></p>
                    </div>

                    <div class="mb-4">
                        <small class="text-muted d-block mb-1"><em>Artinya:</em></small>
                        <p class="text-dark small"><?= htmlspecialchars($row['arti_indonesia']); ?></p>
                    </div>

                    <div class="mt-auto">
                        <button id="btn-doa-<?= $row['id']; ?>" class="btn btn-suara btn-sm w-100 py-2" onclick="toggleSuara(this, '<?= addslashes($row['teks_latin']); ?>', '<?= $row['audio_file']; ?>')">🔊 Dengarkan Suara Doa</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <div class="action-box-bottom">
            <h5 class="fw-bold text-dark mb-2">Hebat! Sudah Selesai Belajar?</h5>
            <p class="text-muted small mb-4">Jika kamu sudah mendengarkan dan menghafal seluruh doa di atas, yuk uji kemampuan hafalanmu atau kembali ke menu utama.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="index.php" class="btn btn-navigasi btn-secondary px-4">Kembali ke Beranda</a>
                <a href="kuis.php" class="btn btn-navigasi btn-warning text-dark px-4">Mulai Kuis Ujian Hafalan</a>
            </div>
        </div>
    </div>
</div>

<script>
let audioAktif = null;
let tombolAktif = null;
let menggunakanSpeech = false;

function resetTombolLama() {
    if (tombolAktif !== null) {
        tombolAktif.classList.remove('playing');
        tombolAktif.innerHTML = "🔊 Dengarkan Suara Doa";
    }
}

function toggleSuara(btn, teks, namaFileMP3) {
    if (tombolAktif === btn) {
        if (menggunakanSpeech) {
            window.speechSynthesis.cancel();
        } else if (audioAktif !== null) {
            audioAktif.pause();
            audioAktif.currentTime = 0;
        }
        resetTombolLama();
        tombolAktif = null;
        audioAktif = null;
        return;
    }

    if (tombolAktif !== null) {
        if (menggunakanSpeech) {
            window.speechSynthesis.cancel();
        } else if (audioAktif !== null) {
            audioAktif.pause();
            audioAktif.currentTime = 0;
        }
        resetTombolLama();
    }

    tombolAktif = btn;
    tombolAktif.classList.add('playing');
    tombolAktif.innerHTML = "⏸️ Berhentikan Suara Doa";

    if (namaFileMP3 !== "") {
        menggunakanSpeech = false;
        audioAktif = new Audio('audio/' + namaFileMP3);
        audioAktif.play();

        audioAktif.onended = function() {
            resetTombolLama();
            tombolAktif = null;
            audioAktif = null;
        };
    } else {
        menggunakanSpeech = true;
        window.speechSynthesis.cancel();
        
        let speech = new SpeechSynthesisUtterance(teks);
        speech.lang = 'id-ID'; 
        speech.rate = 0.9;
        
        speech.onend = function() {
            resetTombolLama();
            tombolAktif = null;
            audioAktif = null;
        };

        window.speechSynthesis.speak(speech);
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>