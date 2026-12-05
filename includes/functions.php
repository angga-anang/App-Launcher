<?php
/**
 * Helper functions — pengganti fungsi loadApps()/loadSettings() dkk
 * dari server.js, kini berbasis MySQL.
 */
require_once __DIR__ . '/db.php';

// ── Settings (tampilan) ─────────────────────────────────────
function getSettings(): array {
    $row = db()->query('SELECT * FROM settings WHERE id = 1')->fetch();
    if (!$row) {
        $row = [
            'site_title' => 'AppLauncher', 'site_subtitle' => 'Local Dashboard',
            'logo_emoji' => '⚡', 'logo_image' => '', 'favicon_image' => '', 'loading_logo' => '',
        ];
    }
    // Validasi ulang: jika file fisik sudah tidak ada, kosongkan path (spt versi Node.js)
    foreach (['logo_image', 'favicon_image', 'loading_logo'] as $f) {
        if (!empty($row[$f]) && !file_exists(UPLOAD_DIR . '/' . basename($row[$f]))) {
            $row[$f] = '';
        }
    }
    return $row;
}

function saveSettings(array $data): void {
    $stmt = db()->prepare(
        'UPDATE settings SET site_title=?, site_subtitle=?, logo_emoji=?, logo_image=?, favicon_image=?, loading_logo=? WHERE id=1'
    );
    $stmt->execute([
        $data['site_title'], $data['site_subtitle'], $data['logo_emoji'],
        $data['logo_image'], $data['favicon_image'], $data['loading_logo'],
    ]);
}

// ── Telegram config ──────────────────────────────────────────
function getTelegram(): array {
    $row = db()->query('SELECT * FROM telegram_config WHERE id = 1')->fetch();
    return $row ?: ['bot_token' => '', 'chat_id' => '', 'auto_backup' => 0, 'auto_backup_hour' => '02'];
}

function saveTelegram(array $data): void {
    $stmt = db()->prepare(
        'UPDATE telegram_config SET bot_token=?, chat_id=?, auto_backup=?, auto_backup_hour=? WHERE id=1'
    );
    $stmt->execute([$data['bot_token'], $data['chat_id'], $data['auto_backup'] ? 1 : 0, $data['auto_backup_hour']]);
}

// ── System config (timezone) ────────────────────────────────
function getSystem(): array {
    $row = db()->query('SELECT * FROM system_config WHERE id = 1')->fetch();
    return $row ?: ['timezone' => 'Asia/Jakarta'];
}

function saveSystemTimezone(string $tz): void {
    $stmt = db()->prepare('UPDATE system_config SET timezone=? WHERE id=1');
    $stmt->execute([$tz]);
}

function timezoneList(): array {
    return [
        'Asia/Jakarta','Asia/Makassar','Asia/Jayapura',
        'Asia/Singapore','Asia/Kuala_Lumpur','Asia/Bangkok',
        'Asia/Manila','Asia/Hong_Kong','Asia/Shanghai','Asia/Tokyo',
        'Asia/Seoul','Asia/Kolkata','Asia/Dubai','Asia/Karachi',
        'Asia/Dhaka','Asia/Colombo','Asia/Kathmandu','Asia/Yangon',
        'Australia/Sydney','Australia/Melbourne','Australia/Brisbane',
        'Australia/Perth','Australia/Adelaide',
        'Europe/London','Europe/Paris','Europe/Berlin','Europe/Moscow',
        'Europe/Amsterdam','Europe/Madrid','Europe/Rome','Europe/Istanbul',
        'America/New_York','America/Chicago','America/Denver',
        'America/Los_Angeles','America/Sao_Paulo','America/Toronto',
        'America/Mexico_City','America/Buenos_Aires',
        'Africa/Cairo','Africa/Johannesburg','Africa/Lagos',
        'Pacific/Auckland','Pacific/Honolulu','UTC',
    ];
}

// ── Apps (CRUD) ───────────────────────────────────────────────
function getApps(bool $onlyActive = false): array {
    $sql = 'SELECT * FROM apps' . ($onlyActive ? ' WHERE active = 1' : '') . ' ORDER BY sort_order ASC, id ASC';
    return db()->query($sql)->fetchAll();
}

