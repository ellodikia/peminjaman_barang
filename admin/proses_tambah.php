<?php
session_start();
if(!isset($_SESSION['login'])) { header("Location: ../login.php"); exit; }
include '../assets/koneksi.php';

if(isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $stok  = $_POST['stok'];

    $filename = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $newName = time() . '.' . $ext;

    if(move_uploaded_file($tmp_name, '../uploads/' . $newName)) {
        $sql = "INSERT INTO tb_barang (nama_barang, jenis_barang, stok, foto_barang) VALUES ('$nama', '$jenis', '$stok', '$newName')";
        if(mysqli_query($conn, $sql)) {
            header("Location: kelola_barang.php");
        }
    }
}
?>