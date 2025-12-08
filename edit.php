<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM absensi_ukri WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Absensi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="text-center mb-4">Edit Data Absensi</h3>

            <form action="proses_edit.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" 
                           name="nama_mahasiswa" 
                           value="<?= $data['nama_mahasiswa'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NPM</label>
                    <input type="text" class="form-control" 
                           name="npm" 
                           value="<?= $data['npm'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" 
                           name="kelas" 
                           value="<?= $data['kelas'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Kehadiran</label>
                    <select name="status_kehadiran" class="form-select" required>
                        <option value="Hadir" <?= ($data['status_kehadiran']=="Hadir")?"selected":"" ?>>Hadir</option>
                        <option value="Sakit" <?= ($data['status_kehadiran']=="Sakit")?"selected":"" ?>>Sakit</option>
                        <option value="Izin"  <?= ($data['status_kehadiran']=="Izin") ?"selected":"" ?>>Izin</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bukti Foto Saat Ini</label><br>

                    <?php if ($data['bukti_foto']) { ?>
                        <img src="uploads/<?= $data['bukti_foto'] ?>" width="100" class="rounded shadow-sm">
                    <?php } else { ?>
                        <p class="text-muted">Tidak ada foto</p>
                    <?php } ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (Opsional)</label>
                    <input type="file" class="form-control" name="bukti_foto">
                </div>

                <button type="submit" class="btn btn-primary w-100">Update Data</button>

                <div class="mt-3 text-center">
                    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>