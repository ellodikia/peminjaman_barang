<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'assets/koneksi.php';

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_SESSION['login'])) {
    if ($_SESSION['level'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: anggota/index.php");
    }
    exit;
}

if(isset($_POST['login'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM tb_login WHERE username = '$user'");
    
    if($result && mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);
        
        if(password_verify($pass, $row['pass'])){
            $_SESSION['login'] = true;
            $_SESSION['user']  = $row['username'];
            
            $_SESSION['level'] = isset($row['level']) ? $row['level'] : 'anggota'; 

            if($_SESSION['level'] === 'admin'){
                header("Location: admin/dashboard.php");
            } else {
                header("Location: anggota/index.php");
            }
            exit;
        } else {
            $error_msg = "Password salah!";
        }
    } else {
        $error_msg = "Username tidak ditemukan!";
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ELLGUDANG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#f0f2f5] h-screen flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-md bg-white rounded-[3rem] p-10 shadow-2xl border border-gray-100">
        
        <div class="text-center mb-10">
            <h1 class="text-2xl font-black tracking-tighter uppercase">Ell<span class="text-blue-600">Gudang</span></h1>
            <p class="text-gray-400 text-xs">Sistem Peminjaman Barang</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-red-50 text-red-500 p-4 rounded-2xl text-[10px] font-black mb-6 text-center border border-red-100 uppercase tracking-widest">
                <i class="fas fa-exclamation-circle"></i> <?= isset($error_msg) ? $error_msg : "Login Gagal!"; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username" class="w-full px-6 py-4 bg-gray-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold" required>
            <input type="password" name="password" placeholder="Password" class="w-full px-6 py-4 bg-gray-50 rounded-2xl border-none outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold" required>
            <button type="submit" name="login" class="w-full py-4 bg-black text-white rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-lg uppercase tracking-widest text-sm">
                Masuk Sekarang
            </button>
        </form>
    </div>
</body>
</html>