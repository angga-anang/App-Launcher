<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$s = getSettings();
deleteUploadFile($s['logo_image']);
$s['logo_image'] = '';
saveSettings($s);
redirect('/admin?tab=settings');
