<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/telegram.php';
requireAdmin();

$token  = trim($_POST['botToken'] ?? '');
$chatId = trim($_POST['chatId'] ?? '');

if ($token === '' || $chatId === '') {
    jsonResponse(['ok' => false, 'msg' => 'Bot Token dan Chat ID belum diisi.']);
}

try {
    $result = tgRequest($token, 'sendMessage', [
        'chat_id'    => $chatId,
        'text'       => "✅ *AppLauncher Dashboard*\n\nKoneksi Telegram berhasil!\nBot siap mengirim backup otomatis.",
        'parse_mode' => 'Markdown',
    ]);
    jsonResponse([
        'ok'  => !empty($result['ok']),
        'msg' => !empty($result['ok']) ? 'Pesan test berhasil dikirim!' : ($result['description'] ?? 'Gagal'),
    ]);
} catch (Throwable $e) {
    jsonResponse(['ok' => false, 'msg' => $e->getMessage()]);
}
