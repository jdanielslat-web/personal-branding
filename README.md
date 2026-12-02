# Personal Branding Website

Website Personal Branding yang dikembangkan menggunakan Laravel dan MySQL sebagai bagian dari tugas AFL-2 Web Development. Website ini menampilkan informasi pribadi, portofolio proyek, dan artikel blog secara dinamis melalui database.

## Fitur Utama

### 1. Halaman Publik
- Halaman Home untuk memperkenalkan diri.
- Halaman About untuk menampilkan informasi pribadi.
- Halaman Portfolio untuk menampilkan proyek.
- Halaman Blog untuk menampilkan artikel.
- Halaman Contact untuk menampilkan informasi kontak.

### 2. Pengelolaan Portfolio
- Menambahkan portfolio baru.
- Menampilkan daftar portfolio.
- Mengubah informasi portfolio.
- Menghapus portfolio.
- Mengunggah dan memperbarui gambar portfolio.
- Menghubungkan portfolio dengan teknologi yang digunakan.
- Pencarian berdasarkan judul dan deskripsi.
- Filter berdasarkan teknologi.
- Pengurutan berdasarkan tanggal dan judul.
- Pagination untuk membatasi jumlah data.

### 3. Pengelolaan Blog
- Menambahkan artikel baru.
- Menampilkan daftar artikel.
- Mengubah dan menghapus artikel.
- Menghasilkan slug berdasarkan judul artikel.
- Mengunggah gambar sampul artikel.
- Mengelompokkan artikel berdasarkan kategori.
- Pencarian dan pengurutan artikel.
- Pagination.
- Menampilkan detail artikel.

### 4. Komentar Blog
- Pengunjung dapat memberikan komentar.
- Form komentar dilengkapi validasi.
- Menampilkan daftar komentar pada halaman detail artikel.

## Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- HTML
- CSS
- JavaScript
- Blade Templates
- Vite

## Struktur Database

Database menggunakan MySQL dengan tabel berikut:

- `technologies`
- `portfolios`
- `portfolio_technologies`
- `categories`
- `blogs`
- `blog_comments`

Relationship yang diterapkan:

- Portfolio memiliki relasi many-to-many dengan Technology.
- Blog memiliki relasi many-to-one dengan Category.
- Blog memiliki relasi one-to-many dengan BlogComment.

## Instalasi dan Cara Menjalankan

### 1. Clone Repository

```bash
git clone https://github.com/jdanielslat-web/personal-branding.git
```

### 2. Masuk ke Folder Proyek

```bash
cd personal-branding
```

### 3. Instal Dependencies

```bash
composer install
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

`personal_branding_db`

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=personal_branding_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat struktur tabel dan mengisi database dengan data awal untuk pengujian.

### 8. Buat Storage Link

```bash
php artisan storage:link
```

### 9. Build Frontend Assets

```bash
npm run build
