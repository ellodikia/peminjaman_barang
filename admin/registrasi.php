<?php 
include '../assets/koneksi.php'; 
session_start();
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-shadow { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.03), 0 10px 10px -5px rgba(0, 0, 0, 0.01); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen antialiased text-slate-900">

    <?php include 'include/sidebar.php'; ?>

    <main class="flex-1 p-6 lg:p-10 flex flex-col">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight italic">Registrasi
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 custom-shadow h-fit">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h2 class="text-xl font-black text-slate-800 tracking-tight">Daftarkan User</h2>
                </div>

                <form action="" method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Username</label>
                        <input type="text" name="username" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" placeholder="Masukkan username..." required>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Password</label>
                        <input type="password" name="password" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-slate-700" placeholder="••••••••" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 ml-2 uppercase tracking-widest">Level Akses</label>
                        <select name="level" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-bold text-slate-600 appearance-none">
                            <option value="anggota">Anggota (User Biasa)</option>
                            <option value="admin">Admin (Full Akses)</option>
                        </select>
                    </div>

                    <button type="submit" name="register" class="w-full py-5 bg-blue-600 text-white rounded-[1.5rem] font-black text-sm shadow-xl shadow-blue-500/30 hover:bg-blue-700 transition-all active:scale-[0.98] mt-4 uppercase tracking-[0.2em]">
                        SIMPAN USER
                    </button>
                </form>

                <?php
                if(isset($_POST['register'])){
                    $user = mysqli_real_escape_string($conn, $_POST['username']);
                    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $level = $_POST['level'];

                    $cek = mysqli_query($conn, "SELECT * FROM tb_login WHERE username='$user'");
                    if(mysqli_num_rows($cek) > 0){
                        echo "<div class='mt-6 p-4 bg-red-50 text-red-500 rounded-2xl text-xs font-bold flex items-center gap-3'><i class='fas fa-exclamation-circle'></i> Username sudah ada!</div>";
                    } else {
                        $ins = mysqli_query($conn, "INSERT INTO tb_login (username, pass, level) VALUES ('$user', '$pass', '$level')");
                        if($ins) echo "<div class='mt-6 p-4 bg-emerald-50 text-emerald-600 rounded-2xl text-xs font-bold flex items-center gap-3'><i class='fas fa-check-circle'></i> User berhasil didaftarkan!</div>";
                    }
                }
                ?>
            </div>

            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 custom-shadow">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                            <i class="fas fa-users"></i>
                        </div>
                        <h2 class="text-xl font-black text-slate-800 tracking-tight">User Aktif</h2>
                    </div>
                    <span class="text-[10px] font-black bg-slate-100 px-4 py-2 rounded-full text-slate-500 uppercase tracking-widest">
                        Total: <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_login")) ?>
                    </span>
                </div>

                <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                    <?php
                    $admins = mysqli_query($conn, "SELECT * FROM tb_login ORDER BY level ASC, id DESC");
                    while($row = mysqli_fetch_assoc($admins)):
                    ?>
                    <div class="flex items-center justify-between p-5 bg-slate-50/50 rounded-3xl border border-slate-50 group hover:bg-white hover:border-blue-100 hover:shadow-md transition-all duration-300">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white text-blue-600 rounded-2xl flex items-center justify-center font-black shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-all">
                                <?= strtoupper(substr($row['username'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="font-bold text-slate-700"><?= $row['username'] ?></p>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?= $row['level'] ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <?php if($row['level'] == 'admin'): ?>
                                <span class="text-[9px] bg-blue-100 text-blue-600 px-3 py-1.5 rounded-full font-black uppercase tracking-widest">Master</span>
                            <?php else: ?>
                                <span class="text-[9px] bg-slate-200 text-slate-600 px-3 py-1.5 rounded-full font-black uppercase tracking-widest">Staff</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>