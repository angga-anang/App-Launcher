<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$s = getSettings();
deleteUploadFile($s['favicon_image']);
$s['favicon_image'] = '';
saveSettings($s);
redirect('/admin?tab=settings');
