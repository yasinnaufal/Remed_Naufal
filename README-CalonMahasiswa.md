# Paket File Tambahan — Calon Mahasiswa (Laravel 11 + Filament 3)

Paket ini berisi file-file siap tempel untuk resource **CalonMahasiswa**.
Gunakan pada project Laravel 11 fresh + Filament 3.

## Langkah Cepat

1) Buat project & install Filament:
```bash
composer create-project laravel/laravel calon-mhs
cd calon-mhs
cp .env.example .env
php artisan key:generate
composer require filament/filament:"^3.2"
php artisan filament:install
```

2) Siapkan database di `.env`:
```
DB_DATABASE=calon_mhs
DB_USERNAME=root
DB_PASSWORD=
```

3) **Tempelkan isi zip ini** ke root project Laravel (izin overwrite bila diminta).
   Struktur file akan menaruh:
   - Model, Migration, Factory, Seeder
   - Filament Resource + Pages
   - Blade view untuk page custom
   - Contoh `.env.example.additions` (opsional)

4) Jalankan:
```bash
php artisan migrate --seed
php artisan make:filament-user
php artisan serve
```
Buka panel: `/admin`

## Fitur
- ID auto-increment sebagai Nomor Calon Mahasiswa
- Form:
  - Nama (string)
  - Fakultas (select)
  - Program Studi (select **tergantung fakultas**)
  - Tahun Masuk (integer, 4 digit, min 2023)
- Tabel list + filter Fakultas, Program Studi, Tahun Masuk (>=)
- Halaman khusus "Daftar (View Only)" sebagai tampilan readonly

## Catatan
- Pilihan fakultas & prodi didefinisikan sekali di `App\Models\CalonMahasiswa::FAKULTAS`.
- Jika ingin menambah pilihan, cukup edit konstanta tersebut.

Selesai. Selamat mengerjakan!
