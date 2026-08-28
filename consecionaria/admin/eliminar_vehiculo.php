<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
verify_csrf();
$id=(int)($_POST['id']??0);
if($id>0){ db()->prepare('DELETE FROM vehiculos WHERE id=?')->execute([$id]); }
header('Location: vehiculos.php'); exit;
