<?php
require_once __DIR__ . '/includes/auth.php';

if (isAdmin()) { redirect('/admin'); }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    if (attemptLogin($username, $password)) {
        redirect('/admin');
    }
    $error = 'Username atau password salah.';
}

$settings = getSettings();
$loadingImage = $settings['loading_logo'] ?: ($settings['logo_image'] ?: $settings['favicon_image']);
$v = settingsAssetVersion($settings);
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — <?= e($settings['site_title']) ?></title>
  <?php if ($settings['favicon_image']): ?>
    <link rel="icon" type="image/x-icon" href="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" />
    <link rel="apple-touch-icon" href="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" />
  <?php endif; ?>
  <?php if ($loadingImage): ?>
    <link rel="preload" as="image" href="<?= e($loadingImage) ?>?v=<?= $v ?>" fetchpriority="high" />
  <?php endif; ?>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root{--bg:#f0f2f7;--surface:#fff;--border:#dde1ec;--accent:#4f7fe8;--accent2:#6c4fe0;--text:#1a1d2e;--muted:#8890ab;--error:#dc2626;}
    [data-theme="dark"]{--bg:#0a0c10;--surface:#111318;--border:#1e2230;--accent:#5b8dee;--accent2:#7c5bf0;--text:#e4e8f0;--muted:#6b7280;--error:#f87171;}
    *{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--bg);color:var(--text);font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1rem;transition:background .3s,color .3s}

    #loading-screen{position:fixed;inset:0;z-index:9999;background:var(--bg);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1.5rem;transition:opacity .5s ease,visibility .5s ease}
    #loading-screen.hidden{opacity:0;visibility:hidden}
    .loader-wrap{position:relative;width:90px;height:90px;display:flex;align-items:center;justify-content:center}
    .loader{position:absolute;inset:0;box-shadow:0px 20px 40px #ff4646,0px -20px 40px #8949ff,20px 0px 40px #ff07fb,-20px 0px 40px #ff07fb;border-radius:50%;animation:loaderRotate 1s linear infinite}
    @keyframes loaderRotate{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
    .loader-logo{position:relative;z-index:2;width:54px;height:54px;border-radius:50%;overflow:hidden;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:1.6rem}
    .loader-logo img{width:100%;height:100%;object-fit:contain;padding:6px}
    .loader-title{font-size:.82rem;font-weight:700;color:var(--text)}

    .card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:2.25rem 2rem;width:100%;max-width:400px;box-shadow:0 8px 40px rgba(0,0,0,.10);animation:fadeUp .38s ease both;transition:background .3s,border-color .3s}
    @keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
    .top-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem}
    .logo{display:flex;align-items:center;gap:.75rem}
    .logo-img{width:40px;height:40px;object-fit:contain;border-radius:9px}
    .logo-emoji{width:40px;height:40px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;box-shadow:0 0 18px rgba(79,127,232,.28)}
    .logo-label{font-size:.68rem;font-family:'Space Mono',monospace;color:var(--muted)}
    .logo-title-text{font-size:1rem;font-weight:800}
    h1{font-size:1.5rem;font-weight:800;margin-bottom:.25rem;letter-spacing:-.02em}
    .subtitle{font-size:.8rem;color:var(--muted);margin-bottom:1.75rem}
    label{display:block;font-size:.7rem;font-family:'Space Mono',monospace;color:var(--muted);margin-bottom:.35rem;letter-spacing:.05em}
    input{width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:8px;color:var(--text);font-family:'Space Mono',monospace;font-size:.88rem;padding:.65rem .9rem;outline:none;margin-bottom:1.1rem;transition:border-color .2s,box-shadow .2s,background .3s}
    input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(79,127,232,.14)}
    .pw-wrap{position:relative;margin-bottom:1.1rem}
    .pw-wrap input{padding-right:2.6rem;margin-bottom:0}
    .pw-toggle{position:absolute;top:0;right:0;height:100%;width:2.6rem;display:flex;align-items:center;justify-content:center;background:none;border:none;color:var(--muted);cursor:pointer;padding:0;transition:color .2s}
    .pw-toggle:hover{color:var(--accent)}
    button[type="submit"]{width:100%;background:linear-gradient(135deg,var(--accent),var(--accent2));border:none;border-radius:8px;color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:.92rem;font-weight:700;padding:.75rem;cursor:pointer;margin-top:.35rem;transition:opacity .2s,transform .2s,box-shadow .2s;box-shadow:0 4px 16px rgba(79,127,232,.25)}
    button[type="submit"]:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 8px 24px rgba(79,127,232,.35)}
    .error-box{background:rgba(220,38,38,.08);border:1px solid rgba(220,38,38,.25);border-radius:8px;color:var(--error);font-size:.8rem;padding:.65rem .9rem;margin-bottom:1.25rem;font-family:'Space Mono',monospace}
    .back-link{display:block;text-align:center;margin-top:1.25rem;font-family:'Space Mono',monospace;font-size:.7rem;color:var(--muted);text-decoration:none;transition:color .2s}
    .back-link:hover{color:var(--accent)}
    .copyright{text-align:center;margin-top:.75rem;font-family:'Space Mono',monospace;font-size:.62rem;color:var(--muted)}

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
  </style>
