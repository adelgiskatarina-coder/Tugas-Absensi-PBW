<?php
include 'koneksi.php';

$id = $_GET['id'];

// ambil foto
$foto = $conn->query("SELECT bukti_foto FROM absensi_ukri WHERE id=$id")->fetch_assoc()['bukti_foto'];

if ($foto && file_exists("uploads/$foto")) {
    unlink("uploads/" . $foto);
}

$conn->query("DELETE FROM absensi_ukri WHERE id=$id");

header("Location: index.php");
?>