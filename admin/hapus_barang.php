<?php
include '../assets/koneksi.php';
$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto_barang FROM tb_barang WHERE id_barang='$id'"));
if($data['foto_barang']) {
    unlink("../uploads/" . $data['foto_barang']);
}

mysqli_query($conn, "DELETE FROM tb_barang WHERE id_barang='$id'");
header("Location: kelola_barang.php");
?>