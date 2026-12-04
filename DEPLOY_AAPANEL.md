# 📘 Panduan Deploy AppLauncher Dashboard (PHP + MySQL) di aaPanel

Dashboard ini sudah dikonversi penuh dari Node.js/Express (JSON storage) menjadi
**PHP + MySQL**, sehingga bisa dijalankan langsung di aaPanel tanpa Node.js,
tanpa PM2, dan tanpa reverse proxy port — cukup PHP-FPM + Nginx/Apache standar.

---

## 📦 1. Persiapan File

1. Extract seluruh isi folder `dashboard_php/` ke komputer Anda.
2. Upload seluruh isi folder tersebut ke server, ke dalam folder root domain,
   misalnya: `/www/wwwroot/dashboard.domainanda.com/`

Struktur akhir di server harus terlihat seperti ini:

```
/www/wwwroot/dashboard.domainanda.com/
├── admin/                  ← handler aksi admin (add, edit, delete, dst)
├── database/
│   └── dashboard-schema.sql ← import ini ke MySQL
├── includes/                ← logic PHP (jangan diakses langsung)
├── uploads/                  ← folder upload logo/icon (harus writable)
├── config.php                ← EDIT kredensial database di sini
├── index.php                 ← halaman dashboard publik
├── admin_entry.php           ← controller URL bersih "/admin" (mulai di sini)
├── login.php                 ← form login (fallback)
├── logout.php
├── admin.php                 ← isi panel admin (fallback)
├── setup.php                 ← buat akun admin pertama kali
├── manifest.php
└── .htaccess
```

---

## 🗄️ 2. Buat Database MySQL di aaPanel

1. Login ke aaPanel → menu **Database** → **Add database**.
2. Isi:
   - **Database name**: misalnya `dashboard_db`
   - **Username**: misalnya `dashboard_user`
   - **Password**: buat password yang kuat (klik ikon 🎲 untuk generate otomatis)
   - **Access permission**: `Local service only` (localhost) sudah cukup, karena
     PHP dan MySQL berjalan di server yang sama.
3. Klik **Submit**. Catat ketiga nilai (nama DB, username, password) — akan
   dipakai di langkah 4.

---

## 📥 3. Import Skema Database

**Cara A — via phpMyAdmin (lebih mudah):**
1. Di aaPanel, buka **Database** → klik ikon phpMyAdmin di sebelah database
   yang baru dibuat (atau install phpMyAdmin dari App Store bila belum ada).
2. Pilih database `dashboard_db` → tab **Import** → pilih file
   `database/dashboard-schema.sql` dari komputer Anda → klik **Go**.

**Cara B — via SSH/Terminal aaPanel:**
```bash
mysql -u dashboard_user -p dashboard_db < /www/wwwroot/dashboard.domainanda.com/database/dashboard-schema.sql
```
(masukkan password database saat diminta)

Skema ini akan membuat 5 tabel: `admin_users`, `apps`, `settings`,
`telegram_config`, `system_config` — lengkap dengan data default (judul
"AppLauncher", timezone Asia/Jakarta, dsb). Tabel `admin_users` **sengaja
dibiarkan kosong** — akun admin dibuat di langkah 6.

---

## ⚙️ 4. Edit config.php

Buka file `config.php` (via aaPanel **File Manager** atau editor SSH), lalu
sesuaikan bagian ini dengan data database dari langkah 2:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'dashboard_db');       // ganti sesuai nama DB Anda
define('DB_USER', 'dashboard_user');     // ganti sesuai username DB Anda
define('DB_PASS', 'PASSWORD_ANDA_DISINI'); // ganti sesuai password DB Anda
```

Simpan file.

---

## 🌐 5. Buat Website di aaPanel

1. Menu **Website** → **Add site**.
2. **Domain**: masukkan domain/subdomain Anda, misal `dashboard.domainanda.com`
3. **Root directory**: arahkan ke folder tempat Anda upload file
   (`/www/wwwroot/dashboard.domainanda.com`)
4. **PHP Version**: pilih **PHP 7.4 atau lebih baru** (rekomendasi PHP 8.1+).
   Pastikan extension berikut aktif di PHP tersebut (biasanya sudah aktif
   secara default di aaPanel): `pdo_mysql`, `mbstring`, `curl`, `json`,
   `fileinfo`.
5. **Database**: karena database sudah dibuat manual di langkah 2, di sini
   bisa pilih "Don't create" / lewati saja.
6. Klik **Submit**.

Jika Anda menggunakan **Cloudflare Tunnel** (seperti project Absensi V3 Anda
sebelumnya), arahkan tunnel ke `http://127.0.0.1:80` (atau port yang dipakai
website ini di aaPanel) tanpa perlu setting port khusus seperti versi
Node.js — tidak ada proses PM2 yang perlu dijalankan.

