<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); if (str_contains($base, '/admin') || str_contains($base, '/vehiculos')) $base = preg_replace('#/(admin|vehiculos)$#','',$base); return ($base ?: '') . '/' . ltrim($path,'/'); }
function base_url(): string { $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'); return ($https?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost').rtrim(dirname(dirname($_SERVER['SCRIPT_NAME']??'')),'/'); }
function csrf_token(): string { if (session_status()!==PHP_SESSION_ACTIVE) session_start(); if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (session_status()!==PHP_SESSION_ACTIVE) session_start(); if(!hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(419); exit('CSRF token inválido.'); } }
function slugify(string $text): string { $text = iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$text) ?: $text; $text = strtolower($text); $text=preg_replace('/[^a-z0-9]+/','-', $text); return trim($text,'-'); }
function settings(): array { static $s; if($s!==null) return $s; $rows=db()->query('SELECT clave,valor FROM configuracion')->fetchAll(); $s=[]; foreach($rows as $r) $s[$r['clave']]=$r['valor']; return $s; }
function whatsapp_link(string $message=''): string { $s=settings(); $n=preg_replace('/[^0-9]/','',$s['whatsapp']??'59890000000'); return 'https://wa.me/'.$n.($message?'?text='.rawurlencode($message):''); }
function money(float $n,string $currency='USD'): string { return ($currency==='USD'?'USD ':'$ ').number_format($n,0,',','.'); }
function upload_images(array $files, int $vehicleId, int $primaryId=0): array {
    $out=[]; $dir=__DIR__.'/../uploads/vehiculos'; if(!is_dir($dir)) mkdir($dir,0775,true);
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $count=is_array($files['name']??null)?count($files['name']):0;
    for($i=0;$i<$count;$i++){
        if(($files['error'][$i]??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK) continue;
        if(($files['size'][$i]??0)>5*1024*1024) continue;
        $finfo=finfo_open(FILEINFO_MIME_TYPE); $mime=finfo_file($finfo,$files['tmp_name'][$i]); finfo_close($finfo);
        if(!isset($allowed[$mime])) continue;
        $name=bin2hex(random_bytes(10)).'.'.$allowed[$mime];
        move_uploaded_file($files['tmp_name'][$i],$dir.'/'.$name);
        $out[]='uploads/vehiculos/'.$name;
    }
    return $out;
}
function get_vehicle_by_slug(string $slug): ?array { $st=db()->prepare('SELECT * FROM vehiculos WHERE slug=? LIMIT 1'); $st->execute([$slug]); return $st->fetch() ?: null; }

/** Recorta un texto a $max caracteres sin depender de la extensión mbstring (no siempre está activa en hosting compartido). */
function text_excerpt(string $text, int $max = 220): string {
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        return mb_strlen($text) > $max ? mb_substr($text, 0, $max).'…' : $text;
    }
    return strlen($text) > $max ? substr($text, 0, $max).'…' : $text;
}

/** Ruta (relativa a /) de la imagen principal de un vehículo, o null si no tiene fotos cargadas. */
function vehicle_main_image(int $vehicleId): ?string {
    $st = db()->prepare('SELECT ruta FROM vehiculo_imagenes WHERE vehiculo_id=? ORDER BY es_principal DESC, id ASC LIMIT 1');
    $st->execute([$vehicleId]);
    $r = $st->fetchColumn();
    return $r ?: null;
}

/** Lista de nombres de equipamiento de un vehículo. */
function vehicle_equipment(int $vehicleId): array {
    $st = db()->prepare('SELECT e.nombre FROM vehiculo_equipamiento ve JOIN equipamiento e ON e.id=ve.equipamiento_id WHERE ve.vehiculo_id=? ORDER BY e.nombre');
    $st->execute([$vehicleId]);
    return array_values($st->fetchAll(PDO::FETCH_COLUMN));
}

/**
 * Genera una imagen de reemplazo (SVG en data-URI) para vehículos sin fotografías cargadas.
 * No depende de servicios externos: funciona igual en local que en InfinityFree.
 */
function placeholder_car_image(string $label): string {
    $label = strtoupper(trim($label));
    $safe  = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500">'
         . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
         . '<stop offset="0" stop-color="#20232b"/><stop offset="1" stop-color="#0a0b0d"/></linearGradient>'
         . '<pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">'
         . '<path d="M40 0H0V40" fill="none" stroke="#ffffff" stroke-opacity="0.05"/></pattern></defs>'
         . '<rect width="800" height="500" fill="url(#g)"/>'
         . '<rect width="800" height="500" fill="url(#grid)"/>'
         . '<g opacity="0.16" fill="none" stroke="#ffffff" stroke-width="9" stroke-linejoin="round" stroke-linecap="round">'
         . '<path d="M115 328 Q150 244 258 236 L332 178 Q398 148 466 164 L556 208 Q636 220 668 276 L686 328 Q696 352 672 356 L118 356 Q104 353 115 328 Z"/>'
         . '<path d="M258 236 L292 178 L400 174 L466 164"/>'
         . '<circle cx="238" cy="356" r="36"/><circle cx="592" cy="356" r="36"/>'
         . '</g>'
         . '<text x="400" y="440" font-family="Oswald, Arial, sans-serif" font-size="26" font-weight="600" letter-spacing="6" fill="#ffffff" fill-opacity="0.5" text-anchor="middle">' . $safe . '</text>'
         . '<text x="400" y="80" font-family="Oswald, Arial, sans-serif" font-size="15" font-weight="600" letter-spacing="5" fill="#c81e3a" fill-opacity="0.85" text-anchor="middle">DRIVE MOTORS · FOTO PRÓXIMAMENTE</text>'
         . '</svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

/** Arma el payload (JSON escapado para atributo HTML) que alimenta la ventana emergente "vista rápida". */
function vehicle_quick_json(array $v, string $imgUrl): string {
    $equip = vehicle_equipment((int)$v['id']);
    $titulo = trim($v['marca'].' '.$v['modelo'].' '.$v['version']);
    $payload = [
        'titulo'       => $titulo,
        'marca'        => $v['marca'],
        'anio'         => $v['anio'],
        'km'           => number_format((int)$v['kilometros'], 0, ',', '.'),
        'combustible'  => $v['combustible'],
        'transmision'  => $v['transmision'],
        'traccion'     => $v['traccion'],
        'carroceria'   => $v['carroceria'],
        'puertas'      => $v['puertas'],
        'pasajeros'    => $v['pasajeros'],
        'color'        => $v['color'],
        'potencia'     => $v['potencia'],
        'precio'       => money((float)$v['precio'], $v['moneda']),
        'estado'       => $v['estado'],
        'destacado'    => (bool)$v['destacado'],
        'imagen'       => $imgUrl,
        'equipamiento' => $equip,
        'descripcion'  => text_excerpt((string)($v['descripcion'] ?? ''), 220),
        'link'         => url('vehiculos/'.$v['slug']),
        'whatsapp'     => whatsapp_link('Hola, estoy interesado en el '.$titulo.' '.$v['anio'].' publicado en Drive Motors. Quisiera recibir más información.'),
    ];
    return htmlspecialchars(json_encode($payload, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
}
