<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Penilaian Mahasiswa</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<?php
// ================= DEFAULT =================
$cardClass = "card shadow";
$btnClass  = "btn btn-primary";
$alert     = "";
$showResult = false;

// ================= PROSES =================
if (isset($_POST['proses'])) {

    $nama  = trim($_POST['nama']);
    $nim   = trim($_POST['nim']);
    $absen = $_POST['kehadiran'];
    $tugas = $_POST['tugas'];
    $uts   = $_POST['uts'];
    $uas   = $_POST['uas'];

    // ===== VALIDASI 1: Nama & NIM kosong =====
    if ($nama == "" || $nim == "") {
        $alert = "
        <div class='alert alert-danger mt-3'>
            Kolom <strong>Nama</strong> dan <strong>NIM</strong> harus diisi!
        </div>";
    }

    // ===== VALIDASI 2: Semua kolom belum diisi =====
    elseif (
        $absen === "" ||
        $tugas === "" ||
        $uts === "" ||
        $uas === ""
    ) {
        $alert = "
        <div class='alert alert-danger mt-3'>
            Semua kolom harus diisi!
        </div>";
    }

    // ===== JIKA LOLOS VALIDASI =====
    else {

        // Hitung Nilai Akhir
        $nilaiAkhir =
            ($absen * 0.10) +
            ($tugas * 0.20) +
            ($uts   * 0.30) +
            ($uas   * 0.40);

        // Grade
        if ($nilaiAkhir >= 85) $grade = "A";
        elseif ($nilaiAkhir >= 70) $grade = "B";
        elseif ($nilaiAkhir >= 55) $grade = "C";
        elseif ($nilaiAkhir >= 40) $grade = "D";
        else $grade = "E";

        // Status Kelulusan
        if (
            $nilaiAkhir >= 60 &&
            $absen > 70 &&
            $tugas >= 40 &&
            $uts >= 40 &&
            $uas >= 40
        ) {
            $status = "LULUS";
            $cardClass = "card border-success shadow";
            $btnClass  = "btn btn-success";
        } else {
            $status = "TIDAK LULUS";
            $cardClass = "card border-danger shadow";
            $btnClass  = "btn btn-danger";
        }

        $showResult = true;
    }
}
?>

<body>
<div class="container mt-5 mb-5 px-5">
    <div class="<?= $cardClass ?>">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Form Penilaian Mahasiswa</h4>
        </div>

        <div class="card-body">

            <!-- FORM -->
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Masukkan Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Masukkan NIM</label>
                    <input type="text" name="nim" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Kehadiran (10%)</label>
                    <input type="number" name="kehadiran" class="form-control" min="0" max="100">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Tugas (20%)</label>
                    <input type="number" name="tugas" class="form-control" min="0" max="100">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai UTS (30%)</label>
                    <input type="number" name="uts" class="form-control" min="0" max="100">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai UAS (40%)</label>
                    <input type="number" name="uas" class="form-control" min="0" max="100">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="proses" class="<?= $btnClass ?>">
                        Proses
                    </button>

                    <a href="<?= $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary">
                        Reset Input
                    </a>
                </div>
            </form>

            <!-- ALERT -->
            <?= $alert ?>

            <!-- HASIL PENILAIAN -->
            <?php if ($showResult) : ?>
                <hr>
                <h4 class="text-center">Hasil Penilaian</h4>

                <table class="table table-bordered mt-3">
                    <tr>
                        <th>Nama</th>
                        <td><?= $nama ?></td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td><?= $nim ?></td>
                    </tr>
                    <tr>
                        <th>Nilai Akhir</th>
                        <td><?= number_format($nilaiAkhir, 2) ?></td>
                    </tr>
                    <tr>
                        <th>Grade</th>
                        <td><?= $grade ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <strong class="<?= ($status == 'LULUS') ? 'text-success' : 'text-danger' ?>">
                                <?= $status ?>
                            </strong>
                        </td>
                    </tr>
                </table>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>
