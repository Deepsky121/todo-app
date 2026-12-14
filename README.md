# 📝 To-Do List App (CodeIgniter 4)

Aplikasi manajemen tugas (_To-Do List_) berbasis web yang dibangun menggunakan **CodeIgniter 4** dan **Bootstrap 5**. Aplikasi ini memudahkan pengguna untuk mencatat, memantau, dan mengelola daftar aktivitas harian secara efisien.

## ✨ Fitur Utama

- **Tambah Tugas:** Menambahkan daftar tugas baru beserta detailnya.
- **Lihat Daftar Tugas:** Menampilkan semua tugas dengan tampilan antarmuka yang bersih dan responsif.
- **Update / Tandai Selesai:** Mengubah status atau memperbarui data tugas.
- **Hapus Tugas:** Menghapus tugas yang sudah tidak diperlukan.
- **Notifikasi Flashdata:** Pesan konfirmasi interaktif saat aksi berhasil dilakukan.

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.2+, CodeIgniter 4
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **Database:** MySQL / MariaDB
- **Web Server Lokal:** XAMPP / Laragon

## 🚀 Cara Menjalankan Project Secara Lokal

1. **Clone repository ini:**

   ```bash
   git clone https://github.com
   cd todo-app
   ```

2. **Install dependensi menggunakan Composer:**

   ```bash
   composer install
   ```

3. **Konfigurasi file environment:**
   Salin file `env` menjadi `.env`:

   ```bash
   cp env .env
   ```

   Buka file `.env`, lalu sesuaikan pengaturan `app.baseURL` dan koneksi database MySQL kamu:

   ```env
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = nama_database_kamu
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```

4. **Siapkan Database:**
   - Buat database baru di phpMyAdmin sesuai nama pada `.env`.
   - Import file `.sql` database atau jalankan migrasi jika tersedia (`php spark migrate`).

5. **Jalankan server lokal:**
   ```bash
   php spark serve
   ```
   Buka browser dan akses `http://localhost:8080`.
