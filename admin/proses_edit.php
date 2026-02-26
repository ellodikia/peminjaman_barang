<?php
session_start();
include '../assets/koneksi.php';

if (isset($_POST['update'])) {
    $id    = $_POST['id_barang'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $stok  = $_POST['stok'];

    if ($_FILES['foto']['name'] != "") {
        $filename = $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = time() . '.' . $ext;

        $dataLama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto_barang FROM tb_barang WHERE id_barang='$id'"));
        if ($dataLama['foto_barang'] != "") {
            unlink("../uploads/" . $dataLama['foto_barang']); 
        }

        move_uploaded_file($tmp_name, '../uploads/' . $newName);
        $sql = "UPDATE tb_barang SET 
                nama_barang = '$nama', 
                jenis_barang = '$jenis', 
                stok = '$stok', 
                foto_barang = '$newName' 
                WHERE id_barang = '$id'";
    } else {
        $sql = "UPDATE tb_barang SET 
                nama_barang = '$nama', 
                jenis_barang = '$jenis', 
                stok = '$stok' 
                WHERE id_barang = '$id'";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: kelola_barang.php?status=success");
    } else {
        header("Location: kelola_barang.php?status=error");
    }
}
?>