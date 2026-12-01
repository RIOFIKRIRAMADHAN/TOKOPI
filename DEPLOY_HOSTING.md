# Upload Tokopi ke Rumahweb (Unlimited S, cPanel)

Hasil akhir:

| Alamat | Isi | Folder di project |
|---|---|---|
| https://tokopi.my.id | Website company profile | `company/` |
| https://admin.tokopi.my.id | Backoffice: login, dashboard, POS, laporan | `login.php`, `views/`, `actions/`, `api/` |
| https://order.tokopi.my.id | Pesan dari meja (QR) | `customer/` |

Ketiganya memakai **satu folder yang sama** (`public_html`). `.htaccess` membaca nama subdomain lalu membuka folder yang sesuai, dan `url()` di `includes/helpers.php` membuat link sesuai `.env`.

## 1. Siapkan di cPanel

1. **Versi PHP**: *Select PHP Version* → pilih **7.4** (bisa juga 8.x). Pastikan ekstensi `pdo_mysql`, `curl`, `mbstring`, `openssl`, dan `gd` aktif.
2. **Database**: buka *Database Wizard* (menu *Manage My Databases* isinya sama, hanya tidak dipandu):
   1. *Create A Database*: isi `tokoku` → *Next Step*.
   2. *Create Database Users*: isi username `tokopi` dan password. Hindari tanda kutip (`'` `"`) dan spasi di password. → *Create User*.
   3. *Add User to the Database*: centang **ALL PRIVILEGES** → *Next Step*.

   Catat nama **lengkap** database dan user beserta awalannya (mis. `namaakun_tokoku` dan `namaakun_tokopi`), juga password-nya. Ketiganya diisi ke `.env` di langkah 4. *Remote Database Access* tidak perlu diatur karena web dan database ada di server yang sama.
3. **Subdomain**: *Domains* (atau *Subdomains*) → buat `admin.tokopi.my.id` dan `order.tokopi.my.id`. **Document root keduanya diisi `public_html`**, sama dengan domain utama. Kalau cPanel tidak mengizinkan, minta CS Rumahweb mengaturnya.
4. **SSL**: *SSL/TLS Status* → jalankan **AutoSSL** sampai `tokopi.my.id`, `www.tokopi.my.id`, `admin.tokopi.my.id`, dan `order.tokopi.my.id` bergembok hijau.

## 2. Upload file

Upload isi folder `tokopi-hosting` ke `public_html/`, tanpa yang berikut:

- `.env` (laptop), `.git/`, `.claude/`, `dev/`
- `_backfill*.php`, `_debug_*.php`, `_test_*.php`, `seed_*.php`, `test_env.php`, `test_midtrans_status.php`, `customer/debug_logout.php`
- `storage/*.log`, file `*.md`

Yang **wajib ikut**: `vendor/`, `uploads/` (foto produk), `.htaccess`, dan `uploads/.htaccess`.

Paling mudah: buat ZIP, upload lewat *File Manager*, lalu *Extract* di `public_html`. Pastikan folder `uploads/products`, `uploads/avatars`, dan `storage` bisa ditulis (permission 755).

## 3. Database

*phpMyAdmin* → pilih database baru → *Import* → file SQL hasil export dari laptop (`tokoku`).

## 4. Buat `.env` di server

Di *File Manager*, buat file `public_html/.env`:

```
APP_NAME=Tokopi
APP_URL=https://admin.tokopi.my.id
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta

DB_HOST=localhost
DB_PORT=3306
DB_NAME=namaakun_tokoku
DB_USER=namaakun_tokopi
DB_PASS=password-database

MIDTRANS_SERVER_KEY=...
MIDTRANS_CLIENT_KEY=...
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_QRIS_ACQUIRER=gopay

LOCKED_TABLE_TOKENS=4fc72fb30a6193b7b7fa69cf

URL_MODE=subdomain
URL_COMPANY=https://tokopi.my.id
URL_ADMIN=https://admin.tokopi.my.id
URL_ORDER=https://order.tokopi.my.id
```

`.htaccess` memblokir `.env` dari browser, jadi file ini aman di `public_html`.

## 5. Midtrans

Tidak perlu mengisi Notification URL di dashboard Midtrans. Setiap transaksi otomatis mengirim alamat webhook `https://admin.tokopi.my.id/api/midtrans_webhook.php`. Kalau webhook tidak sampai, status tetap dicek langsung ke Midtrans dari halaman QRIS.

## 6. Cek setelah online

- [ ] `https://tokopi.my.id` membuka website, dan menu/foto tampil
- [ ] `https://admin.tokopi.my.id` membuka login, lalu bisa masuk ke dashboard
- [ ] `https://admin.tokopi.my.id/.env` dan `/config/database.php` → **403** (diblokir)
- [ ] **Ganti semua password akun demo** (README) sebelum alamat dibagikan
- [ ] Meja & QR → **cetak ulang QR**: QR lama masih mengarah ke ngrok/localhost, QR baru mengarah ke `https://order.tokopi.my.id/t.php?token=...`
- [ ] Scan QR dengan HP → menu → pesan → bayar QRIS sandbox → status jadi lunas
- [ ] Pesanan muncul di Antrian QR admin

## Ganti nama subdomain / domain

- Subdomain `admin.` dan `order.` dikenali dari awalan nama host di `.htaccess` (`^admin\.`, `^order\.`).
- Domain utama dikenali dari pola `tokopi.my.id` di `.htaccess`. Kalau domain diganti, ubah pola itu dan isi `URL_*` di `.env`.
