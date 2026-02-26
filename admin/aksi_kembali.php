<?php
session_start();
include '../assets/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id_pinjam = $_GET['id'];
$id_barang = $_GET['id_brg'];

if (isset($id_pinjam) && isset($id_barang)) {
    $update_status = mysqli_query($conn, "UPDATE tb_peminjaman SET status = 'dikembalikan' WHERE id_peminjaman = '$id_pinjam'");

    if ($update_status) {
        mysqli_query($conn, "UPDATE tb_barang SET stok = stok + 1 WHERE id_barang = '$id_barang'");

        echo "<script>
                alert('Barang telah dikembalikan, stok otomatis bertambah!');
                window.location.href = 'laporan.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memproses pengembalian.'); window.location.href = 'laporan_peminjaman.php';</script>";
    }
} else {
    header("Location: laporan.php");
}
?>