<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/backup.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/admin?tab=backup'); }

if (empty($_FILES['backupFile']['name'])) {
    setFlash('error', 'Tidak ada file yang dipilih.');
    redirect('/admin?tab=backup');
}

$ext = strtolower(pathinfo($_FILES['backupFile']['name'], PATHINFO_EXTENSION));
if ($ext !== 'json') {
    setFlash('error', 'File restore harus berformat .json');
    redirect('/admin?tab=backup');
}

try {
    $raw  = file_get_contents($_FILES['backupFile']['tmp_name']);
    $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    applyRestore($data);
    setFlash('success', 'Restore berhasil! Data dashboard telah dipulihkan.');
} catch (Throwable $e) {
    setFlash('error', 'Restore gagal: ' . $e->getMessage());
}

redirect('/admin?tab=backup');
