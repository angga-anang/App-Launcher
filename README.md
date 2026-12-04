# AppLauncher Dashboard — Versi PHP + MySQL

Dashboard launcher aplikasi self-hosted, dikonversi dari versi Node.js/Express
(JSON storage) menjadi **PHP + MySQL** agar mudah dideploy di aaPanel tanpa
Node.js/PM2.

## 🚀 Quick Start

Lihat panduan lengkap di **[DEPLOY_AAPANEL.md](DEPLOY_AAPANEL.md)** untuk
langkah instalasi step-by-step di aaPanel (buat database, import schema,
konfigurasi, dst).

Ringkasnya:
1. Upload semua file ke root domain di aaPanel.
2. Buat database MySQL, import `database/dashboard-schema.sql`.
3. Salin `config.example.php` menjadi `config.php`, lalu isi kredensial database.
4. Set folder `uploads/` writable (755).
5. Buka `setup.php` untuk membuat akun admin pertama, lalu hapus file itu.
6. Login lewat `/admin`, mulai kelola aplikasi di sana (lihat bagian
   "Aktifkan URL Bersih /admin" di panduan jika pakai Nginx).

## ✨ Fitur

- **Dashboard publik** — grid kartu aplikasi dengan ikon emoji/gambar, light/dark mode
- **Panel admin di `/admin`** — tambah/edit/hapus/aktif-nonaktifkan aplikasi, login universal (tanpa akun default), password dengan toggle mata untuk lihat/sembunyikan
- **Kustomisasi tampilan** — judul, subjudul, logo header, favicon, logo loading screen
- **Backup & Restore** — export/import seluruh data (aplikasi, pengaturan, gambar) sebagai file `.json`
- **Integrasi Telegram** — kirim backup manual atau otomatis harian (via Cron Job aaPanel) ke Telegram
- **Pengaturan timezone** — dengan preview jam real-time
- **PWA-ready** — bisa "Add to Home Screen" di iOS/Android dengan manifest dinamis

## 📁 Struktur Folder

```
config.php          konfigurasi database & aplikasi (tidak di-commit)
config.example.php  contoh konfigurasi — salin menjadi config.php
index.php            dashboard publik
admin_entry.php       controller URL bersih "/admin" (akses panel mulai di sini)
login.php / logout.php    (fallback, tetap bisa diakses langsung)
admin.php             isi panel admin — tab: Aplikasi, Tampilan, Setting (fallback)
setup.php             buat akun admin pertama (hapus setelah dipakai)
manifest.php           PWA manifest dinamis
admin/                handler aksi (add, edit, delete, settings, backup, dll)
includes/               logic inti (db, auth, functions, backup, telegram)
database/dashboard-schema.sql  skema MySQL
uploads/                 file upload (logo, favicon, icon) — harus writable
```

## 🔒 Keamanan

- Password admin di-hash dengan `password_hash()` (bcrypt), tidak pernah disimpan plain text.
- Folder `includes/` dan `database/` diblokir dari akses langsung via `.htaccess`.
- Folder `uploads/` mencegah eksekusi file `.php` yang mungkin ter-upload.
- Fitur "update aplikasi via ZIP upload" dari versi Node.js **sengaja tidak dibawa** — terlalu berisiko di shared hosting. Update kode dilakukan manual via File Manager/Git.

## 🆚 Perbedaan dari Versi Node.js

Lihat tabel perbandingan lengkap di bagian akhir [DEPLOY_AAPANEL.md](DEPLOY_AAPANEL.md#-perbedaan-dari-versi-nodejs-referensi).
