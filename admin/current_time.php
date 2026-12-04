<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$tz = $_GET['tz'] ?? getSystem()['timezone'];

try {
    $dt = new DateTime('now', new DateTimeZone($tz));
    // Format ala Indonesia: "Kamis, 2 Juli 2026 14.30.05"
    $hariList = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
    $bulanList = ['January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus','September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'];
    $hari  = $hariList[$dt->format('l')];
    $bulan = $bulanList[$dt->format('F')];
    $time  = "{$hari}, {$dt->format('j')} {$bulan} {$dt->format('Y')} {$dt->format('H:i:s')}";
    jsonResponse(['ok' => true, 'time' => $time, 'tz' => $tz]);
} catch (Throwable $e) {
    jsonResponse(['ok' => false, 'time' => 'Timezone tidak valid', 'tz' => $tz]);
}
