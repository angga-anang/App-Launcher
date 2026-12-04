<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/backup.php';
require_once __DIR__ . '/../includes/telegram.php';
requireAdmin();

$tg = getTelegram();
if (empty($tg['bot_token']) || empty($tg['chat_id'])) {
    setFlash('error', 'Bot Token dan Chat ID belum diisi.');
    redirect('/admin?tab=backup');
}

try {
    $payload  = buildBackupPayload();
    $json     = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $filename = 'dashboard-backup-' . date('Y-m-d-His') . '.json';

    $result = tgRequest(
        $tg['bot_token'], 'sendDocument',
        [
            'chat_id'    => $tg['chat_id'],
            'caption'    => "📦 *Dashboard Backup*\n🕐 " . date('d-m-Y H:i:s') . "\n\nFile ini dapat digunakan untuk restore dashboard.",
            'parse_mode' => 'Markdown',
        ],
        $json, $filename
    );

    if (!empty($result['ok'])) {
        setFlash('success', 'Backup berhasil dikirim ke Telegram.');
    } else {
        setFlash('error', 'Telegram error: ' . ($result['description'] ?? 'Unknown'));
    }
} catch (Throwable $e) {
    setFlash('error', 'Gagal kirim Telegram: ' . $e->getMessage());
}

redirect('/admin?tab=backup');
