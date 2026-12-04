# SAMDA – Bank Sampah Kampus

Aplikasi Laravel untuk pencatatan dan pengelolaan setoran sampah kampus. Versi ini menggunakan **penyimpanan file JSON lokal**, bukan MySQL, MariaDB, atau SQLite. Tidak perlu membuat database, membuka phpMyAdmin, atau mengaktifkan ekstensi PDO database.

## Fitur
- Login dan logout dengan autentikasi Laravel berbasis file JSON.
- Dua role: Admin dan User.
- Middleware `auth` untuk halaman yang memerlukan login.
- Middleware `role:admin` untuk fitur edit dan hapus.
- CRUD setoran sampah (Create, Read, Update, Delete).
- User hanya melihat data setoran miliknya; Admin dapat melihat dan mengelola seluruh setoran.
- Blade layout tetap menggunakan `@extends`, `@section`, `@yield`, dan `@include`.

## Penyimpanan data
Data dibuat otomatis saat aplikasi pertama kali dijalankan dan disimpan pada:
- `storage/app/data/users.json`
- `storage/app/data/setoran_sampah.json`

File JSON tersebut merupakan penyimpanan data berbasis file, bukan database relasional SQL. Jangan menghapus file JSON tersebut jika ingin mempertahankan data yang sudah dimasukkan. Pastikan folder `storage/app/data` memiliki izin tulis.

## Persyaratan
- PHP 8.2 atau lebih baru dengan ekstensi standar Laravel (tidak memerlukan `pdo_mysql` atau `pdo_sqlite`).
- Composer.

## Cara menjalankan
1. Ekstrak ZIP.
2. Buka terminal pada folder `bank-sampah`.
3. Jalankan:
   ```bash
   composer install
   ```
4. Salin `.env.example` menjadi `.env` (Windows CMD):
   ```bat
   copy .env.example .env
   ```
   Linux/macOS:
   ```bash
   cp .env.example .env
   ```
5. Buat application key:
   ```bash
   php artisan key:generate
   ```
6. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

**Tidak perlu** menjalankan `php artisan migrate`, `db:seed`, mengaktifkan MySQL, atau membuat database SQL.

## Akun demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@kampus.ac.id | admin12345 |
| User | user@kampus.ac.id | user12345 |

Akun demo dan dua contoh setoran dibuat otomatis ketika file JSON belum tersedia. Password disimpan dalam bentuk hash.

## Struktur penyimpanan
`users.json` dan `setoran_sampah.json` menyimpan data terpisah. Setiap baris setoran memiliki `user_id` sebagai referensi ke pengguna yang membuatnya. Relasi ini dikelola oleh aplikasi, bukan foreign key database.

## Catatan persyaratan UAS
Versi file JSON ini memenuhi fungsi CRUD dan pembatasan akses aplikasi, tetapi **tidak memenuhi secara literal persyaratan “CRUD menggunakan Database”** apabila dosen mensyaratkan database relasional seperti MySQL, PostgreSQL, atau SQLite. File JSON adalah penyimpanan file, bukan database SQL.
