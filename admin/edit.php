<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$app = $id ? getAppById($id) : null;

if (!$app) { redirect('/admin'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin?edit=' . $id);
}

$name        = trim($_POST['name'] ?? '');
$iconEmoji   = trim($_POST['iconEmoji'] ?? '');
$description = trim($_POST['description'] ?? '');
$url         = trim($_POST['url'] ?? '');

if ($name === '' || $url === '') {
    setFlash('error', 'Nama dan URL wajib diisi.');
    redirect('/admin?edit=' . $id);
}

try {
    $iconType  = $app['icon_type'];
    $iconValue = $app['icon_value'];

    $uploaded = handleUpload('iconImage', ['.ico'], 1 * 1024 * 1024);
    if ($uploaded) {
        if ($iconType === 'image') { deleteUploadFile($iconValue); }
        $iconType  = 'image';
        $iconValue = $uploaded['relpath'];
    } elseif ($iconEmoji !== '') {
        if ($iconType === 'image') { deleteUploadFile($iconValue); }
        $iconType  = 'emoji';
        $iconValue = $iconEmoji;
    }

    updateApp($id, [
        'name' => $name, 'icon_type' => $iconType, 'icon_value' => $iconValue,
        'description' => $description, 'url' => $url,
    ]);
    setFlash('success', 'Perubahan berhasil disimpan.');
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    redirect('/admin?edit=' . $id);
}

redirect('/admin');
