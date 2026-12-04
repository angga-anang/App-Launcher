<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$s = getSettings();
deleteUploadFile($s['loading_logo']);
$s['loading_logo'] = '';
saveSettings($s);
redirect('/admin?tab=settings');
