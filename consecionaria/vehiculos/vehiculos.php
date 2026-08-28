<?php
require_once __DIR__.'/../includes/functions.php';
$pageTitle = 'Vehículos | '.(settings()['nombre'] ?? 'Drive Motors');
$where = ['1=1']; $params = [];
foreach (['marca','modelo','combustible','transmision','tipo','estado'] as $k) {
    if (!empty($_GET[$k])) { $where[] = $k === 'tipo' ? 'tipo=?' : $k.'=?'; $params[] = trim($_GET[$k]); }
}
foreach (['precio_min'=>'precio>=?','precio_max'=>'precio<=?','anio_min'=>'anio>=?','anio_max'=>'anio<=?','km_max'=>'kilometros<=?'] as $k=>$cond) {
    if (($_GET[$k] ?? '') !== '') { $where[] = $cond; $params[] = (int)$_GET[$k]; }
}
if (empty($_GET['estado'])) $where[] = "estado<>'VENDIDO'";
$sql = 'SELECT * FROM vehiculos WHERE '.implode(' AND ', $where).' ORDER BY destacado DESC, id DESC';
$st = db()->prepare($sql); $st->execute($params); $rows = $st->fetchAll();
$brands = db()->query('SELECT DISTINCT marca FROM vehiculos ORDER BY marca')->fetchAll(PDO::FETCH_COLUMN);
include __DIR__.'/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="eyebrow">CATÁLOGO</span><h1>Vehículos</h1><p class="muted">Encontrá el modelo que mejor se adapta a vos. <?=count($rows)?> unidades encontradas.</p></div>
    </div>

    <form class="search-box reveal" method="get">
      <div class="filters">
        <div class="field">
          <label>Marca</label>
          <select name="marca">
            <option value="">Todas</option>
            <?php foreach ($brands as $b): ?><option <?=($_GET['marca'] ?? '') === $b ? 'selected' : ''?>><?=e($b)?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label>Modelo</label><input name="modelo" value="<?=e($_GET['modelo'] ?? '')?>" placeholder="Ej: Corolla"></div>
        <div class="field"><label>Precio mín. (USD)</label><input type="number" name="precio_min" value="<?=e($_GET['precio_min'] ?? '')?>"></div>
        <div class="field"><label>Precio máx. (USD)</label><input type="number" name="precio_max" value="<?=e($_GET['precio_max'] ?? '')?>"></div>
        <div class="field"><label>Año mín.</label><input type="number" name="anio_min" value="<?=e($_GET['anio_min'] ?? '')?>"></div>
        <div class="field"><label>Año máx.</label><input type="number" name="anio_max" value="<?=e($_GET['anio_max'] ?? '')?>"></div>
        <div class="field"><label>Km máx.</label><input type="number" name="km_max" value="<?=e($_GET['km_max'] ?? '')?>"></div>
        <div class="field">
          <label>Combustible</label>
          <select name="combustible">
            <option value="">Todos</option>
            <?php foreach (['Nafta','Diesel','Híbrido','Eléctrico'] as $c): ?><option <?=($_GET['combustible'] ?? '') === $c ? 'selected' : ''?>><?=e($c)?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Transmisión</label>
          <select name="transmision">
            <option value="">Todas</option>
            <?php foreach (['Manual','Automática'] as $t): ?><option <?=($_GET['transmision'] ?? '') === $t ? 'selected' : ''?>><?=e($t)?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Tipo</label>
          <select name="tipo">
            <option value="">Todos</option>
            <option value="0-km" <?=($_GET['tipo'] ?? '') === '0-km' ? 'selected' : ''?>>0 KM</option>
            <option value="usado" <?=($_GET['tipo'] ?? '') === 'usado' ? 'selected' : ''?>>Usados</option>
          </select>
        </div>
      </div>
      <div class="filter-actions">
        <a class="btn" href="vehiculos.php">LIMPIAR FILTROS</a>
        <button class="btn btn-accent" type="submit">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm10 2-4.35-4.35"/></svg>
          BUSCAR
        </button>
      </div>
    </form>

    <div style="height:30px"></div>

    <?php if (!$rows): ?>
      <div class="form-card reveal" style="text-align:center">
        <h3>No encontramos vehículos con esos filtros</h3>
        <p class="muted">Probá ampliando el rango de precio o año, o limpiá los filtros para ver todo el stock.</p>
        <a class="btn btn-accent" href="vehiculos.php">VER TODO EL STOCK</a>
      </div>
    <?php else: ?>
    <div class="cards">
      <?php foreach ($rows as $i => $v):
        $img = vehicle_main_image((int)$v['id']);
        $imgUrl = $img ? url('../'.$img) : placeholder_car_image($v['marca'].' '.$v['modelo']);
        $qv = vehicle_quick_json($v, $imgUrl);
        $estadoClass = strtolower($v['estado']);
      ?>
      <article class="car-card reveal" style="--i:<?=$i % 6?>">
        <div class="car-media">
          <a href="<?=e($v['slug'])?>"><img loading="lazy" src="<?=e($imgUrl)?>" alt="<?=e($v['marca'].' '.$v['modelo'])?>"></a>
          <?php if ($v['destacado']): ?><span class="ribbon">DESTACADO</span><?php endif; ?>
          <span class="status-badge <?=e($estadoClass)?>"><?=e($v['estado'])?></span>
          <button class="quick-view-btn" type="button" data-vehicle="<?=$qv?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            VISTA RÁPIDA
          </button>
        </div>
        <div class="car-body">
          <div class="car-meta"><span><?=e($v['marca'])?></span><span><?=e($v['anio'])?></span></div>
          <div class="car-title"><?=e($v['modelo'].' '.$v['version'])?></div>
          <div class="car-meta"><span><?=number_format((int)$v['kilometros'], 0, ',', '.')?> km</span><span><?=e($v['transmision'])?></span></div>
          <div class="price"><?=money((float)$v['precio'], $v['moneda'])?></div>
          <div class="car-foot">
            <a class="btn btn-accent" href="<?=e($v['slug'])?>">VER FICHA</a>
            <a class="btn" target="_blank" rel="noopener" href="<?=e(whatsapp_link('Hola, estoy interesado en el '.$v['marca'].' '.$v['modelo'].' '.$v['version'].' '.$v['anio'].' publicado en Drive Motors. Quisiera recibir más información.'))?>">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.36 5.07L2 22l5.06-1.33A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2Z"/></svg>
            </a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
