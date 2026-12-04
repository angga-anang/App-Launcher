<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $app = getAppById($id);
    if ($app && $app['icon_type'] === 'image') { deleteUploadFile($app['icon_value']); }
    deleteApp($id);
    setFlash('success', 'Aplikasi berhasil dihapus.');
}
redirect('/admin');
