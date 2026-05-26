# TODO - Koneksi Database MySQL (phpMyAdmin) ke Laravel

- [ ] Buat database `belajar_laravel` di phpMyAdmin
- [ ] Edit file `.env`:
  - [ ] set `DB_CONNECTION=mysql`
  - [ ] set `DB_HOST=127.0.0.1`
  - [ ] set `DB_PORT=3306`
  - [ ] set `DB_DATABASE=belajar_laravel`
  - [ ] set `DB_USERNAME=root` (sesuaikan jika beda)
  - [ ] set `DB_PASSWORD=` (sesuaikan jika ada)
- [ ] Pastikan `APP_KEY` sudah terisi (jalankan `php artisan key:generate` bila perlu)
- [ ] Jalankan migration: `php artisan migrate`
- [ ] Bersihkan cache config: `php artisan config:clear`
- [ ] Verifikasi koneksi (buka aplikasi / cek error log bila gagal)

