<?php
require_once __DIR__.'/../includes/functions.php';
$slug = $_GET['slug'] ?? '';
if (!$slug) {
    $u = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $parts = explode('/', $u);
    $slug = end($parts);
}
$v = get_vehicle_by_slug($slug);
if (!$v) {
    http_response_code(404);
    include __DIR__.'/../includes/header.php';
    echo '<section class="section"><div class="container"><h1>Vehículo no encontrado</h1><p class="muted">La unidad solicitada no existe o ya no está publicada.</p><a class="btn btn-accent" href="vehiculos.php">VER CATÁLOGO</a></div></section>';
    include __DIR__.'/../includes/footer.php';
    exit;
}
$ims = db()->prepare('SELECT * FROM vehiculo_imagenes WHERE vehiculo_id=? ORDER BY es_principal DESC, id');
$ims->execute([$v['id']]);
$images = $ims->fetchAll();
$equip = vehicle_equipment((int)$v['id']);
$pageTitle = $v['marca'].' '.$v['modelo'].' '.$v['version'].' '.$v['anio'].' | '.(settings()['nombre'] ?? 'Drive Motors');
$description = 'Ficha del '.$v['marca'].' '.$v['modelo'].' '.$v['version'].' '.$v['anio'].' en Drive Motors Uruguay.';
include __DIR__.'/../includes/header.php';

$hasPhotos = count($images) > 0;
$placeholder = placeholder_car_image($v['marca'].' '.$v['modelo']);
$main = $hasPhotos ? url('../'.$images[0]['ruta']) : $placeholder;
$msg = 'Hola, estoy interesado en el '.$v['marca'].' '.$v['modelo'].' '.$v['version'].' '.$v['anio'].' publicado en Drive Motors. Quisiera recibir más información.';

$similar = db()->prepare("SELECT * FROM vehiculos WHERE id<>? AND estado<>'VENDIDO' AND (marca=? OR tipo=?) ORDER BY destacado DESC, id DESC LIMIT 3");
$similar->execute([$v['id'], $v['marca'], $v['tipo']]);
$similares = $similar->fetchAll();
?>
<section class="section" style="padding-bottom:0">
  <div class="container">
    <nav class="breadcrumb reveal">
      <a href="<?=url('index.php')?>">Inicio</a> /
      <a href="vehiculos.php">Vehículos</a> /
      <span><?=e($v['marca'].' '.$v['modelo'])?></span>
    </nav>
    <div class="details">
      <div class="gallery reveal">
        <div class="gallery-main"><img id="mainImage" src="<?=e($main)?>" alt="<?=e($v['marca'].' '.$v['modelo'])?>"></div>
        <?php if ($hasPhotos && count($images) > 1): ?>
        <div class="thumbs">
          <?php foreach ($images as $idx => $im): ?>
          <img class="<?=$idx === 0 ? 'active' : ''?>" src="<?=url('../'.$im['ruta'])?>" data-src="<?=url('../'.$im['ruta'])?>" alt="<?=e($v['modelo'])?>">
          <?php endforeach; ?>
        </div>
        <?php elseif (!$hasPhotos): ?>
        <p class="fl-note">Las fotografías de esta unidad estarán disponibles próximamente. Para recibir más información o coordinar una visita, contactanos.</p>
        <?php endif; ?>
      </div>
      <div class="reveal">
        <span class="eyebrow"><?=e($v['marca'])?></span>
        <h1><?=e($v['modelo'].' '.$v['version'])?></h1>
        <p class="muted"><?=e($v['anio'])?> · <?=number_format((int)$v['kilometros'], 0, ',', '.')?> km · <?=e($v['estado'])?></p>
        <div class="price"><?=money((float)$v['precio'], $v['moneda'])?></div>
        <div class="spec-grid">
          <?php foreach ([
            ['Año', $v['anio']], ['Kilómetros', number_format((int)$v['kilometros'], 0, ',', '.')],
            ['Combustible', $v['combustible']], ['Motor', $v['motor']], ['Transmisión', $v['transmision']],
            ['Tracción', $v['traccion']], ['Carrocería', $v['carroceria']], ['Puertas', $v['puertas']],
            ['Pasajeros', $v['pasajeros']], ['Color', $v['color']], ['Potencia', $v['potencia']],
          ] as $sp): ?>
          <div class="spec"><small><?=e($sp[0])?></small><b><?=e((string)$sp[1])?></b></div>
          <?php endforeach; ?>
        </div>
        <div style="height:16px"></div>
        <div class="cta">
          <a class="btn btn-accent" target="_blank" rel="noopener" href="<?=e(whatsapp_link($msg))?>">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.36 5.07L2 22l5.06-1.33A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2Z"/></svg>
            CONSULTAR POR WHATSAPP
          </a>
          <a class="btn" href="../index.php#financiacion">CONSULTAR FINANCIACIÓN</a>
          <a class="btn" href="../index.php#contacto">AGENDAR VISITA</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <span class="eyebrow reveal">EQUIPAMIENTO</span>
    <h2 class="reveal">Todo lo que suma</h2>
    <div class="equip-grid">
      <?php foreach ($equip as $i => $x): ?>
      <div class="equip reveal" style="--i:<?=$i % 8?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg>
        <?=e($x)?>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="height:35px"></div>
    <h2 class="reveal">Descripción</h2>
    <p class="muted reveal" style="max-width:850px"><?=nl2br(e($v['descripcion']))?></p>
  </div>
</section>

<?php if ($similares): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="eyebrow">TAMBIÉN TE PUEDE INTERESAR</span><h2>Vehículos similares</h2></div>
    </div>
    <div class="similar-strip">
      <?php foreach ($similares as $i => $sv):
        $simg = vehicle_main_image((int)$sv['id']);
        $simgUrl = $simg ? url('../'.$simg) : placeholder_car_image($sv['marca'].' '.$sv['modelo']);
      ?>
      <article class="car-card reveal" style="--i:<?=$i?>">
        <div class="car-media">
          <a href="<?=e($sv['slug'])?>"><img loading="lazy" src="<?=e($simgUrl)?>" alt="<?=e($sv['marca'].' '.$sv['modelo'])?>"></a>
          <span class="status-badge <?=e(strtolower($sv['estado']))?>"><?=e($sv['estado'])?></span>
        </div>
        <div class="car-body">
          <div class="car-meta"><span><?=e($sv['marca'])?></span><span><?=e($sv['anio'])?></span></div>
          <div class="car-title"><?=e($sv['modelo'].' '.$sv['version'])?></div>
          <div class="price"><?=money((float)$sv['precio'], $sv['moneda'])?></div>
          <div class="car-foot"><a class="btn btn-accent" href="<?=e($sv['slug'])?>">VER FICHA</a></div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__.'/../includes/footer.php'; ?>
