<?php 
session_start();
include '../assets/koneksi.php'; 

if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'anggota') {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['user'];
$res = mysqli_query($conn, "SELECT * FROM tb_peminjaman WHERE nama_peminjam = '$user' ORDER BY id_peminjaman DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pinjam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#fcfdfe] pt-24">
    <?php include 'include/header.php'; ?>

    <div class="max-w-5xl mx-auto px-6">
        <h2 class="text-3xl font-black text-slate-900 mb-10 tracking-tighter italic">Riwayat <span class="text-blue-600">Peminjaman</span></h2>

        <div class="space-y-4">
            <?php if(mysqli_num_rows($res) > 0): ?>
                <?php while($r = mysqli_fetch_assoc($res)): ?>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center gap-6">
                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400">
                            <i class="fas fa-history"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-800 uppercase text-sm"><?= $r['nama_barang'] ?></h4>
                            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest">Pinjam: <?= $r['tgl_pinjam'] ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Kembali Pada</p>
                        <p class="text-xs font-black text-blue-600 uppercase italic"><?= $r['tgl_kembali'] ?: '-' ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200 text-slate-400 font-bold">
                    Belum ada riwayat peminjaman.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>