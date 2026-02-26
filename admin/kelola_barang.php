<?php 
session_start();
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../assets/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .item-card:hover .action-buttons {
            opacity: 1;
            transform: translateY(0);
        }
        .custom-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.03), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
        }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen antialiased text-slate-900">

    <?php include 'include/sidebar.php'; ?>

    <main class="flex-1 p-4 lg:p-10">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Inventaris Barang</h1>
            </div>
            
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3.5 rounded-2xl font-bold shadow-lg shadow-blue-500/30 transition-all active:scale-95 flex items-center gap-2 uppercase text-xs tracking-widest">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Barang
                </button>
                
                <div class="hidden md:flex items-center space-x-4 bg-white px-5 py-2.5 rounded-2xl shadow-sm border border-slate-100">
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-700"><?= $_SESSION['user'] ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-white shadow-lg shadow-slate-200">
                        <i class="fas fa-user-shield text-xs"></i>
                    </div>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
             <div class="bg-white p-6 rounded-[2rem] border border-slate-100 flex items-center gap-5 custom-shadow">
                 <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                     <i class="fas fa-boxes fa-lg"></i>
                 </div>
                 <div>
                     <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em]">Total Produk</p>
                     <p class="text-2xl font-black text-slate-800"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_barang")) ?></p>
                 </div>
             </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY id_barang DESC");
            while($data = mysqli_fetch_assoc($query)):
                $foto = $data['foto_barang'] ? '../uploads/'.$data['foto_barang'] : 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=500&auto=format&fit=crop';
            ?>
            <div class="group item-card bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 custom-shadow transition-all duration-500 hover:-translate-y-2">
                <div class="relative h-60 overflow-hidden">
                    <img src="<?= $foto ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    <div class="absolute top-5 left-5 glass-effect px-4 py-1.5 rounded-full shadow-sm border-white/50">
                        <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Stok: <?= $data['stok'] ?></span>
                    </div>

                    <div class="action-buttons absolute inset-0 bg-slate-900/40 backdrop-blur-[2px] opacity-0 flex items-center justify-center gap-3 transition-all duration-300 transform translate-y-4">
                        <button onclick='openEditModal(<?= json_encode($data) ?>)' class="w-12 h-12 bg-white text-blue-600 rounded-2xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-xl active:scale-90">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="hapus_barang.php?id=<?= $data['id_barang'] ?>" onclick="return confirm('Hapus barang ini?')" 
                           class="w-12 h-12 bg-white text-red-500 rounded-2xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-xl active:scale-90">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>

                <div class="p-8">
                    <div class="mb-2 text-[10px] font-black text-blue-500 uppercase tracking-[0.2em]">
                        <?= $data['jenis_barang'] ?>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 leading-tight mb-6 group-hover:text-blue-600 transition-colors">
                        <?= $data['nama_barang'] ?>
                    </h3>
                    
                    <div class="flex items-center justify-between pt-5 border-t border-slate-50">
                         <div class="flex -space-x-2">
                             <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-400">ID</div>
                             <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-900 flex items-center justify-center text-[10px] text-white font-bold">#<?= $data['id_barang'] ?></div>
                         </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>

    <div id="modalTambah" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-[3rem] p-10 w-full max-w-md shadow-2xl transform transition-all border border-white/20">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black tracking-tighter text-slate-900">Tambah Produk</h2>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-300 hover:text-red-500 transition-colors">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Nama Barang</label>
                    <input type="text" name="nama" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" placeholder="MacBook Air M3" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Kategori</label>
                        <input type="text" name="jenis" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" placeholder="Elektronik">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Stok</label>
                        <input type="number" name="stok" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" placeholder="0" required>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Foto Produk</label>
                    <input type="file" name="foto" class="w-full text-xs text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:bg-slate-900 file:text-white file:font-bold hover:file:bg-blue-600 transition cursor-pointer" required>
                </div>
                <button type="submit" name="simpan" class="w-full py-5 bg-slate-900 text-white rounded-[1.5rem] font-black text-sm shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all active:scale-[0.98] mt-4 uppercase tracking-[0.2em]">
                    Simpan Produk
                </button>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-[3rem] p-10 w-full max-w-md shadow-2xl border border-white/20">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black tracking-tighter text-blue-600">Update Data</h2>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-300 hover:text-red-500 transition-colors">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            
            <form action="proses_edit.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="id_barang" id="edit_id">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Nama Barang</label>
                    <input type="text" name="nama" id="edit_nama" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Kategori</label>
                        <input type="text" name="jenis" id="edit_jenis" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Stok</label>
                        <input type="number" name="stok" id="edit_stok" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" required>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Ganti Foto</label>
                    <input type="file" name="foto" class="w-full text-xs text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:bg-blue-50 file:text-blue-600 file:font-bold">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" 
                            class="flex-1 py-4 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="update" 
                            class="flex-[2] py-4 bg-blue-600 text-white rounded-2xl font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all uppercase text-xs tracking-widest">Update Barang</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(data) {
            document.getElementById('edit_id').value = data.id_barang;
            document.getElementById('edit_nama').value = data.nama_barang;
            document.getElementById('edit_jenis').value = data.jenis_barang;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <script>
        alert('Perubahan berhasil disimpan!');
        window.location.href = 'kelola_barang.php';
    </script>
    <?php endif; ?>
</body>
</html>