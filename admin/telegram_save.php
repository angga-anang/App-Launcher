<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/admin?tab=backup'); }

saveTelegram([
    'bot_token'        => trim($_POST['botToken'] ?? ''),
    'chat_id'          => trim($_POST['chatId'] ?? ''),
    'auto_backup'      => isset($_POST['autoBackup']) && $_POST['autoBackup'] === 'on',
    'auto_backup_hour' => $_POST['autoBackupHour'] ?? '02',
]);

setFlash('success', 'Konfigurasi Telegram disimpan.');
redirect('/admin?tab=backup');