---

## 🔐 6. Set Permission Folder `uploads/`

Folder `uploads/` harus bisa ditulis oleh web server (PHP-FPM), karena
dipakai untuk menyimpan logo, favicon, dan icon aplikasi yang diupload lewat
panel admin.

Via aaPanel **File Manager**: klik kanan folder `uploads` → **Permissions**
→ set ke `755`, owner **www** (atau user PHP-FPM situs Anda).

Via SSH:
```bash
cd /www/wwwroot/dashboard.domainanda.com
chown -R www:www uploads/
chmod -R 755 uploads/
```

---

## 👤 7. Buat Akun Admin Pertama

1. Buka `https://dashboard.domainanda.com/setup.php` di browser.
2. Isi **username** dan **password** admin sesuai keinginan Anda (bebas,
   tidak harus `admin`/`admin123`).
3. Klik **Buat Akun Admin**.
4. **PENTING — SETELAH BERHASIL:** hapus file `setup.php` dari server via
   aaPanel File Manager, agar tidak bisa diakses siapa pun lagi. Halaman ini
   otomatis menolak akses begitu ada 1 akun admin, tapi menghapus filenya
   tetap langkah paling aman.

Sekarang Anda bisa login lewat `https://dashboard.domainanda.com/admin`.

---

## 🔗 7b. Aktifkan URL Bersih "/admin" (Pseudo-static)

Panel admin dirancang untuk diakses lewat URL bersih **`/admin`** (bukan
`/login.php` atau `/admin.php`). Ini butuh satu langkah tambahan tergantung
web server yang dipakai situs Anda di aaPanel:

**Jika situs pakai Nginx (default aaPanel):**
1. Di aaPanel, buka **Website** → klik situs Anda → **URL rewrite**
   (atau ikon "URL伪静态" / **Pseudo-static** langsung dari daftar situs).
2. Pilih mode **0.Current** / **Custom** (kotak kode kosong), lalu **hapus
   semua isi kotak** dan tempel konfigurasi berikut — pakai *exact match*
   (`location =`) supaya prioritasnya paling tinggi dan tidak bentrok dengan
   rule lain di aaPanel:
   ```
   location = /admin {
       rewrite ^ /admin_entry.php last;
   }
   location = /admin/ {
       rewrite ^ /admin_entry.php last;
   }
   ```
   > ⚠️ Jangan menambahkan kata `nginx` atau teks lain di baris pertama —
   > isi kotak **hanya** 5 baris konfigurasi di atas. Menambahkan kata lain
   > akan membuat Nginx gagal reload (`unknown directive`) dan situs jadi
   > tidak bisa diakses sama sekali.
3. Klik **Save**. Pastikan **tidak muncul popup error** — kalau muncul
   error `nginx: configuration file test failed`, berarti ada karakter
   tambahan yang tidak sengaja ikut ter-paste; hapus dan ulangi langkah 2.
4. Coba akses `https://dashboard.domainanda.com/admin` (tanpa maupun
   dengan trailing slash `/` di akhir) — dua-duanya harus berhasil.

**Jika masih muncul 403 Forbidden setelah rule di atas tersimpan tanpa
error:** kemungkinan ada plugin keamanan/WAF aaPanel (misalnya *Nginx
Web Application Firewall*) yang secara default memblokir path yang
mengandung kata "admin". Cek di **App Store** aaPanel apakah ada plugin
firewall/security terpasang, lalu whitelist path `/admin` untuk situs ini.

**Jika situs pakai Apache:**
Tidak perlu langkah tambahan — aturan rewrite sudah otomatis aktif lewat
file `.htaccess` yang sudah ada di root project, selama `mod_rewrite` dan
`AllowOverride All` aktif di server (biasanya sudah default di aaPanel).

**Belum sempat setting pseudo-static?** Tidak masalah — dashboard tetap bisa
diakses sepenuhnya lewat URL lama `https://dashboard.domainanda.com/login.php`
dan `https://dashboard.domainanda.com/admin.php` sebagai fallback, sampai
Anda sempat mengaktifkan rewrite di atas.

