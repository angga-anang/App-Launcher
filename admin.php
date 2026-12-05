<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

$settings = getSettings();
$telegram = getTelegram();
$system   = getSystem();
$apps     = getApps(false);
$tzList   = timezoneList();

$editId  = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editApp = $editId ? getAppById($editId) : null;

$message  = consumeFlash();
$savedOk  = isset($_GET['saved']);
$v = settingsAssetVersion($settings);
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin — <?= e($settings['site_title']) ?></title>
  <?php if ($settings['favicon_image']): ?>
    <link rel="icon" type="image/x-icon" href="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" />
  <?php endif; ?>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg:#f0f2f7;--bg2:#e8eaf2;--surface:#fff;--surface2:#f5f6fa;
      --border:#dde1ec;--accent:#4f7fe8;--accent2:#6c4fe0;
      --text:#1a1d2e;--text2:#3d4260;--muted:#8890ab;
      --error:#dc2626;--success:#059669;--warn:#d97706;
      --hbg:rgba(255,255,255,0.92);
    }
    [data-theme="dark"] {
      --bg:#0a0c10;--bg2:#0e1018;--surface:#111318;--surface2:#161920;
      --border:#1e2230;--accent:#5b8dee;--accent2:#7c5bf0;
      --text:#e4e8f0;--text2:#b0b8cc;--muted:#6b7280;
      --error:#f87171;--success:#34d399;--warn:#fbbf24;
      --hbg:rgba(17,19,24,0.92);
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--bg);color:var(--text);font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;transition:background .3s,color .3s}

    header{background:var(--hbg);border-bottom:1px solid var(--border);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);position:sticky;top:0;z-index:100;transition:background .3s,border-color .3s}
    .hi{max-width:1280px;margin:0 auto;padding:.7rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
    .logo{display:flex;align-items:center;gap:.6rem}
    .logo-img{width:30px;height:30px;object-fit:contain;border-radius:7px}
    .logo-emoji{width:30px;height:30px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:.95rem}
    .logo-text{font-size:.9rem;font-weight:800;color:var(--text)}
    .logo-badge{font-family:'Space Mono',monospace;font-size:.54rem;padding:2px 6px;background:rgba(217,119,6,.1);color:var(--warn);border:1px solid rgba(217,119,6,.25);border-radius:99px}
    .nav-r{display:flex;align-items:center;gap:.7rem}
    .nav-link{font-family:'Space Mono',monospace;font-size:.66rem;color:var(--muted);text-decoration:none;transition:color .2s}
    .nav-link:hover{color:var(--accent)}
    .logout-btn{font-family:'Space Mono',monospace;font-size:.66rem;color:var(--error);background:rgba(220,38,38,.07);border:1px solid rgba(220,38,38,.2);padding:3px 10px;border-radius:6px;text-decoration:none;transition:background .2s}
    .logout-btn:hover{background:rgba(220,38,38,.15)}

    .toggle-switch{position:relative;display:inline-block;width:52px;height:26px;transition:transform .2s;flex-shrink:0}
    .toggle-switch:hover{transform:scale(1.08)}
    .toggle-switch input{opacity:0;width:0;height:0}
    .slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:linear-gradient(145deg,#f1c40f,#f39c12);transition:.4s;border-radius:34px;box-shadow:0 0 10px rgba(241,196,15,.45);overflow:hidden}
    .slider:before{position:absolute;content:"☀️";height:20px;width:20px;left:3px;bottom:3px;background:white;transition:.4s;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;box-shadow:0 0 6px rgba(0,0,0,.1);z-index:2}
    .toggle-switch input:checked + .slider{background:linear-gradient(145deg,#2c3e50,#34495e);box-shadow:0 0 10px rgba(44,62,80,.45)}
    .toggle-switch input:checked + .slider:before{transform:translateX(26px);content:"🌙"}
    .clouds{position:absolute;width:100%;height:100%;overflow:hidden;pointer-events:none}
    .cloud{position:absolute;width:13px;height:13px;fill:rgba(255,255,255,.8);transition:all .4s ease}
    .cloud1{top:6px;left:6px;animation:floatCloud1 8s infinite linear}
    .cloud2{top:9px;left:26px;transform:scale(.8);animation:floatCloud2 12s infinite linear}
    @keyframes floatCloud1{0%{transform:translateX(-13px);opacity:0}20%{opacity:1}80%{opacity:1}100%{transform:translateX(52px);opacity:0}}
    @keyframes floatCloud2{0%{transform:translateX(-13px) scale(.8);opacity:0}20%{opacity:.7}80%{opacity:.7}100%{transform:translateX(52px) scale(.8);opacity:0}}
    .toggle-switch input:checked + .slider .cloud{opacity:0;transform:translateY(-13px)}
    @media(prefers-reduced-motion:reduce){.cloud{animation:none}}

    .tab-bar{border-bottom:1px solid var(--border);background:var(--surface);transition:background .3s,border-color .3s}
    .tab-inner{max-width:1280px;margin:0 auto;padding:0 1.5rem;display:flex}
    .tab-btn{background:none;border:none;border-bottom:2px solid transparent;color:var(--muted);font-family:'Space Mono',monospace;font-size:.66rem;padding:.8rem 1rem;cursor:pointer;transition:color .2s,border-color .2s;text-transform:uppercase;letter-spacing:.08em;white-space:nowrap}
    .tab-btn:hover{color:var(--text)}
    .tab-btn.active{color:var(--accent);border-bottom-color:var(--accent)}

    main{max-width:1280px;margin:0 auto;padding:1.5rem}
    .tab-panel{display:none}
    .tab-panel.active{display:block}

    .alert{border-radius:8px;padding:.65rem 1rem;font-size:.76rem;margin-bottom:1.1rem;font-family:'Space Mono',monospace}
    .alert-error{background:rgba(220,38,38,.08);border:1px solid rgba(220,38,38,.22);color:var(--error)}
    .alert-success{background:rgba(5,150,105,.08);border:1px solid rgba(5,150,105,.22);color:var(--success)}

    .two-col{display:grid;grid-template-columns:1fr;gap:1.1rem}
    .two-col .col-form  {order:2}
    .two-col .col-table {order:1}
    @media(min-width:860px){
      .two-col{grid-template-columns:300px 1fr}
      .two-col .col-form  {order:1}
      .two-col .col-table {order:2}
    }

    .panel{background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:background .3s,border-color .3s}
    .panel-body{padding:1.25rem}
    .sticky-panel{position:static}
    @media(min-width:860px){.sticky-panel{position:sticky;top:68px}}
    .panel-head{font-size:.6rem;font-family:'Space Mono',monospace;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);padding:.8rem 1.25rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;transition:border-color .3s}
    .badge-blue{font-family:'Space Mono',monospace;font-size:.58rem;background:rgba(79,127,232,.1);color:var(--accent);border:1px solid rgba(79,127,232,.18);padding:2px 8px;border-radius:99px}
    .badge-warn{font-family:'Space Mono',monospace;font-size:.58rem;background:rgba(217,119,6,.1);color:var(--warn);border:1px solid rgba(217,119,6,.22);padding:2px 8px;border-radius:99px}

    .field{margin-bottom:.9rem}
    label{display:block;font-size:.64rem;font-family:'Space Mono',monospace;color:var(--muted);margin-bottom:.28rem;letter-spacing:.05em}
    .hint{font-size:.58rem;color:var(--muted);opacity:.75;margin-top:.2rem;font-family:'Space Mono',monospace;line-height:1.4}
    input[type="text"],input[type="url"]{width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:7px;color:var(--text);font-family:'Space Mono',monospace;font-size:.78rem;padding:.52rem .8rem;outline:none;transition:border-color .2s,box-shadow .2s,background .3s}
    input[type="file"]{width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:7px;color:var(--text);font-family:'Space Mono',monospace;font-size:.75rem;padding:.42rem .7rem;outline:none;cursor:pointer;transition:background .3s}
    input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(79,127,232,.12)}

    .icon-tabs{display:grid;grid-template-columns:1fr 1fr;gap:.45rem;margin-bottom:.8rem}
    .itab{border:1.5px solid var(--border);border-radius:7px;padding:.45rem .7rem;cursor:pointer;background:var(--bg);font-family:'Space Mono',monospace;font-size:.66rem;color:var(--muted);text-align:center;transition:all .2s;user-select:none}
    .itab.active{border-color:var(--accent);background:rgba(79,127,232,.08);color:var(--accent)}
    .iopt{display:none}
    .iopt.active{display:block}

    .btn-p{width:100%;background:linear-gradient(135deg,var(--accent),var(--accent2));border:none;border-radius:7px;color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:.84rem;font-weight:700;padding:.62rem;cursor:pointer;transition:opacity .2s,transform .2s,box-shadow .2s;box-shadow:0 4px 14px rgba(79,127,232,.2)}
    .btn-p:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 8px 20px rgba(79,127,232,.3)}
    .btn-w{width:100%;background:rgba(217,119,6,.08);border:1.5px solid rgba(217,119,6,.28);border-radius:7px;color:var(--warn);font-family:'Plus Jakarta Sans',sans-serif;font-size:.84rem;font-weight:700;padding:.62rem;cursor:pointer;margin-top:.45rem;transition:background .2s}
    .btn-w:hover{background:rgba(217,119,6,.16)}
    .btn-ghost{display:block;text-align:center;margin-top:.55rem;font-family:'Space Mono',monospace;font-size:.66rem;color:var(--muted);text-decoration:none;transition:color .2s;padding:.35rem}
    .btn-ghost:hover{color:var(--accent)}
    .copyright{text-align:center;margin-top:.5rem;font-family:'Space Mono',monospace;font-size:.62rem;color:var(--muted)}

    .tbl-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;min-width:580px}
    th{text-align:left;padding:.55rem 1rem;font-family:'Space Mono',monospace;font-size:.56rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);border-bottom:1px solid var(--border);background:var(--surface2)}
    td{padding:.7rem 1rem;border-bottom:1px solid var(--border);font-size:.8rem;vertical-align:middle;transition:background .15s}
    [data-theme="dark"] td{border-bottom-color:rgba(30,34,48,.5)}
    tr:last-child td{border-bottom:none}
    tr:hover td{background:rgba(79,127,232,.03)}
    [data-theme="dark"] tr:hover td{background:rgba(255,255,255,.018)}

    .td-icon{width:56px;text-align:center}
    .td-icon-box{width:38px;height:38px;border-radius:7px;border:1px solid var(--border);background:var(--surface2);display:flex;align-items:center;justify-content:center;overflow:hidden;margin:0 auto;font-size:1.3rem}
    .td-icon-box img{width:100%;height:100%;object-fit:contain;padding:4px}
    .td-name{font-weight:700;color:var(--text)}
    .td-desc{color:var(--muted);font-size:.72rem;max-width:180px}
    .td-url a{font-family:'Space Mono',monospace;font-size:.66rem;color:var(--accent);text-decoration:none;display:block;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .td-url a:hover{text-decoration:underline}
    .td-act{display:flex;gap:.3rem;align-items:center}
    .btn-edit{background:rgba(79,127,232,.08);border:1px solid rgba(79,127,232,.22);border-radius:5px;color:var(--accent);font-family:'Space Mono',monospace;font-size:.62rem;padding:3px 8px;cursor:pointer;text-decoration:none;display:inline-block;white-space:nowrap;transition:background .2s}
    .btn-edit:hover{background:rgba(79,127,232,.18)}
    .btn-del{background:rgba(220,38,38,.07);border:1px solid rgba(220,38,38,.2);border-radius:5px;color:var(--error);font-family:'Space Mono',monospace;font-size:.62rem;padding:3px 8px;cursor:pointer;transition:background .2s}
    .btn-del:hover{background:rgba(220,38,38,.16)}
    .btn-toggle-on{background:rgba(5,150,105,.08);border:1px solid rgba(5,150,105,.25);border-radius:5px;color:var(--success);font-family:'Space Mono',monospace;font-size:.62rem;padding:3px 8px;cursor:pointer;transition:background .2s;white-space:nowrap}
    .btn-toggle-on:hover{background:rgba(5,150,105,.18)}
    .btn-toggle-off{background:rgba(107,114,128,.08);border:1px solid rgba(107,114,128,.22);border-radius:5px;color:var(--muted);font-family:'Space Mono',monospace;font-size:.62rem;padding:3px 8px;cursor:pointer;transition:background .2s;white-space:nowrap}
    .btn-toggle-off:hover{background:rgba(107,114,128,.18);color:var(--text)}
    tr.row-inactive td{opacity:.45}
    tr.row-inactive .td-name::after{content:' — nonaktif';font-size:.65rem;font-weight:400;color:var(--muted);font-family:'Space Mono',monospace}

    .settings-max{max-width:660px}
    .s-section{margin-bottom:1.6rem}
    .s-title{font-size:.6rem;font-family:'Space Mono',monospace;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin-bottom:.9rem;padding-bottom:.45rem;border-bottom:1px solid var(--border)}
    .s-grid{display:grid;grid-template-columns:1fr;gap:.7rem}
    @media(min-width:540px){.s-grid{grid-template-columns:1fr 1fr}}

    .up-row{display:flex;align-items:flex-start;gap:.9rem;flex-wrap:wrap}
    .up-prev{width:68px;height:68px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;transition:border-color .3s,background .3s}
    .up-prev img{width:100%;height:100%;object-fit:contain;padding:6px}
    .no-img{font-size:.54rem;color:var(--muted);font-family:'Space Mono',monospace;text-align:center;line-height:1.4;padding:4px}
    .up-info{flex:1;min-width:160px}
    .clear-link{font-family:'Space Mono',monospace;font-size:.6rem;color:var(--error);text-decoration:none;margin-top:.35rem;display:inline-block;opacity:.8;transition:opacity .2s}
    .clear-link:hover{opacity:1;text-decoration:underline}
    .format-note{display:inline-block;margin-top:.3rem;font-family:'Space Mono',monospace;font-size:.58rem;color:var(--accent);background:rgba(79,127,232,.08);border:1px solid rgba(79,127,232,.2);border-radius:5px;padding:2px 7px}

    .prev-box{border:1.5px solid var(--border);border-radius:10px;padding:.85rem 1.1rem;background:var(--bg);display:flex;align-items:center;gap:.75rem;margin-top:1.2rem;transition:background .3s,border-color .3s}
    .prev-logo{width:36px;height:36px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;overflow:hidden}
    .prev-logo img{width:100%;height:100%;object-fit:contain}
    .prev-title{font-size:.9rem;font-weight:800;color:var(--text)}
    .prev-sub{font-family:'Space Mono',monospace;font-size:.56rem;color:var(--muted)}

    .info-box{background:rgba(79,127,232,.06);border:1px solid rgba(79,127,232,.18);border-radius:8px;padding:.75rem 1rem;font-size:.72rem;color:var(--text2);line-height:1.6;margin-bottom:1rem;font-family:'Space Mono',monospace}

    .bk-grid{display:grid;grid-template-columns:1fr;gap:1.1rem}
    @media(min-width:860px){.bk-grid{grid-template-columns:1fr 1fr}}
    .bk-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:background .3s,border-color .3s}
    .bk-head{font-size:.6rem;font-family:'Space Mono',monospace;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);padding:.8rem 1.25rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:.5rem;transition:border-color .3s}
    .bk-head .icon{font-size:1rem}
    .bk-body{padding:1.25rem}
    .bk-desc{font-size:.76rem;color:var(--muted);line-height:1.6;margin-bottom:1.1rem}
    .bk-actions{display:flex;flex-direction:column;gap:.6rem}
    .btn-dl{display:block;width:100%;text-align:center;background:linear-gradient(135deg,var(--accent),var(--accent2));color:#fff;text-decoration:none;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.84rem;padding:.62rem;border-radius:7px;box-shadow:0 4px 14px rgba(79,127,232,.2);transition:opacity .2s,transform .2s}
    .btn-dl:hover{opacity:.9;transform:translateY(-1px)}
    .btn-tg{width:100%;background:rgba(33,150,243,.1);border:1.5px solid rgba(33,150,243,.3);border-radius:7px;color:#1976d2;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.84rem;padding:.62rem;cursor:pointer;transition:background .2s}
    [data-theme="dark"] .btn-tg{color:#64b5f6}
    .btn-tg:hover{background:rgba(33,150,243,.2)}
    .btn-restore{width:100%;background:rgba(5,150,105,.08);border:1.5px solid rgba(5,150,105,.25);border-radius:7px;color:var(--success);font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.84rem;padding:.62rem;cursor:pointer;transition:background .2s}
    .btn-restore:hover{background:rgba(5,150,105,.16)}
    .btn-test{background:rgba(107,114,128,.1);border:1.5px solid rgba(107,114,128,.25);border-radius:7px;color:var(--muted);font-family:'Space Mono',monospace;font-size:.7rem;padding:.45rem .9rem;cursor:pointer;transition:background .2s;white-space:nowrap}
    .btn-test:hover{background:rgba(107,114,128,.2);color:var(--text)}
    .tg-row{display:flex;gap:.5rem;align-items:flex-end}
    .tg-row .field{flex:1;margin-bottom:0}
    .upload-zone{border:2px dashed var(--border);border-radius:10px;padding:1.5rem 1rem;text-align:center;transition:border-color .2s,background .2s;cursor:pointer;background:var(--bg);position:relative}
    .upload-zone:hover{border-color:var(--accent);background:rgba(79,127,232,.04)}
    .upload-zone input[type="file"]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
    .upload-zone .uz-icon{font-size:2rem;margin-bottom:.5rem;opacity:.5}
    .upload-zone .uz-text{font-size:.76rem;color:var(--muted);font-family:'Space Mono',monospace}
    .upload-zone .uz-name{font-size:.72rem;color:var(--accent);margin-top:.35rem;font-family:'Space Mono',monospace;display:none}
    .warn-box{background:rgba(220,38,38,.07);border:1px solid rgba(220,38,38,.2);border-radius:8px;padding:.7rem 1rem;font-size:.72rem;color:var(--error);font-family:'Space Mono',monospace;margin-bottom:1rem;line-height:1.5}
    .select-field{width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:7px;color:var(--text);font-family:'Space Mono',monospace;font-size:.78rem;padding:.52rem .8rem;outline:none;cursor:pointer;transition:border-color .2s}
    .select-field:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(79,127,232,.12)}

    .tz-clock{font-family:'Space Mono',monospace;font-size:.78rem;color:var(--accent);background:rgba(79,127,232,.07);border:1px solid rgba(79,127,232,.2);border-radius:7px;padding:.5rem .85rem;margin-top:.65rem;min-height:2rem;display:flex;align-items:center;gap:.4rem}
    .tz-clock .tz-icon{font-size:.9rem}
  </style>
</head>
<body>

<header>
  <div class="hi">
    <div class="logo">
      <?php if ($settings['logo_image']): ?>
        <img class="logo-img" src="<?= e($settings['logo_image']) ?>?v=<?= $v ?>" alt="Logo" />
      <?php else: ?>
        <div class="logo-emoji"><?= e($settings['logo_emoji'] ?: '⚡') ?></div>
      <?php endif; ?>
      <span class="logo-text"><?= e($settings['site_title']) ?></span>
      <span class="logo-badge">ADMIN</span>
    </div>
    <div class="nav-r">
      <a href="/index.php" class="nav-link">← Dashboard</a>
      <label class="toggle-switch" title="Ganti tema">
        <input type="checkbox" id="theme-chk" onchange="toggleTheme(this)" />
        <div class="slider">
          <div class="clouds">
            <svg class="cloud cloud1" viewBox="0 0 64 64"><path d="M48 28c0-8.837-7.163-16-16-16-6.627 0-12.29 4.03-14.797 9.847C12.031 22.583 8 27.046 8 32.5 8 38.299 12.701 43 18.5 43H48c4.418 0 8-3.582 8-8s-3.582-8-8-8z"/></svg>
            <svg class="cloud cloud2" viewBox="0 0 64 64"><path d="M48 28c0-8.837-7.163-16-16-16-6.627 0-12.29 4.03-14.797 9.847C12.031 22.583 8 27.046 8 32.5 8 38.299 12.701 43 18.5 43H48c4.418 0 8-3.582 8-8s-3.582-8-8-8z"/></svg>
          </div>
        </div>
      </label>
      <a href="/logout.php" class="logout-btn">Keluar</a>
    </div>
  </div>
</header>

<div class="tab-bar">
  <div class="tab-inner">
    <button class="tab-btn" id="tbn-apps"     onclick="switchTab('apps',this)">⚙ Aplikasi</button>
    <button class="tab-btn" id="tbn-settings" onclick="switchTab('settings',this)">🎨 Tampilan</button>
    <button class="tab-btn" id="tbn-backup"   onclick="switchTab('backup',this)">💾 Setting</button>
  </div>
</div>

<main>
  <?php if ($message): ?>
    <div class="alert alert-<?= $message['type'] === 'error' ? 'error' : 'success' ?>">⚠ <?= e($message['text']) ?></div>
  <?php endif; ?>

  <!-- ══ TAB APLIKASI ══ -->
  <div id="tab-apps" class="tab-panel">
    <div class="two-col">

      <div class="sticky-panel col-form">
        <div class="panel">
          <?php if ($editApp): ?>
            <div class="panel-head"><span>// edit aplikasi</span><span class="badge-warn">MODE EDIT</span></div>
            <div class="panel-body">
              <form method="POST" action="/admin/edit.php?id=<?= $editApp['id'] ?>" enctype="multipart/form-data">
                <div class="field">
                  <label>NAMA APLIKASI *</label>
                  <input type="text" name="name" value="<?= e($editApp['name']) ?>" required />
                </div>

                <label>ICON APLIKASI</label>
                <div class="icon-tabs">
                  <div class="itab <?= $editApp['icon_type'] !== 'image' ? 'active' : '' ?>" id="ite-emoji" onclick="switchIcon('emoji','e')">😀 Emoji</div>
                  <div class="itab <?= $editApp['icon_type'] === 'image' ? 'active' : '' ?>" id="ite-img"   onclick="switchIcon('image','e')">🖼 File .ICO</div>
                </div>
                <div id="ioe-emoji" class="iopt <?= $editApp['icon_type'] !== 'image' ? 'active' : '' ?> field">
                  <input type="text" name="iconEmoji"
                    value="<?= $editApp['icon_type'] !== 'image' ? e($editApp['icon_value']) : '' ?>"
                    placeholder="misal: 🐳" maxlength="4" />
                  <div class="hint">Copy-paste 1 emoji dari keyboard</div>
                </div>
                <div id="ioe-img" class="iopt <?= $editApp['icon_type'] === 'image' ? 'active' : '' ?> field">
                  <div class="up-row">
                    <div class="up-prev">
                      <?php if ($editApp['icon_type'] === 'image' && $editApp['icon_value']): ?>
                        <img src="<?= e($editApp['icon_value']) ?>" alt="" id="prev-icon-e" />
                      <?php else: ?>
                        <img src="" alt="" id="prev-icon-e" style="display:none" /><span class="no-img">Belum ada</span>
                      <?php endif; ?>
                    </div>
                    <div class="up-info">
                      <input type="file" name="iconImage" accept=".ico" onchange="previewFile(this,'prev-icon-e')" />
                      <span class="format-note">.ICO only</span>
                      <div class="hint">Maks 1MB</div>
                    </div>
                  </div>
                </div>

                <div class="field">
                  <label>DESKRIPSI</label>
                  <input type="text" name="description" value="<?= e($editApp['description']) ?>" />
                </div>
                <div class="field">
                  <label>URL *</label>
                  <input type="url" name="url" value="<?= e($editApp['url']) ?>" required />
                </div>
                <button type="submit" class="btn-w">💾 Simpan Perubahan</button>
                <a href="/admin" class="btn-ghost">✕ Batal Edit</a>
              </form>
            </div>
          <?php else: ?>
            <div class="panel-head">// tambah aplikasi baru</div>
            <div class="panel-body">
              <form method="POST" action="/admin/add.php" enctype="multipart/form-data">
                <div class="field">
                  <label>NAMA APLIKASI *</label>
                  <input type="text" name="name" placeholder="misal: Portainer" required />
                </div>

                <label>ICON APLIKASI</label>
                <div class="icon-tabs">
                  <div class="itab active" id="ita-emoji" onclick="switchIcon('emoji','a')">😀 Emoji</div>
                  <div class="itab"        id="ita-img"   onclick="switchIcon('image','a')">🖼 File .ICO</div>
                </div>
                <div id="ioa-emoji" class="iopt active field">
                  <input type="text" name="iconEmoji" placeholder="misal: 🐳" maxlength="4" />
                  <div class="hint">Copy-paste 1 emoji dari keyboard</div>
                </div>
                <div id="ioa-img" class="iopt field">
                  <div class="up-row">
                    <div class="up-prev">
                      <img src="" alt="" id="prev-icon-a" style="display:none" />
                      <span class="no-img" id="noimg-a">Belum ada</span>
                    </div>
                    <div class="up-info">
                      <input type="file" name="iconImage" accept=".ico" onchange="previewFile(this,'prev-icon-a','noimg-a')" />
                      <span class="format-note">.ICO only</span>
                      <div class="hint">Maks 1MB</div>
                    </div>
                  </div>
                </div>

                <div class="field">
                  <label>DESKRIPSI</label>
                  <input type="text" name="description" placeholder="misal: Docker management UI" />
                </div>
                <div class="field">
                  <label>URL *</label>
                  <input type="url" name="url" placeholder="http://192.168.1.x:port" required />
                </div>
                <button type="submit" class="btn-p">+ Tambah Aplikasi</button>
              </form>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="panel col-table" style="height:fit-content">
        <div class="panel-head">
          <span>// daftar aplikasi</span>
          <span class="badge-blue"><?= count($apps) ?> total</span>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr>
              <th>ICON</th><th>NAMA</th><th>DESKRIPSI</th><th>URL</th><th>AKSI</th>
            </tr></thead>
            <tbody>
              <?php if (count($apps) === 0): ?>
                <tr class="empty-row"><td colspan="5">Belum ada aplikasi.</td></tr>
              <?php else: foreach ($apps as $a): ?>
                <tr class="<?= (int)$a['active'] === 0 ? 'row-inactive' : '' ?>">
                  <td class="td-icon">
                    <div class="td-icon-box">
                      <?php if ($a['icon_type'] === 'image' && $a['icon_value']): ?>
                        <img src="<?= e($a['icon_value']) ?>" alt="<?= e($a['name']) ?>" />
                      <?php else: ?><?= e($a['icon_value'] ?: '🔗') ?><?php endif; ?>
                    </div>
                  </td>
                  <td class="td-name"><?= e($a['name']) ?></td>
                  <td class="td-desc"><?= e($a['description'] ?: '—') ?></td>
                  <td class="td-url"><a href="<?= e($a['url']) ?>" target="_blank" rel="noopener"><?= e($a['url']) ?></a></td>
                  <td>
                    <div class="td-act">
                      <a class="btn-edit" href="/admin?edit=<?= $a['id'] ?>">✏ Edit</a>
                      <form method="POST" action="/admin/toggle.php?id=<?= $a['id'] ?>" style="display:inline">
                        <button type="submit"
                          class="<?= (int)$a['active'] === 0 ? 'btn-toggle-off' : 'btn-toggle-on' ?>"
                          title="<?= (int)$a['active'] === 0 ? 'Aktifkan card ini' : 'Nonaktifkan card ini' ?>">
                          <?= (int)$a['active'] === 0 ? '▶ Aktifkan' : '⏸ Nonaktif' ?>
                        </button>
                      </form>
                      <form method="POST" action="/admin/delete.php?id=<?= $a['id'] ?>" onsubmit="return confirm('Hapus <?= e($a['name']) ?>?')" style="display:inline">
                        <button type="submit" class="btn-del">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

  <!-- ══ TAB TAMPILAN ══ -->
  <div id="tab-settings" class="tab-panel">
    <div class="panel settings-max">
      <div class="panel-head">// pengaturan tampilan dashboard</div>
      <div class="panel-body">

        <?php if ($savedOk): ?>
          <div class="alert alert-success">✔ Pengaturan berhasil disimpan.</div>
        <?php endif; ?>

        <form method="POST" action="/admin/settings.php" enctype="multipart/form-data">

          <div class="s-section">
            <div class="s-title">Teks & Identitas</div>
            <div class="s-grid">
              <div class="field">
                <label>JUDUL APLIKASI</label>
                <input type="text" id="st-title" name="siteTitle" value="<?= e($settings['site_title']) ?>" placeholder="AppLauncher" maxlength="40" oninput="updatePreview()" />
              </div>
              <div class="field">
                <label>EMOJI LOGO (fallback)</label>
                <input type="text" id="st-emoji" name="logoEmoji" value="<?= e($settings['logo_emoji']) ?>" placeholder="⚡" maxlength="4" oninput="updatePreview()" />
                <div class="hint">Digunakan jika logo PNG belum diupload</div>
              </div>
            </div>
            <div class="field">
              <label>SUBJUDUL / TAGLINE</label>
              <input type="text" id="st-sub" name="siteSubtitle" value="<?= e($settings['site_subtitle']) ?>" placeholder="Local Dashboard" maxlength="60" oninput="updatePreview()" />
            </div>
          </div>

          <div class="s-section">
            <div class="s-title">Logo Header</div>
            <div class="up-row">
              <div class="up-prev" id="logo-prev-box">
                <?php if ($settings['logo_image']): ?>
                  <img src="<?= e($settings['logo_image']) ?>?v=<?= $v ?>" id="logo-prev-img" alt="Logo" />
                <?php else: ?>
                  <img src="" id="logo-prev-img" style="display:none" alt="" />
                  <span class="no-img" id="logo-noimg">Belum ada</span>
                <?php endif; ?>
              </div>
              <div class="up-info">
                <input type="file" name="logoImage" accept=".png,.jpg,.jpeg,.webp" onchange="previewUpload(this,'logo-prev-img','logo-noimg','prev-logo-el')" />
                <span class="format-note">.PNG / .JPG / .WEBP</span>
                <div class="hint">Otomatis di-resize &amp; dikompres ke WebP. Min 64×64px. Maks 2MB.</div>
                <?php if ($settings['logo_image']): ?>
                  <a href="/admin/clear_logo.php" class="clear-link" onclick="return confirm('Hapus logo?')">✕ Hapus logo</a>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="s-section">
            <div class="s-title">Favicon & Ikon Layar Utama (Add to Home Screen)</div>
            <div class="info-box">
              Upload file <strong>.ICO</strong> ini agar ikon muncul di tab browser dan saat dashboard ditambahkan ke layar utama <strong>iPhone (iOS)</strong> maupun <strong>Android</strong>. Gunakan ICO yang mengandung layer 192×192px atau 512×512px.
            </div>
            <div class="up-row">
              <div class="up-prev">
                <?php if ($settings['favicon_image']): ?>
                  <img src="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" id="fav-prev-img" alt="Favicon" />
                <?php else: ?>
                  <img src="" id="fav-prev-img" style="display:none" alt="" />
                  <span class="no-img" id="fav-noimg">Belum ada</span>
                <?php endif; ?>
              </div>
              <div class="up-info">
                <input type="file" name="faviconImage" accept=".ico" onchange="previewUpload(this,'fav-prev-img','fav-noimg',null)" />
                <span class="format-note">.ICO only</span>
                <div class="hint">ICO multi-size (16, 32, 48, 192px). Maks 2MB.</div>
                <?php if ($settings['favicon_image']): ?>
                  <a href="/admin/clear_favicon.php" class="clear-link" onclick="return confirm('Hapus favicon?')">✕ Hapus favicon</a>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="s-section">
            <div class="s-title">Logo Loading Screen (PNG / JPG / WebP / ICO)</div>
            <div class="info-box" style="margin-bottom:.85rem">
              Logo ini ditampilkan di tengah animasi loading saat halaman pertama kali dibuka. Jika tidak diupload, akan menggunakan logo header atau favicon secara otomatis.
            </div>
            <div class="up-row">
              <div class="up-prev">
                <?php if ($settings['loading_logo']): ?>
                  <img src="<?= e($settings['loading_logo']) ?>?v=<?= $v ?>" id="loading-prev-img" alt="Loading Logo" />
                <?php else: ?>
                  <img src="" id="loading-prev-img" style="display:none" alt="" />
                  <span class="no-img" id="loading-noimg">Auto</span>
                <?php endif; ?>
              </div>
              <div class="up-info">
                <input type="file" name="loadingLogo" accept=".png,.jpg,.jpeg,.webp,.ico" onchange="previewUpload(this,'loading-prev-img','loading-noimg',null)" />
                <span class="format-note">.PNG / .JPG / .WEBP / .ICO</span>
                <div class="hint">Otomatis di-resize &amp; dikompres ke WebP (kecuali ICO). Rekomendasi persegi, min 64×64px. Maks 2MB.</div>
                <?php if ($settings['loading_logo']): ?>
                  <a href="/admin/clear_loading_logo.php" class="clear-link" onclick="return confirm('Hapus logo loading?')">✕ Hapus logo loading</a>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="prev-box">
            <div class="prev-logo" id="prev-logo-el">
              <?php if ($settings['logo_image']): ?>
                <img src="<?= e($settings['logo_image']) ?>?v=<?= $v ?>" alt="" />
              <?php else: ?>
                <span id="prev-emoji-txt"><?= e($settings['logo_emoji'] ?: '⚡') ?></span>
              <?php endif; ?>
            </div>
            <div>
              <div class="prev-title" id="prev-title-txt"><?= e($settings['site_title']) ?></div>
              <div class="prev-sub"   id="prev-sub-txt"><?= e($settings['site_subtitle']) ?></div>
            </div>
          </div>

          <div style="margin-top:1.4rem">
            <button type="submit" class="btn-p">💾 Simpan Pengaturan</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- ══ TAB SETTING (Backup & Telegram) ══ -->
  <div id="tab-backup" class="tab-panel">

    <div class="bk-grid">

      <div class="bk-card">
        <div class="bk-head"><span class="icon">📦</span> Backup Data</div>
        <div class="bk-body">
          <p class="bk-desc">
            Backup mencakup semua data: daftar aplikasi, pengaturan tampilan, konfigurasi Telegram, dan semua file gambar (logo, favicon, icon). File backup dapat digunakan untuk restore di instalasi baru atau saat pindah server.
          </p>
          <div class="bk-actions">
            <a href="/admin/backup_download.php" class="btn-dl">⬇ Download Backup (.json)</a>
            <form method="POST" action="/admin/backup_telegram_send.php">
              <button type="submit" class="btn-tg" style="width:100%">
                ✈ Kirim Backup ke Telegram
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="bk-card">
        <div class="bk-head"><span class="icon">♻️</span> Restore Data</div>
        <div class="bk-body">
          <div class="warn-box">
            ⚠ Restore akan <strong>menimpa</strong> semua data saat ini termasuk aplikasi, pengaturan, dan file gambar. Pastikan Anda sudah download backup terbaru sebelum melakukan restore.
          </div>
          <form method="POST" action="/admin/backup_restore.php" enctype="multipart/form-data">
            <div class="field">
              <label>PILIH FILE BACKUP (.json)</label>
              <div class="upload-zone" id="restore-zone">
                <input type="file" name="backupFile" accept=".json" required onchange="showRestoreFile(this)" />
                <div class="uz-icon">📂</div>
                <div class="uz-text">Klik atau drag file backup di sini</div>
                <div class="uz-name" id="restore-fname"></div>
              </div>
            </div>
            <button type="submit" class="btn-restore"
              onclick="return confirm('⚠ PERHATIAN!\n\nSemua data saat ini akan ditimpa dengan data dari file backup.\n\nLanjutkan restore?')">
              ♻ Mulai Restore
            </button>
          </form>
        </div>
      </div>

      <div class="bk-card" style="grid-column:1/-1">
        <div class="bk-head"><span class="icon">✈️</span> Integrasi Telegram</div>
        <div class="bk-body">
          <div class="info-box" style="margin-bottom:1.1rem">
            <strong>Cara setup:</strong><br/>
            1. Buat bot baru via <strong>@BotFather</strong> di Telegram → salin Bot Token<br/>
            2. Kirim pesan ke bot Anda, lalu buka <code>https://api.telegram.org/bot&lt;TOKEN&gt;/getUpdates</code> → salin <code>chat.id</code><br/>
            3. Isi form di bawah, klik <strong>Test Koneksi</strong> untuk verifikasi, lalu simpan.
          </div>

          <form method="POST" action="/admin/telegram_save.php" id="tg-form">
            <div class="s-grid" style="margin-bottom:.85rem">
              <div class="field">
                <label>BOT TOKEN</label>
                <input type="text" name="botToken" id="tg-token"
                  value="<?= e($telegram['bot_token']) ?>"
                  placeholder="123456789:AAF..." autocomplete="off" />
                <div class="hint">Dari @BotFather — jangan dibagikan ke siapapun</div>
              </div>
              <div class="field">
                <label>CHAT ID</label>
                <div class="tg-row">
                  <div class="field">
                    <input type="text" name="chatId" id="tg-chatid"
                      value="<?= e($telegram['chat_id']) ?>"
                      placeholder="misal: 123456789 atau -100..." autocomplete="off" />
                  </div>
                  <button type="button" class="btn-test" onclick="testTelegram()">🔔 Test</button>
                </div>
                <div class="hint">ID pribadi atau group/channel (awali dengan -100 untuk grup)</div>
              </div>
            </div>

            <div class="field" style="background:var(--surface2);border:1px solid var(--border);border-radius:9px;padding:.85rem 1rem;margin-bottom:1rem">
              <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem">
                <div>
                  <label style="font-size:.72rem;color:var(--text);margin-bottom:.15rem;display:block;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700">Auto Backup Harian ke Telegram</label>
                  <div class="hint" style="margin-top:0">Kirim backup otomatis setiap hari pada jam yang ditentukan (via cron job aaPanel)</div>
                </div>
                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;margin:0">
                  <input type="checkbox" name="autoBackup" id="auto-backup-chk"
                    <?= $telegram['auto_backup'] ? 'checked' : '' ?>
                    style="width:16px;height:16px;accent-color:var(--accent);cursor:pointer" />
                  <span style="font-family:'Space Mono',monospace;font-size:.68rem;color:var(--muted)">Aktifkan</span>
                </label>
              </div>
              <div style="margin-top:.75rem;display:flex;align-items:center;gap:.75rem">
                <label style="margin:0;white-space:nowrap">JAM BACKUP</label>
                <select name="autoBackupHour" class="select-field" style="width:auto;min-width:100px">
                  <?php for ($h = 0; $h < 24; $h++): $hh = str_pad((string)$h, 2, '0', STR_PAD_LEFT); ?>
                    <option value="<?= $hh ?>" <?= $telegram['auto_backup_hour'] === $hh ? 'selected' : '' ?>><?= $hh ?>:00</option>
                  <?php endfor; ?>
                </select>
                <span class="hint" style="margin:0">Server time</span>
              </div>
            </div>

            <button type="submit" class="btn-p" style="max-width:280px">💾 Simpan Konfigurasi Telegram</button>
          </form>

          <div id="tg-test-result" style="display:none;margin-top:.9rem" class="alert"></div>
        </div>
      </div>

      <div class="bk-card" style="grid-column:1/-1">
        <div class="bk-head"><span class="icon">🕐</span> Pengaturan Timezone</div>
        <div class="bk-body">
          <div class="bk-desc">
            Timezone digunakan untuk auto backup harian, timestamp log, dan tampilan waktu di seluruh dashboard.
          </div>
          <form method="POST" action="/admin/timezone_save.php">
            <div class="field">
              <label>TIMEZONE SAAT INI</label>
              <select name="timezone" class="select-field" id="tz-select" onchange="previewTimezone()">
                <?php foreach ($tzList as $tz): ?>
                  <option value="<?= e($tz) ?>" <?= $system['timezone'] === $tz ? 'selected' : '' ?>><?= e($tz) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="tz-clock" id="tz-clock-preview">
              <span class="tz-icon">🕐</span>
              <span id="tz-time-txt">Memuat...</span>
            </div>
            <div class="hint" style="margin-top:.4rem;margin-bottom:.85rem">Preview waktu di timezone yang dipilih (update tiap detik)</div>

            <button type="submit" class="btn-p" style="max-width:280px">💾 Simpan Timezone</button>
          </form>
        </div>
      </div>

    </div>

  </div>

</main>

<footer style="max-width:1280px;margin:0 auto;padding:1.25rem 1.5rem;text-align:center">
  <div class="copyright">&copy;BernandiusAngga2026</div>
</footer>

<script>
  const html = document.documentElement;
  function setTheme(t) {
    html.setAttribute('data-theme', t);
    localStorage.setItem('dashboard-theme', t);
    const chk = document.getElementById('theme-chk');
    if (chk) chk.checked = (t === 'dark');
  }
  function toggleTheme(chk) { setTheme(chk.checked ? 'dark' : 'light'); }
  setTheme(localStorage.getItem('dashboard-theme') || 'light');

  function switchTab(name, el) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    el.classList.add('active');
  }

  const urlParams = new URLSearchParams(window.location.search);
  const initTab   = urlParams.get('tab') || 'apps';
  const initBtn   = document.getElementById('tbn-' + initTab);
  if (initBtn) switchTab(initTab, initBtn);
  else switchTab('apps', document.getElementById('tbn-apps'));

  function switchIcon(type, ctx) {
    ['emoji','img'].forEach(k => {
      document.getElementById('it'+ctx+'-'+k)?.classList.toggle('active', k===(type==='emoji'?'emoji':'img'));
      document.getElementById('io'+ctx+'-'+k)?.classList.toggle('active', k===(type==='emoji'?'emoji':'img'));
    });
  }

  function previewFile(input, imgId, noImgId) {
    const f = input.files[0]; if(!f) return;
    const r = new FileReader();
    r.onload = e => {
      const img = document.getElementById(imgId);
      if(img){ img.src = e.target.result; img.style.display=''; }
      const no = noImgId ? document.getElementById(noImgId) : null;
      if(no) no.style.display='none';
    };
    r.readAsDataURL(f);
  }

  function previewUpload(input, imgId, noImgId, previewLogoId) {
    const f = input.files[0]; if(!f) return;
    const r = new FileReader();
    r.onload = e => {
      const img = document.getElementById(imgId);
      if(img){ img.src = e.target.result; img.style.display=''; }
      const no = noImgId ? document.getElementById(noImgId) : null;
      if(no) no.style.display='none';
      if(previewLogoId) {
        const pl = document.getElementById(previewLogoId);
        if(pl) pl.innerHTML = '<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:contain"/>';
      }
    };
    r.readAsDataURL(f);
  }

  function showRestoreFile(input) {
    const f = input.files[0];
    const el = document.getElementById('restore-fname');
    if(f && el){ el.textContent = '📄 ' + f.name; el.style.display='block'; }
  }

  let tzClockInterval = null;
  function previewTimezone() {
    const sel = document.getElementById('tz-select');
    if (sel) updateTzClock(sel.value);
  }
  function updateTzClock(tz) {
    fetch('/admin/current_time.php?tz=' + encodeURIComponent(tz))
      .then(r => r.json())
      .then(d => {
        const el = document.getElementById('tz-time-txt');
        if(el) el.textContent = d.time;
      })
      .catch(() => {});
  }
  function startTzClock() {
    const sel = document.getElementById('tz-select');
    if(!sel) return;
    updateTzClock(sel.value);
    tzClockInterval = setInterval(() => {
      const s = document.getElementById('tz-select');
      if(s) updateTzClock(s.value);
    }, 1000);
  }

  const _origSwitchTab = switchTab;
  switchTab = function(name, el) {
    _origSwitchTab(name, el);
    if(name === 'backup') {
      startTzClock();
    } else {
      if(tzClockInterval) { clearInterval(tzClockInterval); tzClockInterval=null; }
    }
  };

  async function testTelegram() {
    const token  = document.getElementById('tg-token')?.value?.trim();
    const chatId = document.getElementById('tg-chatid')?.value?.trim();
    const result = document.getElementById('tg-test-result');
    if (!token || !chatId) {
      result.className = 'alert alert-error';
      result.textContent = '⚠ Isi Bot Token dan Chat ID terlebih dahulu.';
      result.style.display = 'block';
      return;
    }
    result.className = 'alert';
    result.style.background = 'var(--surface2)';
    result.style.border = '1px solid var(--border)';
    result.textContent = '⏳ Mengirim pesan test...';
    result.style.display = 'block';
    try {
      const r = await fetch('/admin/telegram_test.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'botToken=' + encodeURIComponent(token) + '&chatId=' + encodeURIComponent(chatId)
      });
      const d = await r.json();
      result.className = 'alert ' + (d.ok ? 'alert-success' : 'alert-error');
      result.style.background = '';
      result.style.border = '';
      result.textContent = (d.ok ? '✔ ' : '⚠ ') + d.msg;
    } catch(e) {
      result.className = 'alert alert-error';
      result.textContent = '⚠ ' + e.message;
    }
  }

  function updatePreview() {
    const t = document.getElementById('st-title');
    const s = document.getElementById('st-sub');
    const e = document.getElementById('st-emoji');
    if(t) document.getElementById('prev-title-txt').textContent = t.value || 'AppLauncher';
    if(s) document.getElementById('prev-sub-txt').textContent   = s.value || 'Local Dashboard';
    const et = document.getElementById('prev-emoji-txt');
    if(et && e) et.textContent = e.value || '⚡';
  }
</script>

</body>
</html>
