<?php
/**
 * cron_backup.php — Endpoint khusus untuk dipanggil oleh Cron Job aaPanel
 * (bukan oleh browser dengan session admin). Dilindungi oleh secret key,
 * BUKAN oleh login admin, karena cron job tidak membawa cookie session.
 *
 * Cara pakai: lihat DEPLOY_AAPANEL.md bagian "Auto Backup Harian".
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/backup.php';
require_once __DIR__ . '/../includes/telegram.php';

// ── GANTI nilai ini dengan token rahasia Anda sendiri ───────
define('CRON_SECRET_KEY', 'GANTI_DENGAN_TOKEN_RAHASIA_ANDA');
// ──────────────────────────────────────────────────────────

header('Content-Type: application/json');

$key = $_GET['key'] ?? '';
if (!hash_equals(CRON_SECRET_KEY, $key) || CRON_SECRET_KEY === 'GANTI_DENGAN_TOKEN_RAHASIA_ANDA') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'msg' => 'Akses ditolak. Set CRON_SECRET_KEY terlebih dahulu di file ini.']);
    exit;
}

$tg = getTelegram();
if (empty($tg['auto_backup'])) {
    echo json_encode(['ok' => true, 'msg' => 'Auto backup tidak aktif, tidak ada tindakan.']);
    exit;
}
if (empty($tg['bot_token']) || empty($tg['chat_id'])) {
    echo json_encode(['ok' => false, 'msg' => 'Bot Token / Chat ID Telegram belum diisi.']);
    exit;
}

try {
    $payload  = buildBackupPayload();
    $payload['label'] = 'Auto Backup Harian';
    $json     = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $filename = 'dashboard-autobackup-' . date('Y-m-d-His') . '.json';

    $result = tgRequest(
        $tg['bot_token'], 'sendDocument',
        [
            'chat_id'    => $tg['chat_id'],
            'caption'    => "🕐 *Auto Backup Harian*\n" . date('d-m-Y H:i:s'),
            'parse_mode' => 'Markdown',
        ],
        $json, $filename
    );

    echo json_encode([
        'ok'  => !empty($result['ok']),
        'msg' => !empty($result['ok']) ? 'Auto backup terkirim.' : ($result['description'] ?? 'Gagal mengirim ke Telegram.'),
    ]);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
}
