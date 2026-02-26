<?php 
session_start();
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../assets/koneksi.php'; 

$query = mysqli_query($conn, "SELECT tp.*, tb.id_barang 
                              FROM tb_peminjaman tp 
                              LEFT JOIN tb_barang tb ON tp.nama_barang = tb.nama_barang 
                              ORDER BY tp.tgl_pinjam DESC");
$total_data = mysqli_num_rows($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen antialiased text-slate-900">

    <div class="no-print">
        <?php include 'include/sidebar.php'; ?>
    </div>

    <main class="flex-1 p-6 lg:p-10 overflow-hidden">
        
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight italic">Laporan <span class="text-blue-600">Peminjaman</span></h1>
            </div>
            <div class="flex space-x-3 no-print">
                <button onclick="window.print()" class="bg-white border border-slate-200 text-slate-700 px-6 py-3 rounded-2xl font-bold shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2 text-sm">
                    <i class="fas fa-print text-blue-500"></i> Cetak Laporan
                </button>
            </div>
        </header>

        <div class="glass-card rounded-[2.5rem] shadow-xl shadow-slate-200/60 overflow-hidden">
            <div class="p-8 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 no-print">
                <h2 class="text-xl font-black text-slate-800">Daftar Transaksi</h2>
                <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari data..." class="w-full md:w-80 pl-6 pr-6 py-3.5 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none text-sm font-medium transition-all shadow-inner">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left" id="reportTable">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase tracking-[0.2em] border-b border-slate-50">
                            <th class="px-8 py-6">Barang</th>
                            <th class="px-8 py-6">Peminjam</th>
                            <th class="px-8 py-6 text-center">Tgl Pinjam</th>
                            <th class="px-8 py-6 text-center">Estimasi Kembali</th>
                            <th class="px-8 py-6 text-center">Status</th>
                            <th class="px-8 py-6 text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 bg-white/50">
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr class="hover:bg-blue-50/50 transition-all group">
                            <td class="px-8 py-6 font-bold text-slate-700 text-sm"><?= $row['nama_barang']; ?></td>
                            <td class="px-8 py-6 text-sm font-semibold text-slate-600"><?= $row['nama_peminjam']; ?></td>
                            <td class="px-8 py-6 text-center text-xs font-bold text-slate-500"><?= date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                            <td class="px-8 py-6 text-center text-xs font-bold text-slate-500"><?= date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                            <td class="px-8 py-6 text-center">
                                <?php if($row['status'] == 'dipinjam'): ?>
                                    <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[9px] font-black uppercase tracking-widest border border-blue-100 shadow-sm">Dipinjam</span>
                                <?php else: ?>
                                    <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-full text-[9px] font-black uppercase tracking-widest border border-emerald-100 shadow-sm">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-6 text-center no-print">
                                <?php if($row['status'] == 'dipinjam'): ?>
                                    <a href="aksi_kembali.php?id=<?= $row['id_peminjaman']; ?>&id_brg=<?= $row['id_barang']; ?>" 
                                       onclick="return confirm('Konfirmasi pengembalian barang ini?')"
                                       class="text-[10px] font-black uppercase text-blue-600 hover:text-blue-800 underline tracking-widest">
                                        Set Selesai
                                    </a>
                                <?php else: ?>
                                    <i class="fas fa-check-circle text-emerald-400"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-8 bg-slate-50/50 border-t border-slate-100 text-[10px] font-bold text-slate-500">
                Total: <span class="text-blue-600"><?= $total_data ?></span> Transaksi
            </div>
        </div>
    </main>

    <script>
        function searchTable() {
            let filter = document.getElementById("searchInput").value.toUpperCase();
            let tr = document.getElementById("reportTable").getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                tr[i].style.display = tr[i].innerText.toUpperCase().indexOf(filter) > -1 ? "" : "none";
            }
        }
    </script>
</body>
</html>