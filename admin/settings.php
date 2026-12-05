<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/admin?tab=settings'); }

try {
    $settings = getSettings();

    $settings['site_title']    = trim($_POST['siteTitle'] ?? '') ?: 'AppLauncher';
    $settings['site_subtitle'] = trim($_POST['siteSubtitle'] ?? '') ?: 'Local Dashboard';
    $settings['logo_emoji']    = mbSafeSubstr(trim($_POST['logoEmoji'] ?? ''), 4) ?: '⚡';

    // Logo header — otomatis resize + WebP
    $logo = handleImageUpload('logoImage', ['.png', '.jpg', '.jpeg', '.webp'], 2 * 1024 * 1024, 'logo', 256);
    if ($logo) {
        deleteReplacedUpload($settings['logo_image'], $logo['relpath']);
        $settings['logo_image'] = $logo['relpath'];
    }

    // Favicon (ICO) — nama file tetap favicon.ico
    $fav = handleUpload('faviconImage', ['.ico'], 2 * 1024 * 1024, 'favicon.ico');
    if ($fav) {
        deleteReplacedUpload($settings['favicon_image'], $fav['relpath']);
        $settings['favicon_image'] = $fav['relpath'];
    }

    // Loading logo — otomatis resize + WebP; ICO tetap didukung
    $loading = handleImageUpload('loadingLogo', ['.png', '.jpg', '.jpeg', '.webp', '.ico'], 2 * 1024 * 1024, 'loading-logo', 192);
    if ($loading) {
        deleteReplacedUpload($settings['loading_logo'], $loading['relpath']);
        $settings['loading_logo'] = $loading['relpath'];
    }

    saveSettings($settings);
    redirect('/admin?tab=settings&saved=1');
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    redirect('/admin?tab=settings');
}
