# SIAKAD-Mini (`uas_amos_5`)

Aplikasi Sistem Informasi Akademik Mini berbasis Laravel untuk UAS Rekayasa Web.

## Akun Pengujian
- **Admin:** `admin@siakad.test` / `password123`
- **Dosen (Budi Santoso, S.Kom., M.Kom.):** `dosen@siakad.test` / `password123`
- **Mahasiswa:** `mahasiswa@siakad.test` / `password123`

## Menjalankan Proyek & Test
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve
php artisan test

## Debugging & Perbaikan

1. **ExampleTest gagal (302 vs 200)**
   - **Gejala:** `php artisan test` gagal pada `Tests\Feature\ExampleTest`.
   - **Penyebab:** Route `/` melakukan redirect (302), tidak sesuai asumsi awal test bawaan (200).
   - **Perbaikan:** Menyesuaikan assertion pada `tests/Feature/ExampleTest.php`.

2. **Optimasi relasi / N+1 Query**
   - **Gejala:** Query berulang muncul saat menampilkan data berelasi.
   - **Penyebab:** Lazy loading pada relasi Eloquent.
   - **Perbaikan:** Menerapkan eager loading (`with()`) pada controller/API terkait.

3. **Konfigurasi API & Autentikasi Postman**
   - **Gejala:** Endpoint `/api/v1/*` gagal diakses saat pengujian awal.
   - **Penyebab:** `base_url` atau Bearer Token belum terpasang di request.
   - **Perbaikan:** Mengatur `base_url` dan header autentikasi pada koleksi Postman.