<?php
include 'koneksi.php';
$id     = $_POST['id'];
$nama   = $_POST['nama_mahasiswa'];
$npm    = $_POST['npm'];
$kelas  = $_POST['kelas'];
$status = $_POST['status_kehadiran'];
$updateFoto = "";
if (!empty($_FILES['bukti_foto']['name'])) {
    // ambil foto lama
    $lama = $conn->query("SELECT bukti_foto FROM absensi_ukri WHERE id=$id")->fetch_assoc()['bukti_foto'];
    if ($lama && file_exists("uploads/$lama")) {
        unlink("uploads/" . $lama);
    }
    $fotoBaru = time() . "_" . $_FILES['bukti_foto']['name'];
    move_uploaded_file($_FILES['bukti_foto']['tmp_name'], "uploads/" . $fotoBaru);
    $updateFoto = ", bukti_foto='$fotoBaru'";
}
$query = "UPDATE absensi_ukri SET 
            nama_mahasiswa='$nama',
            npm='$npm',
            kelas='$kelas',
            status_kehadiran='$status'
            $updateFoto
          WHERE id=$id";
if ($conn->query($query)) {
    header("Location: index.php");
} else {
    echo "Gagal: " . $conn->error;
}
?>