# Bacakuu - Sistem Manajemen Buku Digital

Proyek ini adalah sistem CRUD sederhana untuk mengelola data buku digital menggunakan **Laravel 12**, **MySQL**, dan **Tailwind CSS**. Desain menggunakan tema gelap (dark theme) yang modern dan elegan.

## Fitur Utama
1. **CRUD Buku**: Menambah, melihat, mengubah, dan menghapus data buku.
2. **Upload Gambar**: Fitur upload cover buku dengan validasi.
3. **Validasi Form**: Keamanan data input menggunakan validasi Laravel.
4. **Dark Mode UI**: Tampilan modern dengan Tailwind CSS.
5. **Responsive**: Tampilan optimal di desktop, tablet, dan mobile.

## Persyaratan Sistem
- PHP >= 8.2
- Composer
- MySQL Database
- Node.js & NPM (untuk aset Tailwind)

## Cara Instalasi
1. **Ekstrak File Project**
2. **Konfigurasi Database**
   - Buat database baru bernama `bacakuu` di MySQL Anda.
   - Import file `database.sql` ke dalam database tersebut.
3. **Konfigurasi .env**
   - Pastikan pengaturan database di file `.env` sudah benar:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=bacakuu
     DB_USERNAME=root
     DB_PASSWORD=
     ```
4. **Instal Dependensi**
   ```bash
   composer install
   npm install
   ```
5. **Generate App Key**
   ```bash
   php artisan key:generate
   ```
6. **Link Storage**
   ```bash
   php artisan storage:link
   ```
7. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser Anda.

## Struktur Folder Penting
- `app/Http/Controllers/BookController.php`: Logika bisnis CRUD.
- `app/Models/Book.php`: Model untuk tabel books.
- `database/migrations/`: File migrasi database.
- `resources/views/`: File tampilan Blade (layout, index, create, edit).
- `public/css/style.css`: File CSS eksternal untuk animasi.
- `public/js/scripts.js`: File JS eksternal untuk interaksi UI.

---
Dibuat untuk tugas kuliah - 2026
