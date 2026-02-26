<?php 
include 'assets/koneksi.php'; 

$query_barang = mysqli_query($conn, "SELECT * FROM tb_barang LIMIT 4");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ELLGUDANG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fas fa-warehouse text-blue-600 text-xl"></i>
                <span class="font-bold text-xl tracking-tight">ELL<span class="text-blue-600">GUDANG</span></span>
            </div>
            <div class="flex items-center gap-4">
                <a href="#katalog" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Katalog</a>
                <a href="login.php" class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-md shadow-blue-200">
                    Login Member
                </a>
            </div>
        </div>
    </nav>

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-20 flex flex-col items-center text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6 leading-tight">
                Pinjam Barang Inventaris <br> Jadi Lebih <span class="text-blue-600">Teratur & Mudah</span>
            </h1>
            <p class="text-slate-500 text-lg max-w-2xl mb-10 leading-relaxed">
                Selamat datang di sistem manajemen barang ELLGUDANG. Pantau stok barang secara akurat dan ajukan peminjaman secara digital tanpa ribet.
            </p>
            <div class="flex gap-4">
                <a href="login.php" class="bg-slate-900 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-slate-800 transition">
                    Mulai Sekarang
                </a>
                <a href="#katalog" class="bg-white border border-slate-200 px-8 py-3.5 rounded-xl font-bold hover:bg-slate-50 transition">
                    Lihat Katalog
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 -mt-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <h4 class="font-bold">Stok Update</h4>
                    <p class="text-xs text-slate-500">Data barang selalu diperbarui.</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-bolt"></i>
                </div>
                <div>
                    <h4 class="font-bold">Proses Kilat</h4>
                    <p class="text-xs text-slate-500">Peminjaman langsung tercatat.</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h4 class="font-bold">Riwayat Jelas</h4>
                    <p class="text-xs text-slate-500">Pantau pengembalian tepat waktu.</p>
                </div>
            </div>
        </div>
    </div>

    <section id="katalog" class="max-w-7xl mx-auto px-6 py-20">
        <div class="flex flex-col items-center mb-12">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-2">Katalog Barang Terbaru</h2>
            <div class="w-12 h-1 bg-blue-600 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php while($b = mysqli_fetch_assoc($query_barang)): ?>
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition group">
                <div class="h-48 bg-slate-100 flex items-center justify-center">
                    <?php if($b['foto_barang']): ?>
                        <img src="uploads/<?= $b['foto_barang'] ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-box text-slate-300 text-5xl"></i>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded uppercase mb-2 inline-block">
                        <?= $b['jenis_barang'] ?>
                    </span>
                    <h3 class="font-bold text-slate-800 mb-1"><?= $b['nama_barang'] ?></h3>
                    <p class="text-xs text-slate-500 mb-4 italic">Stok: <?= $b['stok'] ?> Unit tersedia</p>
                    <a href="login.php" class="block text-center py-2 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition">
                        Login untuk Pinjam
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

</body>
</html>