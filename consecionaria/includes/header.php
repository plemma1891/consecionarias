<?php
$s = settings();
$pageTitle = $pageTitle ?? ($s['nombre'] ?? 'Drive Motors');
$description = $description ?? ($s['eslogan'] ?? 'Encontrá el auto que te mueve.');
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($pageTitle)?></title>
<meta name="description" content="<?=e($description)?>">
<meta property="og:title" content="<?=e($pageTitle)?>">
<meta property="og:description" content="<?=e($description)?>">
<meta property="og:type" content="website">
<link rel="canonical" href="<?=e((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/'))?>">
<link rel="icon" href="<?=url('assets/img/favicon.svg')?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=url('assets/css/style.css')?>">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="<?=url('index.php')?>">
      <span class="brand-mark">DM</span>
      <span><strong><?=e($s['nombre'] ?? 'DRIVE MOTORS')?></strong><small><?=e($s['eslogan'] ?? 'Encontrá el auto que te mueve.')?></small></span>
    </a>
    <button class="menu-toggle" aria-label="Abrir menú" aria-expanded="false">☰</button>
    <nav class="nav">
      <a href="<?=url('index.php')?>">INICIO</a>
      <a href="<?=url('vehiculos/vehiculos.php')?>">VEHÍCULOS</a>
      <a href="<?=url('vehiculos/vehiculos.php?tipo=0-km')?>">0 KM</a>
      <a href="<?=url('vehiculos/vehiculos.php?tipo=usado')?>">USADOS</a>
      <a href="<?=url('index.php#financiacion')?>">FINANCIACIÓN</a>
      <a href="<?=url('index.php#permutas')?>">PERMUTAS</a>
      <a href="<?=url('index.php#nosotros')?>">NOSOTROS</a>
      <a href="<?=url('index.php#contacto')?>">CONTACTO</a>
      <a class="nav-admin" href="<?=url('admin/login.php')?>">INGRESAR</a>
    </nav>
    <a class="btn btn-accent nav-whatsapp" target="_blank" rel="noopener" href="<?=e(whatsapp_link('Hola, quiero consultar por un vehículo de Drive Motors.'))?>">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.36 5.07L2 22l5.06-1.33A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2Zm0 18c-1.62 0-3.14-.44-4.44-1.2l-.32-.19-3 .79.8-2.93-.2-.3A7.94 7.94 0 0 1 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8Zm4.36-5.86c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28Z"/></svg>
      WHATSAPP
    </a>
  </div>
</header>
<main>
