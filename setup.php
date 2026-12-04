<?php
/**
 * setup.php — Dijalankan SEKALI saja setelah import database,
 * untuk membuat akun admin pertama. Setelah selesai, HAPUS file ini
 * dari server (lihat DEPLOY_AAPANEL.md).
 */
require_once __DIR__ . '/includes/auth.php';

$alreadySetup = hasAnyAdminAccount();
$error = null;
$success = false;

if ($alreadySetup) {
    // Sudah ada admin — tolak akses agar tidak disalahgunakan orang lain.
    http_response_code(403);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $confirm  = (string)($_POST['confirm'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = db()->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
        $stmt->execute([$username, $hash]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Setup Admin — AppLauncher</title>
<style>
  body{font-family:system-ui,sans-serif;background:#0a0c10;color:#e4e8f0;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0;padding:1rem;box-sizing:border-box}
  .card{background:#111318;border:1px solid #1e2230;border-radius:14px;padding:2rem;max-width:420px;width:100%;box-sizing:border-box}
  h1{font-size:1.3rem;margin:0 0 .5rem}
  p{color:#8890ab;font-size:.85rem;line-height:1.5}
  label{display:block;font-size:.75rem;color:#8890ab;margin:.9rem 0 .3rem}
  input{width:100%;box-sizing:border-box;background:#0a0c10;border:1px solid #1e2230;border-radius:7px;color:#e4e8f0;padding:.6rem .8rem;font-size:.9rem}
  .pw-wrap{position:relative;width:100%}
  .pw-wrap input{padding-right:40px}
  .pw-wrap .pw-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);display:flex;align-items:center;justify-content:center;width:auto;height:auto;margin:0;padding:0;background:none;border:none;border-radius:0;color:#8890ab;font-size:1rem;font-weight:400;line-height:1;cursor:pointer;opacity:.55;transition:opacity .2s}
  .pw-toggle:hover{opacity:1}
  button{margin-top:1.2rem;width:100%;background:linear-gradient(135deg,#4f7fe8,#6c4fe0);border:none;border-radius:7px;color:#fff;font-weight:700;padding:.7rem;cursor:pointer;font-size:.9rem}
  .err{background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.3);color:#f87171;padding:.6rem .9rem;border-radius:7px;font-size:.82rem;margin-top:1rem}
  .ok{background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.3);color:#34d399;padding:.9rem 1rem;border-radius:7px;font-size:.85rem}
  a{color:#5b8dee}
  code{background:#0a0c10;padding:2px 6px;border-radius:4px;font-size:.8rem}
  .copyright{text-align:center;margin-top:.75rem;font-family:'Space Mono',monospace;font-size:.62rem;color:#8890ab}
</style>
</head>
<body>
<div class="card">
  <h1>⚡ Setup Akun Admin</h1>

  <?php if ($alreadySetup): ?>
    <div class="err">Akun admin sudah pernah dibuat. Demi keamanan, halaman ini nonaktif.
    Silakan <a href="/admin">login di sini</a>. Jika lupa password, ubah langsung lewat
    tabel <code>admin_users</code> di phpMyAdmin.</div>

  <?php elseif ($success): ?>
    <div class="ok">✔ Akun admin berhasil dibuat! Silakan <a href="/admin">login sekarang</a>.
    <br><br><strong>PENTING:</strong> hapus file <code>setup.php</code> ini dari server
    (via aaPanel File Manager) agar tidak bisa diakses lagi.</div>

  <?php else: ?>
    <p>Buat akun admin pertama untuk dashboard ini. Halaman ini hanya bisa diakses satu kali.</p>
    <?php if ($error): ?><div class="err">⚠ <?= e($error) ?></div><?php endif; ?>
    <form method="POST">
      <label>USERNAME</label>
      <input type="text" name="username" placeholder="Bebas, sesuai keinginan Anda" required autofocus />
      <label>PASSWORD (min. 6 karakter)</label>
      <div class="pw-wrap">
        <input type="password" name="password" id="setup-pw1" required />
        <button type="button" class="pw-toggle" onclick="togglePw('setup-pw1', this)" aria-label="Tampilkan password">👁</button>
      </div>
      <label>KONFIRMASI PASSWORD</label>
      <div class="pw-wrap">
        <input type="password" name="confirm" id="setup-pw2" required />
        <button type="button" class="pw-toggle" onclick="togglePw('setup-pw2', this)" aria-label="Tampilkan password">👁</button>
      </div>
      <button type="submit">Buat Akun Admin</button>
    </form>
  <?php endif; ?>
  <div class="copyright">&copy;BernandiusAngga2026</div>
</div>
<script>
  function togglePw(id, btn) {
    const input = document.getElementById(id);
    const hidden = input.type === 'password';
    input.type = hidden ? 'text' : 'password';
    btn.style.opacity = hidden ? '1' : '.55';
  }
</script>
</body>
</html>
