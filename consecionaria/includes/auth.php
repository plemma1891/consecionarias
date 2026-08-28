<?php
declare(strict_types=1);
if (session_status()!==PHP_SESSION_ACTIVE) session_start();
function admin_user(): ?array { return $_SESSION['admin'] ?? null; }
function require_admin(): void { if(!admin_user()){ header('Location: login.php'); exit; } }