</head>
<body>

<div id="loading-screen">
  <div class="loader-wrap">
    <div class="loader"></div>
    <div class="loader-logo">
      <?php if ($loadingImage): ?>
        <img src="<?= e($loadingImage) ?>?v=<?= $v ?>" alt="" width="54" height="54" fetchpriority="high" />
      <?php else: ?>
        <span><?= e($settings['logo_emoji'] ?: '⚡') ?></span>
      <?php endif; ?>
    </div>
  </div>
  <div class="loader-title"><?= e($settings['site_title']) ?></div>
</div>

<div class="card">
  <div class="top-row">
    <div class="logo">
      <?php if ($settings['logo_image']): ?>
        <img class="logo-img" src="<?= e($settings['logo_image']) ?>?v=<?= $v ?>" alt="Logo" />
      <?php else: ?>
        <div class="logo-emoji"><?= e($settings['logo_emoji'] ?: '⚡') ?></div>
      <?php endif; ?>
      <div>
        <div class="logo-label">// admin access</div>
        <div class="logo-title-text"><?= e($settings['site_title']) ?></div>
      </div>
    </div>
    <label class="toggle-switch" title="Ganti tema">
      <input type="checkbox" id="theme-chk" onchange="toggleTheme(this)" />
      <div class="slider">
        <div class="clouds">
          <svg class="cloud cloud1" viewBox="0 0 64 64"><path d="M48 28c0-8.837-7.163-16-16-16-6.627 0-12.29 4.03-14.797 9.847C12.031 22.583 8 27.046 8 32.5 8 38.299 12.701 43 18.5 43H48c4.418 0 8-3.582 8-8s-3.582-8-8-8z"/></svg>
          <svg class="cloud cloud2" viewBox="0 0 64 64"><path d="M48 28c0-8.837-7.163-16-16-16-6.627 0-12.29 4.03-14.797 9.847C12.031 22.583 8 27.046 8 32.5 8 38.299 12.701 43 18.5 43H48c4.418 0 8-3.582 8-8s-3.582-8-8-8z"/></svg>
        </div>
      </div>
    </label>
  </div>

  <h1>Masuk</h1>
  <p class="subtitle">Akses terbatas untuk administrator.</p>

  <?php if ($error): ?><div class="error-box">⚠ <?= e($error) ?></div><?php endif; ?>

  <form method="POST" action="/admin">
    <label for="username">USERNAME</label>
    <input type="text" id="username" name="username" placeholder="Masukkan username" autocomplete="username" required />
    <label for="password">PASSWORD</label>
    <div class="pw-wrap">
      <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required />
      <button type="button" class="pw-toggle" id="pw-toggle" onclick="togglePassword()" aria-label="Tampilkan password" title="Tampilkan/sembunyikan password">
        <svg id="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg id="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.06M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
      </button>
    </div>
    <button type="submit">Masuk ke Panel →</button>
  </form>
  <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
  <div class="copyright">&copy;BernandiusAngga2026</div>
</div>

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

  function togglePassword() {
    const input = document.getElementById('password');
    const eyeOpen = document.getElementById('eye-open');
    const eyeClosed = document.getElementById('eye-closed');
    const btn = document.getElementById('pw-toggle');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    eyeOpen.style.display = isHidden ? 'none' : '';
    eyeClosed.style.display = isHidden ? '' : 'none';
    btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
  }

  window.addEventListener('load', () => {
    setTimeout(() => {
      const ls = document.getElementById('loading-screen');
      if (ls) ls.classList.add('hidden');
    }, 600);
  });
</script>
</body>
</html>
