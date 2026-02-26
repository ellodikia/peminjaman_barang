<aside class="w-20 lg:w-72 bg-[#0a0a0a] h-screen sticky top-0 flex flex-col py-8 text-gray-400 border-r border-white/5 transition-all duration-300">
    <div class="px-6 mb-12 flex items-center space-x-4">
        <div class="min-w-[40px] h-10 bg-gradient-to-tr from-blue-600 to-cyan-400 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-500/20">
            <i class="fas fa-box-open text-lg"></i>
        </div>
        <span class="hidden lg:block font-black text-xl tracking-tighter text-white">ELL<span class="text-blue-500">GUDANG.</span></span>
    </div>
    
    <nav class="flex-1 px-4 space-y-2">
        <?php
            $current_page = basename($_SERVER['PHP_SELF']);
        ?>

        <a href="dashboard.php" 
           class="flex items-center group p-4 rounded-2xl transition-all duration-200 <?= ($current_page == 'dashboard.php') ? 'bg-white/10 text-white shadow-sm' : 'hover:bg-white/5 hover:text-gray-200' ?>">
            <div class="min-w-[30px] flex justify-center">
                <i class="fas fa-th-large <?= ($current_page == 'dashboard.php') ? 'text-blue-500' : 'group-hover:text-blue-400' ?>"></i>
            </div>
            <span class="hidden lg:block ml-4 font-semibold text-sm tracking-wide">Dashboard</span>
        </a>

        <a href="kelola_barang.php" 
           class="flex items-center group p-4 rounded-2xl transition-all duration-200 <?= ($current_page == 'kelola_barang.php') ? 'bg-white/10 text-white shadow-sm' : 'hover:bg-white/5 hover:text-gray-200' ?>">
            <div class="min-w-[30px] flex justify-center">
                <i class="fas fa-box <?= ($current_page == 'kelola_barang.php') ? 'text-blue-500' : 'group-hover:text-blue-400' ?>"></i>
            </div>
            <span class="hidden lg:block ml-4 font-semibold text-sm tracking-wide">Inventaris Barang</span>
        </a>

        <a href="laporan_peminjaman.php" 
           class="flex items-center group p-4 rounded-2xl transition-all duration-200 <?= ($current_page == 'laporan_peminjaman.php') ? 'bg-white/10 text-white shadow-sm' : 'hover:bg-white/5 hover:text-gray-200' ?>">
            <div class="min-w-[30px] flex justify-center">
                <i class="fas fa-file-invoice <?= ($current_page == 'laporan_peminjaman.php') ? 'text-blue-500' : 'group-hover:text-blue-400' ?>"></i>
            </div>
            <span class="hidden lg:block ml-4 font-semibold text-sm tracking-wide">Laporan Pinjam</span>
        </a>

        <a href="registrasi.php" 
           class="flex items-center group p-4 rounded-2xl transition-all duration-200 <?= ($current_page == 'registrasi.php') ? 'bg-white/10 text-white shadow-sm' : 'hover:bg-white/5 hover:text-gray-200' ?>">
            <div class="min-w-[30px] flex justify-center">
                <i class="fas fa-user-plus <?= ($current_page == 'registrasi.php') ? 'text-blue-500' : 'group-hover:text-blue-400' ?>"></i>
            </div>
            <span class="hidden lg:block ml-4 font-semibold text-sm tracking-wide">Manage Users</span>
        </a>
    </nav>

    <div class="px-4 mt-auto border-t border-white/5 pt-6 pb-4">
        <a href="../logout.php" 
           class="flex items-center p-4 rounded-2xl text-red-400 hover:bg-red-500/10 transition-all duration-200 group">
            <div class="min-w-[30px] flex justify-center">
                <i class="fas fa-power-off group-hover:rotate-90 transition-transform duration-300"></i>
            </div>
            <span class="hidden lg:block ml-4 font-bold text-sm">Sign Out</span>
        </a>
    </div>
</aside>