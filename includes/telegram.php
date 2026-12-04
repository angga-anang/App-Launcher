<?php
/**
 * Helper kirim pesan/dokumen ke Telegram Bot API via cURL
 * (pengganti fungsi tgRequest() di server.js).
 */

function tgRequest(string $token, string $method, array $body, ?string $fileContent = null, ?string $fileName = null): array {
    $url = "https://api.telegram.org/bot{$token}/{$method}";
    $ch  = curl_init($url);

    if ($fileContent !== null) {
        $tmpFile = tempnam(sys_get_temp_dir(), 'tgdoc');
        file_put_contents($tmpFile, $fileContent);
        $body['document'] = new CURLFile($tmpFile, 'application/octet-stream', $fileName ?: 'backup.json');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    } else {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    $response = curl_exec($ch);
    $error    = curl_error($ch);
    curl_close($ch);

    if (isset($tmpFile)) { @unlink($tmpFile); }

    if ($response === false) {
        return ['ok' => false, 'description' => $error ?: 'Koneksi ke Telegram gagal.'];
    }
    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : ['ok' => false, 'description' => 'Respons tidak valid.'];
}
