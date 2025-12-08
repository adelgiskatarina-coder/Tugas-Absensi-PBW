<?php 
include 'koneksi.php';

$search = "";
if (isset($_GET['cari'])) {
    $search = $_GET['cari'];
}

$query = "SELECT * FROM absensi_ukri 
          WHERE nama_mahasiswa LIKE '%$search%' 
          OR npm LIKE '%$search%' ";

$data = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Absensi UKRI</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Styling baru -->
    <style>
        body {
            background: linear-gradient(135deg,#caf0f8,#90e0ef,#48cae4);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: #e580b3ff !important;
        }

        .header-box {
            background: #e08bbaff;
            color: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        .card-custom {
            border-radius: 20px;
            background: #eca5ddd8;
            backdrop-filter: blur(7px);
            box-shadow: 0 5px 18px rgba(0,0,0,0.2);
        }

        .table thead {
            background: #9e405fff;
            color: white;
        }

        .table-hover tbody tr:hover {
            background: #e3f2fd !important;
        }

        .badge {
            padding: 7px 10px;
            font-size: 13px;
        }

        .img-preview {
            border-radius: 10px;
            border: 3px solid #ade8f4;
        }

        footer {
            margin-top: 35px;
            padding: 15px;
            background: #aa5e91ff;
            color: white;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.25);
        }

        .btn-rounded {
            border-radius: 12px;
            padding: 7px 14px;
        }
    </style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
        <i class="bi bi-clipboard-check me-2"></i> ABSENSI UKRI
    </a>
  </div>
</nav>

<div class="container py-4">

    <!-- JUDUL -->
    <div class="header-box mb-4">
        <h2 class="fw-bold mb-1"><i class="bi bi-people-fill me-2"></i>Data Absensi Mahasiswa</h2>
        <p class="mb-0">Universitas Kebangsaan Republik Indonesia</p>
    </div>

    <!-- CARD -->
    <div class="card card-custom">
        <div class="card-body">

            <!-- BARIS ATAS -->
            <div class="d-flex justify-content-between mb-3 flex-wrap">

                <a href="tambah.php" class="btn btn-primary btn-rounded shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Data
                </a>

                <form method="GET" class="d-flex mt-2 mt-lg-0">
                    <input type="text" class="form-control shadow-sm"
                           name="cari" placeholder="Cari Nama / NPM" 
                           value="<?= $search ?>">
                    <button type="submit" class="btn btn-success ms-2 btn-rounded shadow-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>

            </div>

            <!-- TABEL -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Kelas</th>
                            <th>Status Kehadiran</th>
                            <th>Bukti Foto</th>
                            <th style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php 
                    $no = 1;
                    while ($row = $data->fetch_assoc()) :
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['npm'] ?></td>
                            <td><?= $row['nama_mahasiswa'] ?></td>

                            <td>
                                <span class="badge bg-info text-dark shadow-sm"><?= $row['kelas'] ?></span>
                            </td>

                            <td>
                                <?php if ($row['status_kehadiran'] == "Hadir") { ?>
                                    <span class="badge bg-success shadow-sm">Hadir</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger shadow-sm">Tidak Hadir</span>
                                <?php } ?>
                            </td>

                            <td>
                                <?php if ($row['bukti_foto']) { ?>
                                    <img src="uploads/<?= $row['bukti_foto'] ?>" width="70" class="img-preview shadow-sm">
                                <?php } else { echo "-"; } ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-warning btn-sm btn-rounded shadow-sm mb-1">
                                   <i class="bi bi-pencil-square"></i>
                                </a>

                                <a href="hapus.php?id=<?= $row['id'] ?>" 
                                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                                   class="btn btn-danger btn-sm btn-rounded shadow-sm">
                                   <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

<footer>
    Sistem Absensi UKRI © <?= date("Y") ?>
</footer>

</body>
</html>