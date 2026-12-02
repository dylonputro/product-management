# Product Management

Aplikasi CRUD produk sederhana menggunakan Laravel, Blade, dan Tailwind CSS.

## Requirement
- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL

## Instalasi
```bash
git clone <url-repo>
cd product-management
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database `product_management`, lalu sesuaikan `DB_*` di file `.env`.

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

Buka http://127.0.0.1:8000

## Fitur
- List produk (dengan pagination)
- Tambah produk dengan validasi
- Edit produk
- Hapus produk dengan konfirmasi
- Seeder 6 data contoh