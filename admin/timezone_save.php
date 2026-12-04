<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/admin?tab=backup'); }

$tz = $_POST['timezone'] ?? '';
if ($tz === '' || !in_array($tz, timezoneList(), true)) {
    setFlash('error', 'Timezone tidak valid.');
    redirect('/admin?tab=backup');
}

saveSystemTimezone($tz);
setFlash('success', "Timezone berhasil diubah ke {$tz}");
redirect('/admin?tab=backup');
