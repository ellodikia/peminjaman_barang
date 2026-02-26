<?php 
session_start();
include '../assets/koneksi.php'; 

if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'anggota') {
    header("Location: ../login.php");
    exit;
}

$id_brg = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

$query_brg = mysqli_query($conn, "SELECT * FROM tb_barang WHERE id_barang = '$id_brg'");
$b = mysqli_fetch_assoc($query_brg);

if (!$b || $b['stok'] <= 0) {
    header("Location: barang.php");
    exit;
}

if (isset($_POST['konfirmasi'])) {
    $nama_barang   = $b['nama_barang'];
    $nama_peminjam = $_SESSION['user'];
    $tgl_pinjam    = date('Y-m-d');
    $tgl_kembali   = $_POST['tgl_kembali'];

    $sql_pinjam = "INSERT INTO tb_peminjaman (nama_barang, nama_peminjam, tgl_pinjam, tgl_kembali) 
                   VALUES ('$nama_barang', '$nama_peminjam', '$tgl_pinjam', '$tgl_kembali')";
    
    if (mysqli_query($conn, $sql_pinjam)) {
        mysqli_query($conn, "UPDATE tb_barang SET stok = stok - 1 WHERE id_barang = '$id_brg'");
        
        echo "<script>
                alert('Peminjaman $nama_barang berhasil diajukan!');
                window.location.href = 'riwayat.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memproses peminjaman.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pinjam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#fcfdfe] flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-lg bg-white rounded-[3rem] p-10 shadow-2xl shadow-slate-200 border border-slate-100 relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/5 rounded-full blur-3xl"></div>

        <div class="mb-10">
            <a href="barang.php" class="text-slate-400 hover:text-blue-600 transition font-bold text-xs uppercase tracking-widest flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
            <h2 class="text-3xl font-black text-slate-900 mt-6 tracking-tighter">Konfirmasi <span class="text-blue-600">Pinjam</span></h2>
        </div>

        <form action="" method="POST" class="space-y-6">
            <div class="flex items-center gap-6 p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-blue-600 shadow-sm text-2xl">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Barang terpilih</p>
                    <h4 class="text-lg font-black text-slate-800 leading-tight"><?= $b['nama_barang'] ?></h4>
                    <span class="text-[10px] font-bold text-blue-500 uppercase italic"><?= $b['jenis_barang'] ?></span>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Rencana Tanggal Pengembalian</label>
                <input type="date" name="tgl_kembali" required 
                    min="<?= date('Y-m-d') ?>"
                    class="w-full px-8 py-5 bg-slate-50 rounded-[1.5rem] border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-bold text-slate-700 shadow-inner">
            </div>

            <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 flex items-center gap-3">
                <i class="fas fa-info-circle text-emerald-500"></i>
                <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-widest">
                    Peminjam: <span class="underline"><?= $_SESSION['user'] ?></span>
                </p>
            </div>

            <button type="submit" name="konfirmasi" 
                class="w-full py-5 bg-black text-white rounded-[1.5rem] font-black text-xs uppercase tracking-[0.3em] hover:bg-blue-600 transition-all shadow-xl shadow-blue-500/10 active:scale-[0.98]">
                Konfirmasi Pinjam Sekarang
            </button>
        </form>
    </div>

</body>
</html>