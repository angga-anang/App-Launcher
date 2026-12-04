<?php
/**
 * Fungsi bersama untuk backup & restore data dashboard.
 */
require_once __DIR__ . '/functions.php';

function buildBackupPayload(): array {
    $apps     = getApps(false);
    $settings = getSettings();
    $telegram = getTelegram();

    $uploads = [];
    if (is_dir(UPLOAD_DIR)) {
        foreach (scandir(UPLOAD_DIR) as $f) {
            if ($f === '.' || $f === '..') continue;
            $full = UPLOAD_DIR . '/' . $f;
            if (is_file($full)) {
                $uploads[$f] = base64_encode(file_get_contents($full));
            }
        }
    }

    return [
        'version'   => 3, // v3 = format PHP/MySQL
        'label'     => 'Manual Backup',
        'createdAt' => date('c'),
        'apps'      => $apps,
        'settings'  => $settings,
        'telegram'  => $telegram,
        'uploads'   => $uploads,
    ];
}

/**
 * Terapkan restore dari data JSON yang sudah di-decode.
 * Mendukung format v3 (PHP/MySQL) maupun v2 (Node.js/JSON lama).
 */
function applyRestore(array $data): void {
    if (!isset($data['apps']) || !isset($data['settings'])) {
        throw new RuntimeException('Format backup tidak valid.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        // Kosongkan tabel apps lalu isi ulang
        $pdo->exec('DELETE FROM apps');
        foreach ($data['apps'] as $a) {
            $iconType = $a['icon_type'] ?? $a['iconType'] ?? 'emoji';
            $iconVal  = $a['icon_value'] ?? $a['iconValue'] ?? '🔗';
            $stmt = $pdo->prepare(
                'INSERT INTO apps (name, icon_type, icon_value, description, url, active) VALUES (?,?,?,?,?,?)'
            );
            $stmt->execute([
                $a['name'] ?? '',
                $iconType,
                $iconVal,
                $a['description'] ?? '',
                $a['url'] ?? '',
                isset($a['active']) ? (int)(bool)$a['active'] : 1,
            ]);
        }

        // Settings (dukung snake_case dari v3 dan camelCase dari v2 Node.js)
        $s = $data['settings'];
        saveSettings([
            'site_title'    => $s['site_title']    ?? $s['siteTitle']    ?? 'AppLauncher',
            'site_subtitle' => $s['site_subtitle'] ?? $s['siteSubtitle'] ?? 'Local Dashboard',
            'logo_emoji'    => $s['logo_emoji']    ?? $s['logoEmoji']    ?? '⚡',
            'logo_image'    => $s['logo_image']    ?? $s['logoImage']    ?? '',
            'favicon_image' => $s['favicon_image'] ?? $s['faviconImage'] ?? '',
            'loading_logo'  => $s['loading_logo']  ?? $s['loadingLogo']  ?? '',
        ]);

        // Telegram
        if (!empty($data['telegram'])) {
            $t = $data['telegram'];
            saveTelegram([
                'bot_token'        => $t['bot_token']        ?? $t['botToken']        ?? '',
                'chat_id'          => $t['chat_id']           ?? $t['chatId']          ?? '',
                'auto_backup'      => $t['auto_backup']       ?? $t['autoBackup']      ?? false,
                'auto_backup_hour' => $t['auto_backup_hour']  ?? $t['autoBackupHour']  ?? '02',
            ]);
        }

        // Uploads (base64 -> file fisik)
        if (!empty($data['uploads']) && is_array($data['uploads'])) {
            if (!is_dir(UPLOAD_DIR)) { mkdir(UPLOAD_DIR, 0755, true); }
            foreach ($data['uploads'] as $fname => $b64) {
                $safe = basename($fname);
                @file_put_contents(UPLOAD_DIR . '/' . $safe, base64_decode($b64));
            }
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
