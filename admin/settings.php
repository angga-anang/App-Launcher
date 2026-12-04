<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/admin?tab=settings'); }

try {
    $settings = getSettings();

    $settings['site_title']    = trim($_POST['siteTitle'] ?? '') ?: 'AppLauncher';
    $settings['site_subtitle'] = trim($_POST['siteSubtitle'] ?? '') ?: 'Local Dashboard';
    $settings['logo_emoji']    = mbSafeSubstr(trim($_POST['logoEmoji'] ?? ''), 4) ?: '⚡';

    // Logo header (PNG) — nama file tetap logo.png
    $logo = handleUpload('logoImage', ['.png'], 2 * 1024 * 1024, 'logo.png');
    if ($logo) {
        deleteUploadFile($settings['logo_image']);
        $settings['logo_image'] = $logo['relpath'];
    }

    // Favicon (ICO) — nama file tetap favicon.ico
    $fav = handleUpload('faviconImage', ['.ico'], 2 * 1024 * 1024, 'favicon.ico');
    if ($fav) {
        deleteUploadFile($settings['favicon_image']);
        $settings['favicon_image'] = $fav['relpath'];
    }

    // Loading logo (PNG/ICO)
    if (!empty($_FILES['loadingLogo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['loadingLogo']['name'], PATHINFO_EXTENSION));
        $loading = handleUpload('loadingLogo', ['.png', '.ico'], 2 * 1024 * 1024, 'loading-logo.' . $ext);
        if ($loading) {
            deleteUploadFile($settings['loading_logo']);
            $settings['loading_logo'] = $loading['relpath'];
        }
    }

    saveSettings($settings);
    redirect('/admin?tab=settings&saved=1');
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    redirect('/admin?tab=settings');
}
