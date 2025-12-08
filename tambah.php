<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Absensi</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="text-center mb-4">Tambah Data Absensi</h3>
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" name="nama_mahasiswa" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">NPM</label>
                    <input type="text" class="form-control" name="npm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status Kehadiran</label>
                    <select name="status_kehadiran" class="form-select" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bukti Foto (Selfie / Surat)</label>
                    <input type="file" class="form-control" name="bukti_foto">
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                <div class="mt-3 text-center">
                    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>