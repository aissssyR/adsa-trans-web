# Adsa Trans Wisata (Laravel 11/12, PHP 8.2+)

## Instalasi
1. `composer create-project laravel/laravel adsa-web`
2. Salin folder `app`, `config`, `database`, `resources`, `routes` ke `adsa-web` (timpa jika diminta).
3. Tambahkan ke `.env`:

       ADMIN_USER=admin
       ADMIN_PASSWORD=ganti-password-kuat
       COMPANY_WA=628xxxxxxxxxx
       COMPANY_BANK="BCA 000000000 a.n. Adsa Trans Wisata"
       SHEET_WEBHOOK_URL=
       SHEET_TOKEN=token-acak-panjang

4. `php artisan migrate` lalu `php artisan serve`
5. Website: http://localhost:8000, admin: http://localhost:8000/admin

## Sambungkan Google Spreadsheet
1. Buat Spreadsheet baru, buka Extensions > Apps Script.
2. Tempel isi `google/Code.gs`, ganti TOKEN sama dengan SHEET_TOKEN.
3. Deploy > New deployment > Web app. Execute as: Me. Who has access: Anyone.
4. Salin URL (berakhiran /exec) ke SHEET_WEBHOOK_URL, lalu `php artisan config:clear`.

Sinkron satu arah (website ke Sheet). Edit data lewat panel admin.
Jika sinkron gagal, buka admin lalu klik Simpan pada booking tersebut.

## Paket, logo, dan WhatsApp
- Kelola paket, foto, dan logo di `/admin/paket` (JPG, PNG, atau WEBP, maks 2 MB).
- Isi COMPANY_WA dengan format 628xx. Pelanggan diarahkan ke WA setelah booking.
- Tombol "Kirim ke WA" membuka chat berisi link invoice; tekan kirim di WhatsApp.
- APP_URL dan website harus online agar link invoice bisa dibuka pelanggan.

## Sebelum online
Ganti paket dan harga di `/admin/paket`, set APP_DEBUG=false, dan pakai HTTPS.
