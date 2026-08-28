<?php
require_once __DIR__.'/includes/functions.php';

$s = settings();

$pageTitle = ($s['nombre'] ?? 'DRIVE MOTORS').' | Uruguay';
$description = $s['eslogan'] ?? 'Encontrá el auto que te mueve.';

$featured = db()->query("
    SELECT *
    FROM vehiculos
    WHERE estado='DISPONIBLE'
      AND destacado=1
    ORDER BY id DESC
    LIMIT 6
")->fetchAll();

$totalDisponibles = (int)db()->query("
    SELECT COUNT(*)
    FROM vehiculos
    WHERE estado<>'VENDIDO'
")->fetchColumn();

$totalMarcas = (int)db()->query("
    SELECT COUNT(DISTINCT marca)
    FROM vehiculos
")->fetchColumn();

include __DIR__.'/includes/header.php';
?>

<!-- ============================================================
     HERO
============================================================ -->

<section class="hero">

  <div class="speedlines">
    <i></i>
    <i></i>
    <i></i>
  </div>

  <div class="container hero-grid">

    <!-- HERO TEXTO -->
    <div>

      <span class="eyebrow">
        DRIVE MOTORS · AUTOMOTORES
      </span>

      <h1>
        Encontrá tu <em>próximo auto.</em>
      </h1>

      <p>
        <?=e($description)?>
        Vehículos seleccionados, financiación y asesoramiento personalizado
        para que encuentres el auto ideal.
      </p>

      <div class="cta">

        <a
          class="btn btn-accent"
          href="<?=url('vehiculos/vehiculos.php')?>"
        >
          <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm10 2-4.35-4.35"/>
          </svg>

          VER VEHÍCULOS
        </a>

        <a
          class="btn btn-ghost"
          target="_blank"
          rel="noopener"
          href="<?=e(whatsapp_link('Hola, quiero consultar por un vehículo de Drive Motors.'))?>"
        >
          CONSULTAR POR WHATSAPP
        </a>

      </div>

      <div class="trust-strip">

        <div>
          <b><?=$totalDisponibles?>+</b>
          <span>Unidades en stock</span>
        </div>

        <div>
          <b><?=$totalMarcas?></b>
          <span>Marcas disponibles</span>
        </div>

        <div>
          <b>100%</b>
          <span>Financiación a medida</span>
        </div>

      </div>

    </div>


    <!-- HERO IMAGEN -->
    <div class="hero-visual">

      <img
        src="<?=url('includes/image.png')?>"
        alt="Drive Motors"
        class="hero-image"
      >

      <div class="hero-image-overlay"></div>

      <span class="float-badge">
        ✓ Unidades verificadas
      </span>

      <div class="caption">

        <strong>
          Una experiencia pensada para vender.
        </strong>

        <p>
          Catálogo, financiación, permutas y gestión comercial
          en un solo lugar.
        </p>

      </div>

    </div>

  </div>

</section>


<!-- ============================================================
     STOCK DESTACADO
============================================================ -->

<section class="section">

  <div class="container">

    <div class="section-head reveal">

      <div>

        <span class="eyebrow">
          STOCK
        </span>

        <h2>
          Elegidos para vos
        </h2>

      </div>

      <a
        class="btn"
        href="<?=url('vehiculos/vehiculos.php')?>"
      >
        VER TODO
      </a>

    </div>


    <div class="cards">

      <?php foreach ($featured as $i => $v):

        $img = vehicle_main_image((int)$v['id']);

        $imgUrl = $img
          ? url($img)
          : placeholder_car_image($v['marca'].' '.$v['modelo']);

        $qv = vehicle_quick_json($v, $imgUrl);

      ?>

      <article
        class="car-card reveal"
        style="--i:<?=$i?>"
      >

        <div class="car-media">

          <a href="<?=url('vehiculos/'.e($v['slug']))?>">

            <img
              loading="lazy"
              src="<?=e($imgUrl)?>"
              alt="<?=e($v['marca'].' '.$v['modelo'])?>"
            >

          </a>

          <?php if ($v['destacado']): ?>

            <span class="ribbon">
              DESTACADO
            </span>

          <?php endif; ?>

          <span class="status-badge disponible">
            DISPONIBLE
          </span>

          <button
            class="quick-view-btn"
            type="button"
            data-vehicle="<?=$qv?>"
          >

            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              aria-hidden="true"
            >
              <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>

            VISTA RÁPIDA

          </button>

        </div>


        <div class="car-body">

          <div class="car-meta">
            <span><?=e($v['marca'])?></span>
            <span><?=e($v['anio'])?></span>
          </div>

          <div class="car-title">
            <?=e($v['modelo'].' '.$v['version'])?>
          </div>

          <div class="car-meta">
            <span>
              <?=number_format((int)$v['kilometros'], 0, ',', '.')?> km
            </span>

            <span>
              <?=e($v['combustible'])?>
            </span>
          </div>

          <div class="price">
            <?=money((float)$v['precio'], $v['moneda'])?>
          </div>


          <div class="car-foot">

            <a
              class="btn btn-accent"
              href="<?=url('vehiculos/'.e($v['slug']))?>"
            >
              VER FICHA
            </a>

            <a
              class="btn"
              target="_blank"
              rel="noopener"
              href="<?=e(
                $v['whatsapp']
                ?? whatsapp_link(
                  'Hola, estoy interesado en el '.$v['marca'].' '.$v['modelo'].' '.$v['anio'].' publicado en Drive Motors.'
                )
              )?>"
              aria-label="Consultar por WhatsApp"
            >

              <svg
                viewBox="0 0 24 24"
                fill="currentColor"
                aria-hidden="true"
              >
                <path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.36 5.07L2 22l5.06-1.33A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2Z"/>
              </svg>

            </a>

          </div>

        </div>

      </article>

      <?php endforeach; ?>

    </div>

  </div>

</section>


<!-- ============================================================
     FINANCIACIÓN
============================================================ -->

<section
  class="section alt"
  id="financiacion"
>

  <div class="container">

    <div class="section-head reveal">

      <div>

        <span class="eyebrow">
          FINANCIACIÓN
        </span>

        <h2>
          Simulá tu cuota
        </h2>

        <p class="muted">
          Estimación orientativa, en segundos y sin compromiso.
        </p>

      </div>

    </div>


    <div class="simulator reveal">

      <div class="field">

        <label>
          Precio (USD)
        </label>

        <input
          class="field"
          data-finance
          type="number"
          name="precio"
          value="25900"
        >

      </div>


      <div class="field">

        <label>
          Entrega (USD)
        </label>

        <input
          class="field"
          data-finance
          type="number"
          name="entrega"
          value="5000"
        >

      </div>


      <div class="field">

        <label>
          Cantidad de cuotas
        </label>

        <input
          class="field"
          data-finance
          type="number"
          name="cuotas"
          value="48"
        >

      </div>


      <div class="field">

        <label>
          Tasa anual estimada (%)
        </label>

        <input
          class="field"
          data-finance
          type="number"
          step="0.1"
          name="tasa"
          value="12"
        >

      </div>


      <div class="sim-result">

        <div>

          <span>
            Monto financiado
          </span>

          <strong id="montoResultado">
            USD 20.900
          </strong>

        </div>


        <div>

          <span>
            Cuota estimada
          </span>

          <strong id="cuotaResultado">
            —
          </strong>

        </div>

      </div>

    </div>


    <p class="fl-note">
      Simulación estimativa. Sujeta a aprobación crediticia
      y condiciones vigentes.
    </p>

  </div>

</section>


<!-- ============================================================
     PERMUTAS
============================================================ -->

<section
  class="section"
  id="permutas"
>

  <div class="container">

    <div class="section-head reveal">

      <div>

        <span class="eyebrow">
          PERMUTAS
        </span>

        <h2>
          Traé tu auto
        </h2>

        <p class="muted">
          Contanos sobre tu vehículo y te contactamos
          para evaluar una posible permuta.
        </p>

      </div>

    </div>


    <div class="form-card reveal">

      <form
        class="fl-form"
        action="api/tasacion.php"
        method="post"
      >

        <input
          name="csrf"
          type="hidden"
          value="<?=e(csrf_token())?>"
        >


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M20 21a8 8 0 1 0-16 0"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>

          <input
            name="nombre"
            required
            placeholder=" "
          >

          <span>
            Nombre y apellido
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/>
          </svg>

          <input
            name="telefono"
            required
            placeholder=" "
          >

          <span>
            Teléfono / WhatsApp
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M14 16.94V21a1 1 0 0 1-1 1c-8.28 0-15-6.72-15-15a1 1 0 0 1 1-1"/>
          </svg>

          <input
            name="marca"
            placeholder=" "
          >

          <span>
            Marca de tu auto actual
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <rect x="3" y="7" width="18" height="12" rx="2"/>
            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
          </svg>

          <input
            name="modelo"
            placeholder=" "
          >

          <span>
            Modelo
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
          </svg>

          <input
            name="anio"
            type="number"
            placeholder=" "
          >

          <span>
            Año
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>
          </svg>

          <input
            name="kilometros"
            type="number"
            placeholder=" "
          >

          <span>
            Kilómetros
          </span>

        </label>


        <label class="fl-field full">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>
          </svg>

          <textarea
            name="mensaje"
            rows="4"
            placeholder=" "
          ></textarea>

          <span>
            Contanos sobre tu vehículo
          </span>

        </label>


        <button
          class="btn btn-accent full"
          type="submit"
        >
          SOLICITAR TASACIÓN
        </button>

      </form>

    </div>

  </div>

</section>


<!-- ============================================================
     CONTACTO
============================================================ -->

<section
  class="section alt"
  id="contacto"
>

  <div class="container">

    <div class="section-head reveal">

      <div>

        <span class="eyebrow">
          CONTACTO
        </span>

        <h2>
          Hablemos de tu próximo auto
        </h2>

        <p class="muted">
          Escribinos y un asesor te responde a la brevedad.
        </p>

      </div>

    </div>


    <div class="form-card reveal">

      <form
        class="fl-form"
        action="api/contacto.php"
        method="post"
      >

        <input
          name="csrf"
          type="hidden"
          value="<?=e(csrf_token())?>"
        >


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M20 21a8 8 0 1 0-16 0"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>

          <input
            name="nombre"
            required
            placeholder=" "
          >

          <span>
            Nombre y apellido
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/>
          </svg>

          <input
            name="telefono"
            required
            placeholder=" "
          >

          <span>
            Teléfono
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="m22 6-10 7L2 6"/>
          </svg>

          <input
            name="email"
            type="email"
            placeholder=" "
          >

          <span>
            Email
          </span>

        </label>


        <label class="fl-field">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <rect x="3" y="7" width="18" height="12" rx="2"/>
            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
          </svg>

          <input
            name="vehiculo"
            placeholder=" "
          >

          <span>
            Vehículo de interés
          </span>

        </label>


        <label class="fl-field full">

          <svg
            class="fl-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>
          </svg>

          <textarea
            name="mensaje"
            rows="5"
            required
            placeholder=" "
          ></textarea>

          <span>
            Mensaje
          </span>

        </label>


        <button
          class="btn btn-accent full"
          type="submit"
        >
          ENVIAR CONSULTA
        </button>

      </form>

    </div>

  </div>

</section>


<!-- ============================================================
     NOSOTROS
============================================================ -->

<section
  class="section"
  id="nosotros"
>

  <div class="container reveal">

    <span class="eyebrow">
      NOSOTROS
    </span>

    <h2>
      Una concesionaria, un sistema.
    </h2>

    <p
      class="muted"
      style="max-width:780px"
    >
      Encontrá tu próximo vehículo con asesoramiento personalizado,
      stock actualizado, financiación, permutas y atención comercial
      en un solo lugar.
    </p>

  </div>

</section>


<?php include __DIR__.'/includes/footer.php'; ?>