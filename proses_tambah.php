<?php
include 'koneksi.php';
$nama  = $_POST['nama_mahasiswa'];
$npm   = $_POST['npm'];
$kelas = $_POST['kelas'];
$status = $_POST['status_kehadiran'];
$foto = "";
if(!empty($_FILES['bukti_foto']['name'])){
    $foto = time() . "_" . $_FILES['bukti_foto']['name']; 
    $tmp = $_FILES['bukti_foto']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $foto);
}
$query = "INSERT INTO `absensi_ukri` 
          (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto)
          VALUES ('$nama', '$npm', '$kelas', '$status', '$foto')";
if ($conn->query($query)) {
    header("Location: index.php");
} else {
    echo "Gagal: " . $conn->error;
}
?>