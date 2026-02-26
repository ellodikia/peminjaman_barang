<?php 
session_start();
include '../assets/koneksi.php'; 

if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'anggota') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at top right, #f8fafc, #ffffff); }
    </style>
</head>
<body class="min-h-screen">

    <?php include 'include/header.php'; ?>

    <section class="max-w-7xl mx-auto px-6 pt-32 pb-20 text-center">
        <div class="inline-block px-4 py-2 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest mb-6">
            Member Dashboard Active
        </div>
        <h1 class="text-6xl font-black text-slate-900 tracking-tighter mb-6">
            Halo, <span class="text-blue-600"><?= $_SESSION['user'] ?>!</span>
        </h1>
        <p class="text-slate-500 text-lg max-w-2xl mx-auto mb-10 font-medium">
            Selamat datang di sistem inventaris ELLGUDANG. Kamu bisa meminjam barang yang tersedia untuk keperluan pekerjaan atau hobi kamu.
        </p>
        <div class="flex justify-center gap-4">
            <a href="barang.php" class="px-10 py-5 bg-black text-white rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-xl shadow-blue-500/20 text-sm">
                Lihat Barang <i class="fas fa-box ml-2"></i>
            </a>
            <a href="riwayat.php" class="px-10 py-5 bg-white text-slate-900 border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition-all text-sm">
                Cek Riwayat
            </a>
        </div>
    </section>

</body>
</html>