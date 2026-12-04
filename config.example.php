<?php
/**
 * ============================================================
 *  KONFIGURASI DASHBOARD — AppLauncher (PHP + MySQL)
 * ============================================================
 *  Salin file ini menjadi config.php, lalu isi nilai sesuai
 *  database yang dibuat di aaPanel (Database -> Add database).
 *
 *  JANGAN commit config.php karena berisi kredensial asli.
 * ============================================================
 */

// ── Database MySQL ──────────────────────────────────────────
define('DB_HOST', 'localhost');          // biasanya 'localhost' di aaPanel
define('DB_PORT', '3306');
define('DB_NAME', 'nama_database');      // GANTI: nama database aaPanel Anda
define('DB_USER', 'nama_user');          // GANTI: username database aaPanel Anda
define('DB_PASS', 'password_database');  // GANTI: password database aaPanel Anda
define('DB_CHARSET', 'utf8mb4');

// ── Aplikasi ─────────────────────────────────────────────────
// Base URL tanpa trailing slash. Contoh: 'https://dashboard.contoh.com'
// Kosongkan ('') jika ingin auto-detect dari request.
define('APP_BASE_URL', '');

// Folder tempat file upload (logo, favicon, icon) disimpan.
// Path absolut di server, biasanya tidak perlu diubah.
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('UPLOAD_URL', 'uploads'); // path relatif (tanpa slash di depan) agar aman di subfolder

// Lama sesi admin (detik). Default: 8 jam.
define('SESSION_LIFETIME', 60 * 60 * 8);

// Zona waktu default PHP (dipakai sebelum system_config dibaca dari DB)
date_default_timezone_set('Asia/Jakarta');

// ── Jangan diubah di bawah ini ──────────────────────────────
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