function getAppById(int $id): ?array {
    $stmt = db()->prepare('SELECT * FROM apps WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function addApp(array $d): void {
    $stmt = db()->prepare(
        'INSERT INTO apps (name, icon_type, icon_value, description, url, active) VALUES (?,?,?,?,?,1)'
    );
    $stmt->execute([$d['name'], $d['icon_type'], $d['icon_value'], $d['description'], $d['url']]);
}

function updateApp(int $id, array $d): void {
    $stmt = db()->prepare(
        'UPDATE apps SET name=?, icon_type=?, icon_value=?, description=?, url=? WHERE id=?'
    );
    $stmt->execute([$d['name'], $d['icon_type'], $d['icon_value'], $d['description'], $d['url'], $id]);
}

function deleteApp(int $id): void {
    $stmt = db()->prepare('DELETE FROM apps WHERE id = ?');
    $stmt->execute([$id]);
}

function toggleApp(int $id): void {
    $stmt = db()->prepare('UPDATE apps SET active = IF(active=1,0,1) WHERE id = ?');
    $stmt->execute([$id]);
}

// ── Upload helpers ───────────────────────────────────────────
function assetVersion(?string $relPath): int {
    if (!$relPath) return 0;
    $abs = UPLOAD_DIR . '/' . basename($relPath);
    return is_file($abs) ? (int)filemtime($abs) : 0;
}

function settingsAssetVersion(array $settings): int {
    $v = 0;
    foreach (['loading_logo', 'logo_image', 'favicon_image'] as $key) {
        $v = max($v, assetVersion($settings[$key] ?? ''));
    }
    return $v;
}

function deleteUploadFile(?string $relPath): void {
    if (!$relPath) return;
    $abs = UPLOAD_DIR . '/' . basename($relPath);
    if (is_file($abs)) { @unlink($abs); }
}

/** Hapus file lama hanya jika berbeda dari file baru (nama file bisa sama). */
function deleteReplacedUpload(?string $oldRelPath, string $newRelPath): void {
    if (!$oldRelPath) return;
    if (basename($oldRelPath) === basename($newRelPath)) return;
    deleteUploadFile($oldRelPath);
}

/**
 * Validasi & pindahkan file upload ke folder uploads/.
 * Return path relatif (mis. "/uploads/app-1234.ico") atau null jika tidak ada file valid.
 */
function handleUpload(string $fieldName, array $allowedExt, int $maxBytes, ?string $forceName = null): ?array {
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal (kode error ' . $file['error'] . ').');
    }
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('Ukuran file melebihi batas maksimum.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array('.' . $ext, $allowedExt, true)) {
        throw new RuntimeException('Format tidak didukung. Gunakan: ' . implode(', ', $allowedExt));
    }
    $filename = $forceName ?: ('app-' . round(microtime(true) * 1000) . '.' . $ext);
    $dest = UPLOAD_DIR . '/' . $filename;
    if (!is_dir(UPLOAD_DIR)) { mkdir(UPLOAD_DIR, 0755, true); }
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Gagal menyimpan file upload ke server.');
    }
    return ['relpath' => UPLOAD_URL . '/' . $filename, 'filename' => $filename];
}

/**
 * Upload gambar lalu resize + konversi ke WebP bila memungkinkan.
 * ICO / format yang tidak bisa diproses GD tetap disimpan apa adanya.
 */
function handleImageUpload(string $fieldName, array $allowedExt, int $maxBytes, string $baseName, int $maxDim, int $quality = 82): ?array {
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal (kode error ' . $file['error'] . ').');
    }
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('Ukuran file melebihi batas maksimum.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array('.' . $ext, $allowedExt, true)) {
        throw new RuntimeException('Format tidak didukung. Gunakan: ' . implode(', ', $allowedExt));
    }

    $info = @getimagesize($file['tmp_name']);
    $type = $info[2] ?? null;
    $convertible = $type !== null
        && function_exists('imagewebp')
        && in_array($type, [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_WEBP], true);

    if (!$convertible) {
        return handleUpload($fieldName, $allowedExt, $maxBytes, $baseName . '.' . $ext);
    }

    switch ($type) {
        case IMAGETYPE_PNG:  $src = @imagecreatefrompng($file['tmp_name']); break;
        case IMAGETYPE_JPEG: $src = @imagecreatefromjpeg($file['tmp_name']); break;
        case IMAGETYPE_WEBP: $src = @imagecreatefromwebp($file['tmp_name']); break;
        default:             $src = null;
    }
    if (!$src) {
        return handleUpload($fieldName, $allowedExt, $maxBytes, $baseName . '.' . $ext);
    }

    $w = imagesx($src);
    $h = imagesy($src);
    $scale = min(1, $maxDim / max($w, $h));
    $nw = max(1, (int)round($w * $scale));
    $nh = max(1, (int)round($h * $scale));

    $dst = imagecreatetruecolor($nw, $nh);
    if (!$dst) {
        imagedestroy($src);
        return handleUpload($fieldName, $allowedExt, $maxBytes, $baseName . '.' . $ext);
    }
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
    imagefilledrectangle($dst, 0, 0, $nw, $nh, $transparent);
    imagealphablending($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);

    if (!is_dir(UPLOAD_DIR)) { mkdir(UPLOAD_DIR, 0755, true); }
    $filename = $baseName . '.webp';
    $dest = UPLOAD_DIR . '/' . $filename;
    $tmpOut = $dest . '.tmp';
    $ok = @imagewebp($dst, $tmpOut, $quality);
    imagedestroy($dst);
    imagedestroy($src);

    if (!$ok || !@rename($tmpOut, $dest)) {
        @unlink($tmpOut);
        return handleUpload($fieldName, $allowedExt, $maxBytes, $baseName . '.' . $ext);
    }
    @chmod($dest, 0644);
    return ['relpath' => UPLOAD_URL . '/' . $filename, 'filename' => $filename];
}

// ── Flash messages (pesan sekali-tampil setelah redirect) ────
function setFlash(string $type, string $text): void {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

function consumeFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

// ── Misc ──────────────────────────────────────────────────────
function mbSafeSubstr(string $s, int $maxChars): string {
    if (function_exists('mb_substr')) {
        return mb_substr($s, 0, $maxChars);
    }
    // Fallback tanpa ext-mbstring: potong berdasar byte (aman untuk 1 emoji/char pendek)
    return substr($s, 0, $maxChars * 4);
}

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function jsonResponse(array $data): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}
