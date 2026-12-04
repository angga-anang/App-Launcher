<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/admin'); }

$name        = trim($_POST['name'] ?? '');
$iconEmoji   = trim($_POST['iconEmoji'] ?? '');
$description = trim($_POST['description'] ?? '');
$url         = trim($_POST['url'] ?? '');

if ($name === '' || $url === '') {
    setFlash('error', 'Nama dan URL wajib diisi.');
    redirect('/admin');
}

try {
    $iconType  = 'emoji';
    $iconValue = $iconEmoji !== '' ? $iconEmoji : '🔗';

    $uploaded = handleUpload('iconImage', ['.ico'], 1 * 1024 * 1024);
    if ($uploaded) {
        $iconType  = 'image';
        $iconValue = $uploaded['relpath'];
    }

    addApp([
        'name' => $name, 'icon_type' => $iconType, 'icon_value' => $iconValue,
        'description' => $description, 'url' => $url,
    ]);
    setFlash('success', 'Aplikasi berhasil ditambahkan.');
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
}

redirect('/admin');
