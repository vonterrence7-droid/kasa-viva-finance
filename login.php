<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = $_POST['password'] ?? '';
    if (hash_equals(APP_PASSWORD, $pw)) {
        $_SESSION['kv_auth'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Contraseña incorrecta.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars(APP_NAME) ?> — Control Financiero</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
  :root{ --accent:#2563EB; --accent-dark:#1d4ed8; --dark:#0f172a; --dark-2:#1e293b; --border:#e2e8f0; --danger:#dc2626; --danger-bg:#fef2f2; }
  *{box-sizing:border-box;}
  body{ margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
    background:linear-gradient(135deg, var(--dark) 0%, var(--dark-2) 100%); font-family:'Inter',sans-serif; }
  .box{ background:#fff; border-radius:12px; padding:36px; width:100%; max-width:360px; box-shadow:0 20px 60px rgba(0,0,0,0.35); }
  .mark{ width:44px; height:44px; border-radius:9px; background:var(--accent); display:flex; align-items:center; justify-content:center;
    font-weight:800; color:#fff; font-size:18px; margin-bottom:14px; }
  h1{ font-size:20px; color:var(--dark); margin:0 0 4px; font-weight:800; }
  p.sub{ color:#64748b; font-size:13px; margin:0 0 22px; }
  label{ font-size:11.5px; text-transform:uppercase; letter-spacing:.03em; color:#64748b; font-weight:700; }
  input{ width:100%; padding:11px 12px; margin-top:6px; border:1px solid var(--border); border-radius:6px; font-size:14px; font-family:'Inter',sans-serif; }
  input:focus{ outline:2px solid var(--accent); outline-offset:1px; }
  button{ width:100%; margin-top:18px; padding:11px; border:none; border-radius:6px; background:var(--accent); color:#fff;
    font-weight:700; font-size:14px; cursor:pointer; font-family:'Inter',sans-serif; }
  button:hover{ background:var(--accent-dark); }
  .error{ background:var(--danger-bg); color:var(--danger); padding:10px 12px; border-radius:6px; font-size:13px; margin-bottom:14px; }
</style>
</head>
<body>
  <form class="box" method="POST">
    <div class="mark"><?= htmlspecialchars(mb_substr(APP_NAME, 0, 2)) ?></div>
    <h1><?= htmlspecialchars(APP_NAME) ?></h1>
    <p class="sub">Control financiero — acceso del equipo</p>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <label>Contraseña</label>
    <input type="password" name="password" autofocus required>
    <button type="submit">Entrar</button>
  </form>
</body>
</html>
