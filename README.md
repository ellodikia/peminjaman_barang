# 📦 ELLGUDANG - Sistem Informasi Peminjaman Barang

ELLGUDANG adalah aplikasi berbasis web yang dirancang untuk memudahkan manajemen inventaris dan proses peminjaman barang secara digital. Aplikasi ini memiliki antarmuka modern, responsif (Tailwind CSS), dan sistem otomatisasi stok yang akurat.

## 🚀 Fitur Utama

### 👤 Fitur Anggota (User)
- **Landing Page Modern**: Tampilan beranda yang informatif.
- **Katalog Barang**: Melihat daftar barang yang tersedia beserta jumlah stoknya secara real-time.
- **Peminjaman Instan**: Mengajukan peminjaman hanya dengan memilih tanggal kembali.
- **Riwayat Peminjaman**: Memantau status barang yang sedang dipinjam atau yang sudah dikembalikan.

### 🔑 Fitur Admin
- **Dashboard Statistik**: Melihat total barang dan transaksi.
- **Laporan Transaksi**: Cetak laporan peminjaman ke format PDF (Print-ready).
- **Manajemen Status**: Mengubah status peminjaman menjadi "Dikembalikan" dengan satu klik.
- **Auto-Restock**: Stok barang di gudang otomatis bertambah kembali saat admin menandai barang telah dikembalikan.

## 🛠️ Teknologi yang Digunakan
- **PHP 8.x** (Native)
- **MySQL** (Database)
- **Tailwind CSS** (Styling)
- **FontAwesome** (Icons)
- **Plus Jakarta Sans** (Typography)

## 📋 Prasyarat Instalan
Sebelum menjalankan proyek ini, pastikan Anda sudah menginstall:
- [XAMPP](https://www.apachefriends.org/) (Apache & MySQL)
- Web Browser (Chrome/Edge/Firefox)

## ⚙️ Cara Instalasi

1. **Clone atau Download** repository ini.
2. Pindahkan folder proyek ke direktori `C:/xampp/htdocs/`.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Buat database baru dengan nama `db_peminjaman_barang`.
5. Import file `db_peminjaman_barang.sql` yang tersedia di dalam folder proyek.
6. Sesuaikan konfigurasi database di file `assets/koneksi.php`:
   ```php
   $conn = mysqli_connect("localhost", "root", "", "db_peminjaman_barang");