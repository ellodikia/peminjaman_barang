<?php 
session_start();
include '../assets/koneksi.php'; 

if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'anggota') {
    header("Location: ../login.php");
    exit;
}

$search = $_GET['search'] ?? '';
$jenis = $_GET['jenis'] ?? '';

$sql = "SELECT * FROM tb_barang WHERE nama_barang LIKE '%$search%'";
if($jenis != '') $sql .= " AND jenis_barang = '$jenis'";
$sql .= " AND stok > 0 ORDER BY id_barang DESC";

$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Katalog Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#fcfdfe] pt-24 pb-20">
    <?php include 'include/header.php'; ?>

    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <h2 class="text-4xl font-black text-slate-900 tracking-tight italic">Katalog <span class="text-blue-600">Barang</span></h2>
            
            <form class="flex flex-wrap gap-3">
                <input type="text" name="search" value="<?= $search ?>" placeholder="Cari barang..." class="px-6 py-4 bg-white border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 shadow-sm font-semibold text-sm">
                
                <select name="jenis" class="px-6 py-4 bg-white border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-bold text-slate-600 text-sm">
                    <option value="">Semua Jenis</option>
                    <?php 
                    $list_jenis = mysqli_query($conn, "SELECT DISTINCT jenis_barang FROM tb_barang");
                    while($j = mysqli_fetch_assoc($list_jenis)): ?>
                        <option value="<?= $j['jenis_barang'] ?>" <?= $jenis == $j['jenis_barang'] ? 'selected' : '' ?>><?= $j['jenis_barang'] ?></option>
                    <?php endwhile; ?>
                </select>
                <button class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-500/30">Filter</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php while($b = mysqli_fetch_assoc($res)): ?>
            <div class="bg-white rounded-[2.5rem] p-6 border border-slate-50 shadow-sm hover:shadow-2xl transition-all group">
                <div class="w-full aspect-square bg-slate-50 rounded-[2rem] mb-6 flex items-center justify-center overflow-hidden">
                    <?php if($b['foto_barang']): ?>
                        <img src="../uploads/<?= $b['foto_barang'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <?php else: ?>
                        <i class="fas fa-box text-slate-200 text-5xl"></i>
                    <?php endif; ?>
                </div>
                <span class="text-[9px] font-black uppercase text-blue-600 bg-blue-50 px-3 py-1 rounded-full mb-3 inline-block tracking-widest"><?= $b['jenis_barang'] ?></span>
                <h3 class="text-xl font-black text-slate-800 mb-4"><?= $b['nama_barang'] ?></h3>
                <div class="flex items-center justify-between mb-6">
                    <span class="text-sm font-bold text-slate-400 italic text-xs">Stok: <?= $b['stok'] ?> Unit</span>
                </div>
                <a href="pinjam.php?id=<?= $b['id_barang'] ?>" class="block w-full text-center py-4 bg-black text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-600 transition">Pinjam</a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>