---

## ✅ 8. Selesai — Cek Fungsional

- Dashboard publik: `https://dashboard.domainanda.com/` (atau `/index.php`)
- Panel admin: `https://dashboard.domainanda.com/admin`
- Tambahkan aplikasi pertama Anda lewat tab **⚙ Aplikasi**
- Atur judul, logo, favicon lewat tab **🎨 Tampilan**
- Setup Telegram & backup otomatis lewat tab **💾 Setting**

---

## 🔄 Perbedaan dari Versi Node.js (Referensi)

| Fitur | Versi Node.js (lama) | Versi PHP (baru) |
|---|---|---|
| Penyimpanan data | File JSON (`apps.json`, `settings.json`, dst) | Tabel MySQL |
| Server | Express + PM2, port custom | PHP-FPM + Nginx/Apache (standar aaPanel) |
| Deploy | Perlu `npm install`, PM2, reverse proxy | Upload file + import SQL, langsung jalan |
| Update via ZIP upload | Ada (aktif) | **Dinonaktifkan** demi keamanan hosting (lihat catatan di bawah) |
| Autentikasi | express-session + bcryptjs | PHP native session + `password_hash()` |
| Backup/Restore | File JSON + gambar base64 | Sama persis (format kompatibel, versi 3) — backup dari versi Node.js lama (v2) tetap bisa di-restore |
| Kirim backup ke Telegram | node-telegram-bot-api | cURL langsung ke Telegram Bot API |
| Auto backup harian | `node-cron` di dalam proses Node.js | Perlu **Cron Job aaPanel** (lihat bawah) |

### Catatan keamanan: fitur "Update via upload ZIP" dihilangkan
Versi Node.js punya fitur upload file ZIP untuk menimpa kode aplikasi dari
panel admin. Fitur ini **sengaja tidak dibawa** ke versi PHP karena berisiko
tinggi di lingkungan shared hosting/aaPanel (rawan disalahgunakan untuk
menimpa kode dengan webshell bila kredensial admin bocor). Untuk update kode,
gunakan **aaPanel File Manager** atau **`git pull`** via Terminal aaPanel.

### Mengaktifkan Auto Backup Harian ke Telegram (Cron Job)
Karena versi PHP tidak punya proses Node.js yang berjalan terus-menerus,
auto-backup harian perlu dijadwalkan lewat **Cron Job aaPanel**:

1. Aktifkan toggle **Auto Backup Harian** di tab Setting dan simpan.
2. Di aaPanel, buka menu **Cron Job** → **Add Cron Job**.
3. **Task Type**: `Access URL`
4. **Execution cycle**: `Every day`, jam sesuaikan dengan jam yang Anda pilih
   di panel admin.
5. **URL**:
   `https://dashboard.domainanda.com/admin/cron_backup.php?key=GANTI_DENGAN_TOKEN_RAHASIA`

   > File `admin/cron_backup.php` disediakan sebagai endpoint khusus cron
   > (tidak perlu login session, tapi dilindungi oleh secret key). Buka file
   > tersebut dan ganti `CRON_SECRET_KEY` dengan token rahasia Anda sendiri
   > sebelum dipakai, lalu gunakan token yang sama di URL cron job.

---

## 🛠️ Troubleshooting

**"Koneksi database gagal"**
→ Periksa kembali `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` di `config.php`.
Pastikan user database punya akses ke database tersebut (cek di aaPanel →
Database → Permission).

**Halaman blank / 500 Error**
→ Aktifkan PHP error log di aaPanel (Website → situs Anda → Config → PHP
error log), atau cek `www/wwwroot/domainanda/logs`. Penyebab umum: extension
`pdo_mysql` belum aktif di versi PHP yang dipilih.

**Upload logo/icon gagal**
→ Pastikan folder `uploads/` writable (lihat langkah 6), dan cek
`upload_max_filesize` & `post_max_size` di pengaturan PHP aaPanel (Website →
situs Anda → Config → PHP → php.ini) minimal `4M`.

**Lupa password admin**
→ Buka phpMyAdmin, buka tabel `admin_users`, hapus baris akun admin yang ada,
lalu buka kembali `setup.php` untuk membuat akun baru.

**Ingin pindah server / migrasi**
→ Gunakan fitur **Download Backup** di tab Setting sebelum pindah, lalu
**Restore** di instalasi baru setelah `setup.php` selesai dijalankan.
