# Aplikasi E-Commerce Takeaway Sederhana (Laravel)

## Cara Instalasi & Menjalankan
1. Buat proyek Laravel baru:
   ```bash
   composer create-project laravel/laravel toko-takeaway
   cd toko-takeaway
   ```
2. Salin seluruh folder (`database`, `app`, `routes`, `resources`) dari arsip ini ke dalam folder proyek Laravel Anda (timpa file yang ada).
3. Atur koneksi database MySQL Anda di file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. Jalankan perintah migrasi dan storage link:
   ```bash
   php artisan storage:link
   php artisan migrate
   php artisan serve
   ```
5. Akses:
   - **Halaman Pembeli:** `http://127.0.0.1:8000/`
   - **Dashboard Admin:** `http://127.0.0.1:8000/admin`
