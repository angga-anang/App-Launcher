<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) { toggleApp($id); }
redirect('/admin');
