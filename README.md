# 📚 RuangBaca – Sistem Informasi Perpustakaan

RuangBaca merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan kegiatan perpustakaan secara digital. Aplikasi ini menyediakan fasilitas pengelolaan data buku, data siswa, peminjaman, pengembalian, serta pemantauan aktivitas perpustakaan.

## ✨ Fitur Aplikasi

### Admin
- Dashboard untuk melihat informasi perpustakaan.
- Mengelola data buku (tambah, tampil, ubah, dan hapus).
- Mengelola data siswa.
- Mengelola transaksi peminjaman buku.
- Menyetujui atau menolak pengajuan peminjaman.
- Mengelola pengembalian buku.
- Melihat laporan peminjaman dan pengembalian.
- Mengunduh laporan dalam format PDF.
- Memantau stok buku dan keterlambatan pengembalian.
- Mengatur ulang password siswa.

### Siswa
- Registrasi dan login akun.
- Melihat katalog buku.
- Melihat detail informasi buku.
- Mengajukan peminjaman buku.
- Melihat riwayat peminjaman.
- Mendapatkan informasi status pengajuan.
- Melihat notifikasi pengingat pengembalian.
- Mengelola profil dan foto profil.
- Mengubah password akun.

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 12
- **Bahasa Pemrograman:** PHP
- **Database:** MySQL
- **Frontend:** Blade, HTML, CSS, JavaScript
- **Tools:** Visual Studio Code, XAMPP, Git, GitHub

## ⚙️ Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone https://github.com/rahmawati10002-dot/ruangbaca.git
   ```

2. Masuk ke folder project:

   ```bash
   cd ruangbaca
   ```

3. Install dependency:

   ```bash
   composer install
   npm install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database pada file `.env` sesuai pengaturan MySQL lokal.

7. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

8. Jalankan aplikasi Laravel:

   ```bash
   php artisan serve
   ```

9. Buka aplikasi melalui browser:

   ```text
   http://127.0.0.1:8000
   ```

## 👩‍💻 Pengembangan

Project RuangBaca dikembangkan menggunakan Laravel dan dikelola dengan Git serta GitHub untuk pencatatan perubahan kode dan pengelolaan versi aplikasi.

---

**RuangBaca – Pengelolaan Perpustakaan Menjadi Lebih Mudah.**