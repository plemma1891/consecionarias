<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/auth.php';
if (admin_user()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $st = db()->prepare('SELECT * FROM administradores WHERE email=? AND activo=1 LIMIT 1');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $u['id'], 'nombre' => $u['nombre'], 'email' => $u['email']];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Credenciales inválidas.';
}
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<title>Admin | Drive Motors</title>
</head>
<body class="login-page">
  <div class="speedlines"><i></i><i></i><i></i></div>
  <div class="login-card reveal is-visible">
    <div class="brand">
      <span class="brand-mark">DM</span>
      <span><strong>DRIVE MOTORS</strong><small>Panel administrativo</small></span>
    </div>
    <h1>Ingresar</h1>
    <p class="muted">Accedé para gestionar stock, precios, fotos y consultas.</p>
    <?php if ($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?>
    <form class="mobile-stack" method="post">
      <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
      <label class="fl-field">
        <svg class="fl-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>
        <input type="email" name="email" required placeholder=" "><span>Email</span>
      </label>
      <label class="fl-field">
        <svg class="fl-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <input type="password" name="password" required placeholder=" "><span>Contraseña</span>
      </label>
      <button class="btn btn-accent btn-block" type="submit">INGRESAR</button>
    </form>
    <p class="fl-note">Acceso exclusivo para el equipo de Drive Motors.</p>
  </div>
</body>
</html>
