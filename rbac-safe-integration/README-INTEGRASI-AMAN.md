# RBAC safe integration bundle

Paket ini dibuat sebagai pengganti cara copy/replace seluruh folder. Jangan copy seluruh folder `app`, `database`, atau `routes`.

## Isi
- `rbac-safe.patch`: perubahan terarah terhadap file yang sudah ada, dibuat berdasarkan file project yang sebelumnya kamu unggah.
- `additions/database/migrations/...`: migration baru untuk tabel RBAC.
- `review/`: salinan versi hasil perubahan untuk dibandingkan jika patch tidak dapat diterapkan.

## Cara paling aman (disarankan)
1. Backup project dan database.
2. Pastikan file project saat ini sama dengan versi yang kamu unggah saat patch disusun.
3. Dari root project, jalankan `git apply --check rbac-safe.patch` (jika memakai Git).
4. Jika tidak ada error, jalankan `git apply rbac-safe.patch`.
5. Salin hanya migration baru dari folder `additions/database/migrations/` ke `database/migrations/`.
6. Jalankan `composer update spatie/laravel-permission`, lalu periksa `git diff` sebelum menjalankan migration.

Jika `git apply --check` gagal, JANGAN paksa. Artinya file sumber sudah berbeda; gunakan file di `review/` sebagai pembanding dan gabungkan bagian RBAC saja.

## Catatan penting
- Jangan replace seluruh `composer.json`; patch hanya menambahkan dependency Spatie.
- Jangan replace seluruh folder `app` atau `database`.
- Jangan jalankan `migrate:fresh`.
- Atur `ADMIN_EMAIL` di `.env` ke email akun admin yang memang sudah ada.
- Jalankan `php artisan migrate` dan `php artisan db:seed` hanya setelah memeriksa diff dan backup.

Patch ini diturunkan dari snapshot file yang diunggah sebelumnya. Jika project lokal sudah berubah sejak snapshot itu, cek patch terlebih dahulu.
