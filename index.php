<?php
require_once __DIR__ . '/includes/functions.php';

$settings   = getSettings();
$allApps    = getApps(true); // hanya yang aktif
$activeCount = count($allApps);
$loadingImage = $settings['loading_logo'] ?: ($settings['logo_image'] ?: $settings['favicon_image']);
$v = settingsAssetVersion($settings); // cache-buster stabil berbasis filemtime
?>
<!DOCTYPE html>
<html lang="id" data-theme="light" data-app-view="grid">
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
  <?php if ($loadingImage): ?>
    <link rel="preload" as="image" href="<?= e($loadingImage) ?>?v=<?= $v ?>" fetchpriority="high" />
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

    .view-switch{margin-left:auto;width:34px;height:34px;border:1px solid var(--border);border-radius:8px;background:var(--surface);color:var(--muted);display:inline-flex;align-items:center;justify-content:center;cursor:pointer;transition:color .2s,border-color .2s,background .2s,transform .2s}
    .view-switch:hover{color:var(--accent);border-color:rgba(79,127,232,.35);background:rgba(79,127,232,.07)}
    .view-switch:active{transform:scale(.94)}
    .view-switch:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
    .view-switch svg{width:17px;height:17px;pointer-events:none}

    .app-list{display:grid;gap:.75rem;transition:opacity .2s,transform .2s}
    .app-list.view-anim{animation:viewFade .22s ease both}
    @keyframes viewFade{from{opacity:.35;transform:translateY(4px)}to{opacity:1;transform:translateY(0)}}
    @media(prefers-reduced-motion:reduce){.app-list.view-anim{animation:none}}

    [data-app-view="grid"] .app-list{grid-template-columns:repeat(2,1fr)}
    @media(min-width:640px){.app-list{gap:1rem}}
    @media(min-width:768px){[data-app-view="grid"] .app-list{grid-template-columns:repeat(3,1fr)}}
    @media(min-width:1100px){[data-app-view="grid"] .app-list{grid-template-columns:repeat(4,1fr)}}

    .app-list-head{display:none}

    [data-app-view="list"] .app-list,
    [data-app-view="tiles"] .app-list{grid-template-columns:1fr}
    @media(min-width:768px){[data-app-view="tiles"] .app-list{grid-template-columns:repeat(2,1fr)}}

    [data-app-view="list"] .card{display:grid;grid-template-columns:44px minmax(0,1fr) auto;grid-template-areas:"icon name arrow" "icon desc arrow";column-gap:.8rem;row-gap:.1rem;align-items:center;text-align:left;padding:.7rem .95rem}
    [data-app-view="list"] .card-icon{grid-area:icon;width:44px;height:44px}
    [data-app-view="list"] .card-name{grid-area:name;align-self:end}
    [data-app-view="list"] .card-desc{grid-area:desc;align-self:start;-webkit-line-clamp:1;text-align:left}
    [data-app-view="list"] .card-arrow{grid-area:arrow;opacity:1;transform:none;font-size:.68rem}

    [data-app-view="tiles"] .card{display:grid;grid-template-columns:56px minmax(0,1fr) auto;grid-template-areas:"icon name arrow" "icon desc desc" "icon url url";column-gap:.9rem;row-gap:.2rem;align-items:center;text-align:left;padding:1rem}
    [data-app-view="tiles"] .card-icon{grid-area:icon;width:56px;height:56px;align-self:start}
    [data-app-view="tiles"] .card-name{grid-area:name}
    [data-app-view="tiles"] .card-desc{grid-area:desc;text-align:left;-webkit-line-clamp:2}
    [data-app-view="tiles"] .card-url{grid-area:url;display:block;font-family:'Space Mono',monospace;font-size:.62rem;color:var(--accent);opacity:.8;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    [data-app-view="tiles"] .card-arrow{grid-area:arrow;opacity:1;transform:none;font-size:.68rem}

    [data-app-view="details"] .app-list{display:block;background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow-x:auto;box-shadow:var(--shadow)}
    [data-app-view="details"] .app-list-head{display:grid;grid-template-columns:44px minmax(130px,1fr) minmax(180px,1.8fr) minmax(140px,1.2fr) 100px 80px;gap:.8rem;align-items:center;min-width:760px;padding:.55rem 1rem;border-bottom:1px solid var(--border);background:var(--surface2);font-family:'Space Mono',monospace;font-size:.54rem;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
    [data-app-view="details"] .card{display:grid;grid-template-columns:44px minmax(130px,1fr) minmax(180px,1.8fr) minmax(140px,1.2fr) 100px 80px;gap:.8rem;align-items:center;min-width:760px;text-align:left;padding:.7rem 1rem;border:0;border-bottom:1px solid var(--border);border-radius:0;box-shadow:none;transform:none;background:transparent}
    [data-app-view="details"] .card:last-child{border-bottom:0}
    [data-app-view="details"] .card:hover{transform:none;box-shadow:none;background:rgba(79,127,232,.04)}
    [data-app-view="details"] .card::before{display:none}
    [data-app-view="details"] .card-icon{width:38px;height:38px}
    [data-app-view="details"] .card-name{font-size:.82rem}
    [data-app-view="details"] .card-desc{font-size:.72rem;-webkit-line-clamp:1;text-align:left}
    [data-app-view="details"] .card-url,
    [data-app-view="details"] .card-date{display:block}
    [data-app-view="details"] .card-url{font-family:'Space Mono',monospace;font-size:.62rem;color:var(--accent);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    [data-app-view="details"] .card-date{font-family:'Space Mono',monospace;font-size:.62rem;color:var(--muted)}
    [data-app-view="details"] .card-arrow{opacity:1;transform:none;font-size:.66rem;text-align:right}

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
    .card-url,.card-date{display:none}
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
  <script>
    (function () {
      var v = localStorage.getItem('dashboard-view');
      if (['grid', 'list', 'details', 'tiles'].indexOf(v) === -1) v = 'grid';
      document.documentElement.setAttribute('data-app-view', v);
    })();
  </script>
</head>
<body>

<div id="loading-screen">
  <div class="loader-wrap">
    <div class="loader"></div>
    <div class="loader-logo">
      <?php if ($loadingImage): ?>
        <img src="<?= e($loadingImage) ?>?v=<?= $v ?>" alt="Logo" width="60" height="60" fetchpriority="high" />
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
    <button type="button" class="view-switch" id="view-switch" title="Tampilan grid — klik untuk list" aria-label="Tampilan grid — klik untuk list">
      <svg id="view-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="3" width="7" height="7" rx="1"/>
        <rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="3" y="14" width="7" height="7" rx="1"/>
        <rect x="14" y="14" width="7" height="7" rx="1"/>
      </svg>
    </button>
  </div>
  <div class="app-list" id="app-list">
    <?php if ($activeCount > 0): ?>
      <div class="app-list-head" aria-hidden="true">
        <span>Ikon</span><span>Nama</span><span>Deskripsi</span><span>URL</span><span>Tanggal</span><span>Aksi</span>
      </div>
    <?php endif; ?>
    <?php if ($activeCount === 0): ?>
      <div class="empty">
        <div class="empty-icon">📭</div>
        <p>Belum ada aplikasi terdaftar.</p>
      </div>
    <?php else: foreach ($allApps as $app): ?>
      <?php $created = !empty($app['created_at']) ? date('d/m/Y', strtotime($app['created_at'])) : '—'; ?>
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
        <div class="card-url"><?= e($app['url']) ?></div>
        <div class="card-date"><?= e($created) ?></div>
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

  const APP_VIEWS = [
    {
      id: 'grid', label: 'Grid',
      icon: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'
    },
    {
      id: 'list', label: 'List',
      icon: '<rect x="3" y="5" width="2" height="2" rx=".5" fill="currentColor" stroke="none"/><rect x="3" y="11" width="2" height="2" rx=".5" fill="currentColor" stroke="none"/><rect x="3" y="17" width="2" height="2" rx=".5" fill="currentColor" stroke="none"/><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/>'
    },
    {
      id: 'details', label: 'Details',
      icon: '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="9" x2="9" y2="21"/>'
    },
    {
      id: 'tiles', label: 'Tiles',
      icon: '<rect x="3" y="3" width="7" height="18" rx="1"/><rect x="14" y="3" width="7" height="8" rx="1"/><rect x="14" y="13" width="7" height="8" rx="1"/>'
    }
  ];

  const viewBtn = document.getElementById('view-switch');
  const viewIcon = document.getElementById('view-icon');
  const appList = document.getElementById('app-list');

  function setAppView(id, animate) {
    let idx = APP_VIEWS.findIndex(v => v.id === id);
    if (idx === -1) idx = 0;
    const view = APP_VIEWS[idx];
    const next = APP_VIEWS[(idx + 1) % APP_VIEWS.length];
    html.setAttribute('data-app-view', view.id);
    localStorage.setItem('dashboard-view', view.id);
    if (viewIcon) viewIcon.innerHTML = view.icon;
    if (viewBtn) {
      const text = 'Tampilan ' + view.label + ' — klik untuk ' + next.label.toLowerCase();
      viewBtn.title = text;
      viewBtn.setAttribute('aria-label', text);
    }
    if (animate && appList) {
      appList.classList.remove('view-anim');
      void appList.offsetWidth;
      appList.classList.add('view-anim');
    }
  }

  if (viewBtn) {
    setAppView(html.getAttribute('data-app-view') || 'grid', false);
    viewBtn.addEventListener('click', () => {
      const idx = APP_VIEWS.findIndex(v => v.id === html.getAttribute('data-app-view'));
      setAppView(APP_VIEWS[(idx + 1) % APP_VIEWS.length].id, true);
    });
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
