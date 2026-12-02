# Product Management — Laravel CRUD

Aplikasi web sederhana untuk mengelola data produk menggunakan Laravel, MySQL, Blade, dan Tailwind CSS.

## Teknologi

- Laravel 13
- PHP 8.4
- MySQL 8
- Blade Template
- Tailwind CSS

## Fitur

- Menampilkan daftar produk.
- Menambahkan produk baru.
- Mengedit informasi produk.
- Menghapus produk dengan konfirmasi.
- Validasi nama, harga, dan stok.
- Format harga Rupiah dengan pemisah ribuan.
- Pagination daftar produk.
- Seeder untuk membuat minimal 5 contoh produk.

## Struktur Data Produk

| Kolom | Tipe |
|---|---|
| id | BIGINT, Primary Key |
| name | VARCHAR(100) |
| description | TEXT, Nullable |
| price | DECIMAL(10,2) |
| stock | INTEGER, Default 0 |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

## Instalasi

Clone repository:

```bash
git clone https://github.com/MikeDeath11/technical-test-web.git
cd technical-test-web
```

Install dependencies:

```bash
composer install
npm install
```

Buat file konfigurasi:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur koneksi database MySQL pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=technical_test_web
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `technical_test_web` di MySQL terlebih dahulu.

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

## Developer

Mikhael Prawira Gunawan

Universitas Buddhi Dharma — Teknik Informatika
