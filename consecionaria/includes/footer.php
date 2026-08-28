</main>
<footer class="footer">
  <div class="container footer-grid">
    <div>
      <div class="brand footer-brand">
        <span class="brand-mark">DM</span>
        <span><strong><?=e($s['nombre'] ?? 'DRIVE MOTORS')?></strong><small><?=e($s['eslogan'] ?? 'Encontrá el auto que te mueve.')?></small></span>
      </div>
      <p class="muted">Catálogo, financiación, permutas y asesoramiento personalizado para acompañarte en cada etapa de tu compra.</p>
    </div>
    <div>
      <h4>Navegación</h4>
      <a href="<?=url('index.php')?>">Inicio</a>
      <a href="<?=url('vehiculos/vehiculos.php')?>">Vehículos</a>
      <a href="<?=url('index.php#financiacion')?>">Financiación</a>
      <a href="<?=url('index.php#permutas')?>">Permutas</a>
    </div>
    <div>
      <h4>Contacto</h4>
      <p class="muted"><?=e($s['telefono'] ?? '09 000 000')?></p>
      <p class="muted"><?=e($s['email'] ?? 'ventas@drivemotors.uy')?></p>
      <p class="muted"><?=e($s['direccion'] ?? 'Montevideo, Uruguay')?></p>
      <a target="_blank" rel="noopener" href="<?=e($s['instagram'] ?? '#')?>">Instagram</a>
    </div>
  </div>
  <div class="footer-bottom">© 2026 <?=e($s['nombre'] ?? 'Drive Motors')?>. Todos los derechos reservados.</div>
</footer>

<a class="floating-wa" target="_blank" rel="noopener" href="<?=e(whatsapp_link('Hola, quiero recibir información sobre los vehículos de Drive Motors.'))?>" aria-label="WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.36 5.07L2 22l5.06-1.33A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2Zm0 18c-1.62 0-3.14-.44-4.44-1.2l-.32-.19-3 .79.8-2.93-.2-.3A7.94 7.94 0 0 1 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8Zm4.36-5.86c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28Z"/></svg>
</a>

<!-- Ventana emergente: Vista rápida del vehículo -->
<div class="qv-overlay" id="qvOverlay" aria-hidden="true">
  <div class="qv-modal" role="dialog" aria-modal="true" aria-labelledby="qvTitle">
    <div class="qv-media">
      <img id="qvImage" src="" alt="">
      <span class="qv-badge" id="qvBadge"></span>
      <button class="qv-close" type="button" aria-label="Cerrar">✕</button>
    </div>
    <div class="qv-body">
      <span class="eyebrow" id="qvBrand"></span>
      <h3 id="qvTitle"></h3>
      <div class="qv-price" id="qvPrice"></div>
      <div class="qv-specs" id="qvSpecs"></div>
      <p class="muted" id="qvDesc"></p>
      <div class="qv-equip" id="qvEquip"></div>
      <div class="cta">
        <a class="btn btn-accent" id="qvWhatsapp" target="_blank" rel="noopener">CONSULTAR POR WHATSAPP</a>
        <a class="btn btn-ghost" id="qvLink">VER FICHA COMPLETA</a>
      </div>
    </div>
  </div>
</div>

<script src="<?=url('assets/js/app.js')?>"></script>
</body>
</html>
