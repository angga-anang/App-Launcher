<?php
require_once __DIR__ . '/includes/functions.php';
$s = getSettings();
$iconSrc = $s['favicon_image'] ?: (UPLOAD_URL . '/favicon.ico');
header('Content-Type: application/manifest+json');
echo json_encode([
    'name'             => $s['site_title'],
    'short_name'       => $s['site_title'],
    'description'      => $s['site_subtitle'],
    'start_url'        => './',
    'display'          => 'standalone',
    'background_color' => '#f0f2f7',
    'theme_color'      => '#4f7fe8',
    'orientation'      => 'any',
    'icons' => [
        ['src' => $iconSrc, 'sizes' => '192x192', 'type' => 'image/x-icon', 'purpose' => 'any maskable'],
        ['src' => $iconSrc, 'sizes' => '512x512', 'type' => 'image/x-icon', 'purpose' => 'any maskable'],
    ],
]);
