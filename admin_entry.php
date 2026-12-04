<?php
/**
 * admin_entry.php — Controller tunggal untuk URL bersih "/admin".
 *
 * Diarahkan ke sini oleh rewrite rule (.htaccess untuk Apache, atau
 * Pseudo-static aaPanel untuk Nginx — lihat DEPLOY_AAPANEL.md).
 *
 * - Jika belum login  → tampilkan form login (logic dari login.php)
 * - Jika sudah login → tampilkan panel admin (logic dari admin.php)
 *
 * File login.php dan admin.php asli TETAP ada dan tetap bisa diakses
 * langsung sebagai fallback jika rewrite belum di-setup di server.
 */
require_once __DIR__ . '/includes/auth.php';

if (isAdmin()) {
    require __DIR__ . '/admin.php';
} else {
    require __DIR__ . '/login.php';
}
