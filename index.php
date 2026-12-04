<?php
require_once __DIR__ . '/includes/functions.php';

$settings   = getSettings();
$allApps    = getApps(true); // hanya yang aktif
$activeCount = count($allApps);
$v = time(); // cache-buster utk gambar
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($settings['site_title']) ?> — <?= e($settings['site_subtitle']) ?></title>
  <?php if ($settings['favicon_image']): ?>
    <link rel="icon" type="image/x-icon" href="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" />
    <link rel="apple-touch-icon" href="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" />
    <link rel="manifest" href="manifest.php" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="<?= e($settings['site_title']) ?>" />
    <meta name="mobile-web-app-capable" content="yes" />
  <?php endif; ?>
  <meta name="theme-color" content="#4f7fe8" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg:#f0f2f7;--surface:#fff;--surface2:#f5f6fa;
      --border:#dde1ec;--accent:#4f7fe8;--accent2:#6c4fe0;
      --text:#1a1d2e;--muted:#8890ab;--glow:rgba(79,127,232,.10);
      --shadow:0 2px 10px rgba(79,127,232,.07),0 1px 3px rgba(0,0,0,.05);
      --shadow-h:0 12px 36px rgba(79,127,232,.15),0 4px 10px rgba(0,0,0,.07);
      --hbg:rgba(255,255,255,.9);
    }
    [data-theme="dark"] {
      --bg:#0a0c10;--surface:#111318;--surface2:#161920;
      --border:#1e2230;--accent:#5b8dee;--accent2:#7c5bf0;
      --text:#e4e8f0;--muted:#6b7280;--glow:rgba(91,141,238,.12);
      --shadow:0 2px 12px rgba(0,0,0,.4);
      --shadow-h:0 12px 40px rgba(91,141,238,.13),0 4px 12px rgba(0,0,0,.5);
      --hbg:rgba(17,19,24,.9);
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--bg);color:var(--text);font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;transition:background .3s,color .3s}

    #loading-screen {
      position:fixed;inset:0;z-index:9999;
      background:var(--bg);
      display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1.5rem;
      transition:opacity .5s ease, visibility .5s ease;
    }
    #loading-screen.hidden { opacity:0;visibility:hidden; }
    .loader-wrap { position:relative;width:100px;height:100px;display:flex;align-items:center;justify-content:center; }
    .loader {
      position:absolute;inset:0;
      box-shadow:0px 20px 40px #ff4646,0px -20px 40px #8949ff,20px 0px 40px #ff07fb,-20px 0px 40px #ff07fb;
      border-radius:50%;
      animation:loaderRotate 1s linear infinite;
    }
    @keyframes loaderRotate { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
    .loader-logo {
      position:relative;z-index:2;
      width:60px;height:60px;border-radius:50%;overflow:hidden;
      background:var(--bg);
      display:flex;align-items:center;justify-content:center;
      font-size:1.8rem;
    }
    .loader-logo img { width:100%;height:100%;object-fit:contain;padding:6px; }
    .loader-title { font-size:.85rem;font-weight:700;color:var(--text);letter-spacing:.02em; }

    header{background:var(--hbg);border-bottom:1px solid var(--border);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);position:sticky;top:0;z-index:50;transition:background .3s,border-color .3s}
    .hi{max-width:1280px;margin:0 auto;padding:.6rem 1.25rem;display:flex;align-items:center;gap:.7rem}
    .logo-img{width:34px;height:34px;object-fit:contain;border-radius:8px;flex-shrink:0}
    .logo-emoji{width:34px;height:34px;flex-shrink:0;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1rem;box-shadow:0 0 12px rgba(79,127,232,.22)}
    .logo-title{font-size:.98rem;font-weight:800;letter-spacing:-.02em;color:var(--text)}
    .logo-sub{font-family:'Space Mono',monospace;font-size:.56rem;color:var(--muted)}

    .theme-toggle-wrapper{margin-left:auto;display:flex;align-items:center;justify-content:center}
    .toggle-switch{position:relative;display:inline-block;width:52px;height:26px;transition:transform .2s;flex-shrink:0}
    .toggle-switch:hover{transform:scale(1.08)}
    .toggle-switch input{opacity:0;width:0;height:0}
    .slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:linear-gradient(145deg,#f1c40f,#f39c12);transition:.4s;border-radius:34px;box-shadow:0 0 10px rgba(241,196,15,.45);overflow:hidden}
    .slider:before{position:absolute;content:"☀️";height:20px;width:20px;left:3px;bottom:3px;background:white;transition:.4s;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;box-shadow:0 0 6px rgba(0,0,0,.1);z-index:2}
    .toggle-switch input:checked + .slider{background:linear-gradient(145deg,#2c3e50,#34495e);box-shadow:0 0 10px rgba(44,62,80,.45)}
    .toggle-switch input:checked + .slider:before{transform:translateX(26px);content:"🌙"}
    .clouds{position:absolute;width:100%;height:100%;overflow:hidden;pointer-events:none}
    .cloud{position:absolute;width:13px;height:13px;fill:rgba(255,255,255,.8);transition:all .4s ease;filter:drop-shadow(0 1px 2px rgba(0,0,0,.1))}
    .cloud1{top:6px;left:6px;animation:floatCloud1 8s infinite linear}
    .cloud2{top:9px;left:26px;transform:scale(.8);animation:floatCloud2 12s infinite linear}
    @keyframes floatCloud1{0%{transform:translateX(-13px);opacity:0}20%{opacity:1}80%{opacity:1}100%{transform:translateX(52px);opacity:0}}
    @keyframes floatCloud2{0%{transform:translateX(-13px) scale(.8);opacity:0}20%{opacity:.7}80%{opacity:.7}100%{transform:translateX(52px) scale(.8);opacity:0}}
    .toggle-switch input:checked + .slider .cloud{opacity:0;transform:translateY(-13px)}
    @media(prefers-reduced-motion:reduce){.cloud{animation:none}}

    main{max-width:1280px;margin:0 auto;padding:1.75rem 1.25rem}
    .section-bar{display:flex;align-items:center;gap:.65rem;margin-bottom:1.2rem}
    .s-label{font-size:.62rem;font-family:'Space Mono',monospace;letter-spacing:.15em;text-transform:uppercase;color:var(--muted)}
    .s-count{font-size:.6rem;font-family:'Space Mono',monospace;color:var(--accent);background:rgba(79,127,232,.1);border:1px solid rgba(79,127,232,.2);padding:2px 8px;border-radius:99px}

    .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:.75rem}
    @media(min-width:640px){.grid{gap:1rem}}
    @media(min-width:768px){.grid{grid-template-columns:repeat(3,1fr)}}
    @media(min-width:1100px){.grid{grid-template-columns:repeat(4,1fr)}}

    .card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:1rem;text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:.6rem;position:relative;overflow:hidden;box-shadow:var(--shadow);text-align:center;transition:transform .22s cubic-bezier(.22,1,.36,1),box-shadow .22s,border-color .22s,background .3s}
    @media(min-width:640px){.card{padding:1.25rem;gap:.75rem}}
    .card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--glow) 0%,transparent 60%);opacity:0;transition:opacity .22s;pointer-events:none}
    .card:hover{transform:translateY(-4px) scale(1.012);border-color:rgba(79,127,232,.35);box-shadow:var(--shadow-h)}
    .card:hover::before{opacity:1}
    .card-icon{width:52px;height:52px;border-radius:11px;border:1px solid var(--border);background:var(--surface2);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;transition:border-color .22s,background .22s}
    @media(min-width:640px){.card-icon{width:58px;height:58px}}
    .card:hover .card-icon{border-color:rgba(79,127,232,.3);background:rgba(79,127,232,.07)}
    .card-icon img{width:100%;height:100%;object-fit:contain;padding:8px}
    .card-icon .emoji{font-size:1.8rem;line-height:1}
    @media(min-width:640px){.card-icon .emoji{font-size:2.1rem}}
    .card-name{font-size:.86rem;font-weight:700;color:var(--text);letter-spacing:-.01em;line-height:1.3}
    @media(min-width:640px){.card-name{font-size:.94rem}}
    .card-desc{font-size:.72rem;color:var(--muted);line-height:1.5;flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    @media(min-width:640px){.card-desc{font-size:.78rem}}
    .card-arrow{font-size:.64rem;font-family:'Space Mono',monospace;color:var(--accent);opacity:0;transition:opacity .2s,transform .2s}
    .card:hover .card-arrow{opacity:1;transform:translateX(4px)}
    .empty{grid-column:1/-1;text-align:center;padding:4rem 1rem;color:var(--muted)}
    .empty-icon{font-size:2.5rem;opacity:.35;margin-bottom:.75rem}
    .empty p{font-size:.85rem}
    footer{max-width:1280px;margin:3rem auto 0;padding:1.5rem 1.25rem;border-top:1px solid var(--border);font-family:'Space Mono',monospace;font-size:.56rem;color:var(--muted);text-align:center;transition:border-color .3s}
    .copyright{text-align:center;margin-top:.5rem;font-family:'Space Mono',monospace;font-size:.62rem;color:var(--muted)}
    @keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
    .card{animation:fadeUp .35s ease both}
    <?php for ($i = 0; $i < 32; $i++): ?>.card:nth-child(<?= $i + 1 ?>){animation-delay:<?= number_format($i * 0.03, 2) ?>s}<?php endfor; ?>
  </style>
</head>
<body>

<div id="loading-screen">
  <div class="loader-wrap">
    <div class="loader"></div>
    <div class="loader-logo">
      <?php if ($settings['loading_logo']): ?>
        <img src="<?= e($settings['loading_logo']) ?>?v=<?= $v ?>" alt="Logo" />
      <?php elseif ($settings['logo_image']): ?>
        <img src="<?= e($settings['logo_image']) ?>?v=<?= $v ?>" alt="Logo" />
      <?php elseif ($settings['favicon_image']): ?>
        <img src="<?= e($settings['favicon_image']) ?>?v=<?= $v ?>" alt="Logo" />
      <?php else: ?>
        <span><?= e($settings['logo_emoji'] ?: '⚡') ?></span>
      <?php endif; ?>
    </div>
  </div>
  <div class="loader-title"><?= e($settings['site_title']) ?></div>
</div>

<header>
  <div class="hi">
    <?php if ($settings['logo_image']): ?>
      <img class="logo-img" src="<?= e($settings['logo_image']) ?>?v=<?= $v ?>" alt="Logo" />
    <?php else: ?>
      <div class="logo-emoji"><?= e($settings['logo_emoji'] ?: '⚡') ?></div>
    <?php endif; ?>
    <div>
      <div class="logo-title"><?= e($settings['site_title']) ?></div>
      <div class="logo-sub"><?= e($settings['site_subtitle']) ?></div>
    </div>

    <div class="theme-toggle-wrapper">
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
  </div>
</header>

<main>
  <div class="section-bar">
    <span class="s-label">// aplikasi</span>
    <span class="s-count"><?= $activeCount ?> terdaftar</span>
  </div>
  <div class="grid">
    <?php if ($activeCount === 0): ?>
      <div class="empty">
        <div class="empty-icon">📭</div>
        <p>Belum ada aplikasi terdaftar.</p>
      </div>
    <?php else: foreach ($allApps as $app): ?>
      <a class="card" href="<?= e($app['url']) ?>" target="_blank" rel="noopener noreferrer">
        <div class="card-icon">
          <?php if ($app['icon_type'] === 'image' && $app['icon_value']): ?>
            <img src="<?= e($app['icon_value']) ?>" alt="<?= e($app['name']) ?>" loading="lazy" />
          <?php else: ?>
            <span class="emoji"><?= e($app['icon_value'] ?: '🔗') ?></span>
          <?php endif; ?>
        </div>
        <div class="card-name"><?= e($app['name']) ?></div>
        <div class="card-desc"><?= e($app['description'] ?: 'Tidak ada deskripsi.') ?></div>
        <div class="card-arrow">Buka ↗</div>
      </a>
    <?php endforeach; endif; ?>
  </div>
</main>

<footer>
  <?= e($settings['site_title']) ?> &mdash; Local Dashboard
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

  window.addEventListener('load', () => {
    setTimeout(() => {
      const ls = document.getElementById('loading-screen');
      if (ls) ls.classList.add('hidden');
    }, 600);
  });
</script>

</body>
</html>
