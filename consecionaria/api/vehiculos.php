<?php
require_once __DIR__.'/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = db();
$where = ['1=1'];
$params = [];

foreach (['marca', 'modelo', 'combustible', 'transmision', 'tipo', 'estado'] as $campo) {
    if (!empty($_GET[$campo])) {
        $where[] = $campo === 'tipo' ? 'tipo=?' : $campo.'=?';
        $params[] = trim($_GET[$campo]);
    }
}
foreach (['precio_min' => 'precio>=?', 'precio_max' => 'precio<=?', 'anio_min' => 'anio>=?', 'anio_max' => 'anio<=?', 'km_max' => 'kilometros<=?'] as $campo => $cond) {
    if (($_GET[$campo] ?? '') !== '') {
        $where[] = $cond;
        $params[] = (int)$_GET[$campo];
    }
}
if (empty($_GET['estado'])) $where[] = "estado<>'VENDIDO'";

$sql = 'SELECT id,marca,modelo,version,anio,kilometros,combustible,transmision,precio,moneda,estado,slug,destacado FROM vehiculos WHERE '.implode(' AND ', $where).' ORDER BY destacado DESC, id DESC LIMIT 60';
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$imgSt = $pdo->prepare('SELECT ruta FROM vehiculo_imagenes WHERE vehiculo_id=? ORDER BY es_principal DESC, id ASC LIMIT 1');
foreach ($rows as &$row) {
    $imgSt->execute([$row['id']]);
    $row['imagen'] = $imgSt->fetchColumn() ?: null;
    $row['url'] = 'vehiculos/'.$row['slug'];
}
unset($row);

echo json_encode(['total' => count($rows), 'vehiculos' => $rows], JSON_UNESCAPED_UNICODE);
