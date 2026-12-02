# 📦 PROJECT INVENTORY IN & OUT BARANG

<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

---

## 📌 Tentang Proyek

**Sistem Inventaris Masuk & Keluar Barang** — aplikasi berbasis web yang dibangun menggunakan framework Laravel. Aplikasi ini dibuat untuk mencatat pergerakan stok barang secara terstruktur, mulai dari data barang, transaksi masuk-keluar, hingga laporan stok akhir. Proyek ini diselesaikan sebagai bagian dari tes teknis.

---

## ✨ Fitur

| No | Fitur | Status |
|---|---|---|
| 1 | Kelola Data Barang | ✅ Selesai |
| 2 | Catat Transaksi Barang Masuk | ✅ Selesai |
| 3 | Catat Transaksi Barang Keluar | ✅ Selesai |
| 4 | Perhitungan Stok Akhir Otomatis | ✅ Selesai |
| 5 | Riwayat & Laporan Transaksi | ✅ Selesai |

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 11 / PHP
- **Database:** MySQL
- **Frontend:** Blade Template, Bootstrap
- **Manajemen Dependensi:** Composer

---

## 🚀 Cara Menjalankan Proyek

### Persyaratan
- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM (opsional, untuk kompilasi aset)

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/ardutts/PROJECT-INVENTORY-IN-OUT-BARANG.git

# 2. Masuk ke folder proyek
cd PROJECT-INVENTORY-IN-OUT-BARANG

# 3. Instal dependensi PHP
composer install

# 4. Salin file konfigurasi lingkungan
cp .env.example .env

# 5. Generate kunci aplikasi
php artisan key:generate

# 6. Atur koneksi database
# Buka file .env → sesuaikan nama database, username, dan password

# 7. Jalankan migrasi tabel
php artisan migrate

# 8. (Opsional) Jalankan seeder untuk data awal
php artisan db:seed

# 9. Jalankan server pengembangan lokal
php artisan serve
