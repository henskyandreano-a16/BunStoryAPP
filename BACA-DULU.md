# Cara menimpa ke proyek Laravel Anda (Laravel 11 / 12)

1. CADANGKAN dulu: salin seluruh folder proyek Anda ke tempat lain.
2. Ekstrak zip ini langsung di folder proyek (folder yang ada file `artisan`), pilih "Replace / Timpa".
3. Di terminal folder proyek:

       php artisan optimize:clear
       php artisan migrate
       php artisan db:seed --class=ProductSeeder
       php artisan serve

JANGAN pakai `migrate:fresh` karena menghapus semua data.

Pembeli: http://127.0.0.1:8000
Admin:   http://127.0.0.1:8000/admin  (password awal: bunstory123)

## Catatan
- routes/web.php lama Anda akan tertimpa. Kalau ada halaman lain di sana, pindahkan lagi dari cadangan.
- Tabel baru berawalan `bs_` agar tidak bentrok. Data menu/pesanan lama tetap ada di database, tetapi tidak ditampilkan.
- Password & rekening: config/toko.php
- QRIS: simpan gambar sebagai public/images/qris.png
- Foto menu: upload di Admin > Kelola Menu
