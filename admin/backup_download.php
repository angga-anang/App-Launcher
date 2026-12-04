<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/backup.php';
requireAdmin();

try {
    $payload  = buildBackupPayload();
    $json     = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $filename = 'dashboard-backup-' . date('Y-m-d-His') . '.json';

    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $json;
} catch (Throwable $e) {
    setFlash('error', 'Gagal membuat backup: ' . $e->getMessage());
    redirect('/admin?tab=backup');
}
