<?php 
session_start();
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../assets/koneksi.php'; 

$qBarang = mysqli_query($conn, "SELECT SUM(stok) as total FROM tb_barang");
$resBarang = mysqli_fetch_assoc($qBarang);
$totalBarang = $resBarang['total'] ?? 0;

$qPinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_peminjaman");
$resPinjam = mysqli_fetch_assoc($qPinjam);
$totalPinjam = $resPinjam['total'];

$qKategori = mysqli_query($conn, "SELECT jenis_barang, COUNT(*) as jumlah FROM tb_barang GROUP BY jenis_barang");

$kapasitasMaksimal = 5000; 
$persentaseTerisi = ($totalBarang / $kapasitasMaksimal) * 100;
if($persentaseTerisi > 100) $persentaseTerisi = 100; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen">

    <?php include 'include/sidebar.php'; ?>

    <main class="flex-1 p-4 lg:p-10">
        
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard</h1>
            </div>
            <div class="flex items-center space-x-4 bg-white px-5 py-2.5 rounded-2xl shadow-sm border border-slate-100">
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-700"><?= $_SESSION['user'] ?? 'Administrator' ?></p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-blue-400 flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
            
            <div class="md:col-span-2 bg-slate-900 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-slate-200">
                <div class="relative z-10">
                    <h2 class="text-lg font-medium opacity-60 mb-2 tracking-wide">Total Barang Tersedia</h2>
                    <p class="text-7xl font-black mb-8 tracking-tighter">
                        <?= number_format($totalBarang) ?> <span class="text-xl font-normal opacity-40 italic">Unit</span>
                    </p>
                    <a href="kelola_barang.php" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-500 transition-all active:scale-95 shadow-lg shadow-blue-500/30">
                        <i class="fas fa-box-open"></i>
                        Kelola Stok
                    </a>
                </div>
                <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-600 rounded-full blur-[80px] opacity-20"></div>
                <div class="absolute right-10 top-10 text-white/5 text-9xl"><i class="fas fa-warehouse"></i></div>
            </div>

            <div class="glass-card rounded-[3rem] p-10 flex flex-col justify-between shadow-xl shadow-slate-100 relative overflow-hidden">
                <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-exchange-alt fa-2x"></i>
                </div>
                <div>
                    <h3 class="text-slate-400 font-bold text-sm uppercase tracking-widest mb-1">Peminjaman</h3>
                    <p class="text-5xl font-black text-slate-800 tracking-tighter"><?= $totalPinjam ?></p>
                </div>
            </div>

            <div class="glass-card rounded-[3rem] p-8 shadow-xl shadow-slate-100">
                <h3 class="font-black text-slate-800 text-lg mb-6">Kategori</h3>
                <div class="space-y-4 max-h-[180px] overflow-y-auto pr-2 custom-scrollbar">
                    <?php 
                    if(mysqli_num_rows($qKategori) > 0):
                        while($kat = mysqli_fetch_assoc($qKategori)): 
                            $icon = "fa-box"; $color = "text-blue-500"; $bg = "bg-blue-50";
                            if(stripos($kat['jenis_barang'], 'elektronik') !== false) { $icon = "fa-laptop"; $color = "text-indigo-500"; $bg = "bg-indigo-50"; }
                            if(stripos($kat['jenis_barang'], 'mebel') !== false) { $icon = "fa-chair"; $color = "text-amber-500"; $bg = "bg-amber-50"; }
                    ?>
                        <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-50 group hover:shadow-md transition-all">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-xl <?= $bg ?> <?= $color ?> flex items-center justify-center transition-colors">
                                    <i class="fas <?= $icon ?> text-sm"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-700 capitalize"><?= $kat['jenis_barang'] ?></span>
                            </div>
                            <span class="text-xs font-black text-slate-400"><?= $kat['jumlah'] ?></span>
                        </div>
                    <?php endwhile; else: ?>
                        <p class="text-xs text-slate-400 italic text-center py-4">Belum ada data.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="md:col-span-3 glass-card rounded-[3rem] p-10 shadow-xl shadow-slate-100">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-black text-slate-800">Peminjaman Terbaru</h3>
                    <a href="laporan_peminjaman.php" class="text-blue-600 text-sm font-bold hover:text-blue-700 transition">Lihat Semua <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-slate-400 text-[10px] uppercase tracking-[0.2em] border-b border-slate-100">
                                <th class="pb-4 font-bold text-left">Barang</th>
                                <th class="pb-4 font-bold text-left">Peminjam</th>
                                <th class="pb-4 font-bold text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php
                            $query = mysqli_query($conn, "SELECT * FROM tb_peminjaman ORDER BY id_peminjaman DESC LIMIT 4");
                            if(mysqli_num_rows($query) > 0):
                                while($row = mysqli_fetch_assoc($query)):
                            ?>
                            <tr class="group transition-colors hover:bg-slate-50/50">
                                <td class="py-5 font-bold text-slate-700"><?= $row['nama_barang'] ?></td>
                                <td class="py-5 text-slate-500 font-medium"><?= $row['nama_peminjam'] ?></td>
                                <td class="py-5 text-center">
                                    <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-wider">Recorded</span>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="3" class="py-10 text-center text-slate-400 italic text-sm">Belum ada transaksi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-card rounded-[3rem] p-8 shadow-xl shadow-slate-100 flex flex-col items-center justify-center text-center">
                <div class="relative w-32 h-32 mb-6">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-slate-100" stroke-width="3"></circle>
                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-blue-500" stroke-width="3" 
                            stroke-dasharray="<?= $persentaseTerisi ?> 100" stroke-linecap="round"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-black text-slate-800"><?= round($persentaseTerisi) ?>%</span>
                    </div>
                </div>
                <h4 class="font-black text-slate-800 mb-1">Kapasitas Gudang</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]"><?= $totalBarang ?> / <?= $kapasitasMaksimal ?> Unit</p>
            </div>

        </div>
    </main>
</body>
</html>