<?php
/**
 * Main landing template for the Lucmatek WordPress theme.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lucmatek | Rendimiento IT en Quito</title>
  <meta name="description" content="Restauracion de rendimiento IT en Quito: mantenimiento termico, auditoria de discos, soporte corporativo VIP, factura SRI y modernizacion web/SEO.">
  <meta name="keywords" content="thermal throttling Quito, mantenimiento termico PC Quito, soporte tecnico empresas Quito, cambio pasta termica Quito, mantenimiento corporativo computadoras Quito, optimizacion PC gamer Quito">
  <meta name="robots" content="index,follow">
  <link rel="canonical" href="https://lucmatek.com/">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Lucmatek | Rendimiento IT corporativo en Quito">
  <meta property="og:description" content="Restauracion de rendimiento, prevencion de fallos criticos y modernizacion web/SEO para empresas en Quito.">
  <meta property="og:url" content="https://lucmatek.com/">
  <meta property="og:image" content="<?php echo esc_url(get_template_directory_uri()); ?>/assets/lucmatek-workstation.png">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#08131f">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "Lucmatek",
    "url": "https://lucmatek.com/",
    "logo": "<?php echo esc_url(get_template_directory_uri()); ?>/assets/sublogo.png",
    "image": "<?php echo esc_url(get_template_directory_uri()); ?>/assets/lucmatek-workstation.png",
    "description": "Restauracion de rendimiento IT, mantenimiento termico, soporte tecnico corporativo y modernizacion web/SEO en Quito.",
    "telephone": "+593984905420",
    "email": "contacto@lucmatek.com",
    "priceRange": "$25-$45+",
    "areaServed": {
      "@type": "City",
      "name": "Quito"
    },
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Quito",
      "addressRegion": "Pichincha",
      "addressCountry": "EC"
    },
    "contactPoint": [
      {
        "@type": "ContactPoint",
        "telephone": "+593984905420",
        "contactType": "customer service",
        "areaServed": "EC",
        "availableLanguage": "es"
      }
    ],
    "hasOfferCatalog": {
      "@type": "OfferCatalog",
      "name": "Servicios Lucmatek",
      "itemListElement": [
        {
          "@type": "Offer",
          "name": "Plan Hogar y Gamer",
          "price": "25",
          "priceCurrency": "USD",
          "description": "Mantenimiento termico estandar en taller para laptops, PCs y equipos gamer."
        },
        {
          "@type": "Offer",
          "name": "Plan Corporativo VIP",
          "price": "45",
          "priceCurrency": "USD",
          "description": "Intervencion en sitio desde 45 dolares por equipo, con NDA, factura SRI, auditoria de discos e informe ejecutivo."
        }
      ]
    }
  }
  </script>

<?php wp_head(); ?>
</head>
<body <?php body_class('lucmatek-landing'); ?>>
<?php wp_body_open(); ?>

  <nav class="site-nav" id="nav">
    <a class="nav-logo" href="#hero" aria-label="Inicio Lucmatek">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-main.png" alt="Lucmatek" decoding="async">
    </a>
    <button class="hamburger" id="ham" aria-label="Abrir menu" aria-controls="navLinks" aria-expanded="false">Menu</button>
    <ul class="nav-links" id="navLinks">
      <li><a href="#planes">Planes</a></li>
      <li><a href="#b2b">Corporativo</a></li>
      <li><a href="#diagnostico">Diagnostico</a></li>
      <li><a href="#web">Web & SEO</a></li>
      <li><a href="#web-builder">Crear web</a></li>
      <li><a href="#b2c">Hogar/Gamer</a></li>
      <li><a href="#proceso-b2b">Proceso</a></li>
      <li><a href="#contacto">Contacto</a></li>
    </ul>
    <?php $lucmatek_languages = lucmatek_language_switcher(); ?>
    <?php if ($lucmatek_languages) : ?>
      <div class="language-switcher" aria-label="Selector de idioma">
        <?php echo wp_kses_post($lucmatek_languages); ?>
      </div>
    <?php endif; ?>
    <a class="nav-cta" href="#contacto">Agendar revision</a>
  </nav>

  <main>
    <section class="hero" id="hero">
      <div class="hero__media" aria-hidden="true">
        <?php $lucmatek_hero_video = lucmatek_hero_video_url(); ?>
        <?php if ($lucmatek_hero_video) : ?>
          <video autoplay muted loop playsinline poster="<?php echo esc_url(get_template_directory_uri()); ?>/assets/lucmatek-workstation.png">
            <source src="<?php echo esc_url($lucmatek_hero_video); ?>" type="video/<?php echo esc_attr(strtolower(pathinfo((string) parse_url($lucmatek_hero_video, PHP_URL_PATH), PATHINFO_EXTENSION))); ?>">
          </video>
        <?php else : ?>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/lucmatek-workstation.png" alt="" fetchpriority="high" decoding="async">
        <?php endif; ?>
      </div>
      <div class="hero__content">
        <p class="eyebrow">Quito, 2.850 m sobre el nivel del mar</p>
        <h1>Restauracion de rendimiento y prevencion de fallos criticos.</h1>
        <p class="hero__lead">
          En altura, el aire refrigera menos. Si sus equipos trabajan calientes, el procesador reduce velocidad,
          aparecen apagados inesperados y los datos del negocio quedan expuestos a fallos evitables.
        </p>
        <div class="hero__actions">
          <a class="button button--primary" href="#contacto">Solicitar auditoria corporativa</a>
          <a class="button button--secondary" href="#planes">Comparar rutas</a>
        </div>
        <div class="hero__trust" aria-label="Garantias principales">
          <span>NDA disponible</span>
          <span>Factura SRI</span>
          <span>Informe tecnico</span>
          <span>Atencion en sitio</span>
        </div>
      </div>
      <aside class="diagnostic-card" aria-label="Ejemplo de diagnostico tecnico">
        <div class="diagnostic-card__header">
          <span>lucmatek diagnostic</span>
          <strong>riesgo termico</strong>
        </div>
        <div class="metric-row">
          <span>Temperatura CPU</span>
          <strong>91 C</strong>
        </div>
        <div class="metric-row">
          <span>Throttling</span>
          <strong>Activo</strong>
        </div>
        <div class="metric-row">
          <span>Salud de disco</span>
          <strong>Auditable</strong>
        </div>
        <div class="impact-box">
          <p>El diagnostico convierte una computadora lenta en una decision de negocio: reparar, modernizar o retirar antes del fallo.</p>
        </div>
      </aside>
    </section>

    <section class="route-strip" aria-label="Sectores atendidos">
      <span>Clinicas odontologicas</span>
      <span>Estudios contables</span>
      <span>Arquitectura y diseno</span>
      <span>Logistica privada</span>
      <span>Hogar y gaming</span>
    </section>

    <section class="section" id="planes">
      <div class="section-head section-head--center">
        <p class="eyebrow">Dos rutas, una sola promesa</p>
        <h2>Elija el nivel de intervencion que corresponde a su riesgo.</h2>
        <p>El precio cambia por confidencialidad, desplazamiento, documentacion y garantia. La calidad tecnica no se negocia.</p>
      </div>
      <div class="plans">
        <article class="plan-card">
          <div class="plan-card__label">Hogar & Gamer</div>
          <div class="plan-card__price">$25 <span>por equipo</span></div>
          <p class="plan-card__fit">Para laptops personales, PCs de estudio, equipos gamer y computadores de uso familiar.</p>
          <ul>
            <li>Limpieza fisica y mantenimiento termico estandar.</li>
            <li>Cambio de pasta termica y revision de ventilacion.</li>
            <li>Diagnostico de hardware y recomendaciones claras.</li>
            <li>Entrega en taller con garantia basica de 30 dias.</li>
          </ul>
          <a class="button button--outline" href="#contacto">Coordinar taller</a>
        </article>
        <article class="plan-card plan-card--featured">
          <div class="plan-card__label">Corporativo VIP</div>
          <div class="plan-card__price">$45+ <span>por equipo</span></div>
          <p class="plan-card__fit">Para oficinas que manejan datos sensibles, jornadas productivas y equipos que no pueden fallar.</p>
          <ul>
            <li>Visita presencial en Quito Norte y zonas corporativas.</li>
            <li>NDA para datos medicos, legales, financieros o internos.</li>
            <li>Pasta termica premium, auditoria de discos y revision BIOS.</li>
            <li>Factura electronica SRI, informe ejecutivo y garantia extendida.</li>
          </ul>
          <a class="button button--primary" href="#contacto">Agendar reunion de 15 minutos</a>
        </article>
      </div>
    </section>

    <section class="section section--dark" id="b2b">
      <div class="split">
        <div>
          <p class="eyebrow">Servicio corporativo</p>
          <h2>Sus computadores no son accesorios: son infraestructura productiva.</h2>
          <p>
            Lucmatek atiende empresas privadas en Quito que necesitan recuperar velocidad sin exponer informacion
            sensible ni detener la operacion diaria.
          </p>
        </div>
        <div class="service-grid">
          <article>
            <span class="service-number">01</span>
            <h3>Auditoria termica</h3>
            <p>Medimos temperatura, ventilacion y perdida de rendimiento para decidir una intervencion proporcional.</p>
          </article>
          <article>
            <span class="service-number">02</span>
            <h3>Prevencion de fallos</h3>
            <p>Revisamos discos, BIOS, RAM y estabilidad para detectar senales antes de un apagado o perdida de datos.</p>
          </article>
          <article>
            <span class="service-number">03</span>
            <h3>Ejecucion documentada</h3>
            <p>Entregamos informe con hallazgos, acciones ejecutadas y recomendaciones para gerencia o administracion.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section proof-section">
      <div class="proof-card">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/servicio-hardware.png" alt="Equipo de alto rendimiento en mantenimiento tecnico" loading="lazy" decoding="async">
        <div>
          <p class="eyebrow">Prueba antes de prometer</p>
          <h2>Medimos el problema antes de vender la solucion.</h2>
          <p>
            El objetivo no es inflar una cotizacion. Es mostrar si el equipo necesita mantenimiento termico,
            upgrade, reinstalacion limpia o retiro preventivo.
          </p>
          <div class="proof-metrics">
            <span>Temperatura</span>
            <span>Disco</span>
            <span>BIOS</span>
            <span>RAM</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section technical-section" id="diagnostico">
      <div class="section-head section-head--center">
        <p class="eyebrow">Detalle tecnico</p>
        <h2>Diagnostico pensado para quien necesita evidencias, no frases bonitas.</h2>
        <p>
          Antes de abrir un equipo o recomendar un upgrade, revisamos indicadores medibles. El objetivo es separar
          polvo, temperatura, disco, firmware y sistema operativo para no confundir sintomas con causas.
        </p>
      </div>
      <div class="technical-grid">
        <article>
          <span>01</span>
          <h3>Linea base termica</h3>
          <p>Registro de temperatura en reposo y carga, comportamiento del ventilador, senales de thermal throttling y margen real antes del limite critico del CPU/GPU.</p>
        </article>
        <article>
          <span>02</span>
          <h3>Flujo de aire y transferencia</h3>
          <p>Revision de polvo, obstrucciones, disipador, pasta termica, pads termicos y contacto fisico entre chip y sistema de refrigeracion.</p>
        </article>
        <article>
          <span>03</span>
          <h3>Salud de almacenamiento</h3>
          <p>Lectura SMART cuando aplica, horas de uso, sectores reasignados, alertas de SSD/HDD y riesgo de perdida de datos antes de intervenir.</p>
        </article>
        <article>
          <span>04</span>
          <h3>Firmware y estabilidad</h3>
          <p>Revision de BIOS/UEFI, perfiles de memoria, errores de arranque, pantallazos, reinicios, drivers criticos y compatibilidad de actualizaciones.</p>
        </article>
        <article>
          <span>05</span>
          <h3>Sistema operativo</h3>
          <p>Procesos de inicio, bloatware, consumo de RAM/CPU, estado de Windows, malware comun, espacio disponible y configuracion basica de rendimiento.</p>
        </article>
        <article>
          <span>06</span>
          <h3>Entrega documentada</h3>
          <p>Resumen de hallazgos, acciones realizadas, piezas sugeridas, prioridad de riesgo y recomendaciones para decidir si mantener, ampliar o reemplazar.</p>
        </article>
      </div>
      <div class="technical-deep">
        <div class="technical-deep__intro">
          <p class="eyebrow">Mantenimiento avanzado</p>
          <h3>Que revisamos cuando el equipo ya no puede fallar.</h3>
          <p>
            En equipos corporativos y estaciones de trabajo no basta con "limpiar el polvo". Revisamos el sistema
            completo de disipacion, energia, almacenamiento y estabilidad para sostener rendimiento bajo carga real.
          </p>
        </div>
        <div class="spec-table" role="table" aria-label="Detalle tecnico de mantenimiento">
          <div role="row">
            <strong role="cell">CPU / GPU</strong>
            <span role="cell">Temperaturas idle/load, frecuencia sostenida, throttling, consumo aproximado y margen termico.</span>
          </div>
          <div role="row">
            <strong role="cell">Refrigeracion</strong>
            <span role="cell">Ventiladores, ductos, disipadores, obstrucciones, presion de montaje y ruido anormal.</span>
          </div>
          <div role="row">
            <strong role="cell">Interfaz termica</strong>
            <span role="cell">Pasta termica, pads en VRAM/VRM cuando aplica, contacto del heatsink y transferencia de calor.</span>
          </div>
          <div role="row">
            <strong role="cell">Almacenamiento</strong>
            <span role="cell">SMART, salud de SSD/HDD, espacio libre, temperatura del disco, sintomas de degradacion y prioridad de backup.</span>
          </div>
          <div role="row">
            <strong role="cell">Placa / BIOS</strong>
            <span role="cell">Version UEFI, configuracion RAM, perfiles XMP/EXPO si aplica, boot, estabilidad y compatibilidad.</span>
          </div>
          <div role="row">
            <strong role="cell">Sistema</strong>
            <span role="cell">Inicio de Windows, servicios pesados, drivers, malware comun, actualizaciones y consumo de recursos.</span>
          </div>
          <div role="row">
            <strong role="cell">Prueba final</strong>
            <span role="cell">Validacion posterior, comparativa antes/despues, recomendaciones y siguiente accion sugerida.</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="web">
      <div class="modernization">
        <div class="modernization__copy">
          <p class="eyebrow">Paquete de Modernizacion Total</p>
          <h2>Hardware rapido, presencia digital que tambien convierte.</h2>
          <p>
            Para empresas que tienen equipos lentos y una web que no transmite confianza, Lucmatek une intervencion
            fisica, optimizacion web y SEO local en una sola ruta de mejora.
          </p>
          <ul class="check-list">
            <li>Diagnostico de computadores criticos.</li>
            <li>Sitio web profesional o mejora del sitio actual.</li>
            <li>SEO tecnico, Google Business Profile y velocidad.</li>
            <li>Correo corporativo y acompanamiento inicial.</li>
          </ul>
          <a class="button button--primary" href="#contacto">Cotizar modernizacion</a>
        </div>
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/servicio-web-seo.png" alt="Servicio web y SEO de Lucmatek" loading="lazy" decoding="async">
      </div>
      <div class="web-lab">
        <div class="section-head section-head--center">
          <p class="eyebrow">Web, performance y SEO tecnico</p>
          <h2>Una web profesional tambien se audita como infraestructura.</h2>
          <p>
            El sitio no se entrega solo porque "se ve bonito". Se revisa velocidad, rastreo, estructura semantica,
            seguridad basica, SEO local y conversion para que Google y el cliente entiendan el negocio.
          </p>
        </div>
        <div class="web-tech-grid">
          <article>
            <h3>Arquitectura y contenido</h3>
            <ul>
              <li>Mapa de secciones orientado a conversion.</li>
              <li>Jerarquia H1/H2/H3 limpia y legible.</li>
              <li>Copy por servicio, zona, dolor y llamada a accion.</li>
              <li>Landing enfocada en WhatsApp, llamada o formulario.</li>
            </ul>
          </article>
          <article>
            <h3>Performance</h3>
            <ul>
              <li>Imagenes comprimidas y tamanos responsivos.</li>
              <li>CSS/JS liviano, sin dependencias innecesarias.</li>
              <li>Revision de Core Web Vitals: LCP, INP y CLS.</li>
              <li>Objetivo tecnico: carga rapida en movil y escritorio.</li>
            </ul>
          </article>
          <article>
            <h3>SEO tecnico</h3>
            <ul>
              <li>Title, meta description y Open Graph por pagina.</li>
              <li>Schema LocalBusiness/Service cuando aplica.</li>
              <li>Canonical, sitemap, robots y estructura indexable.</li>
              <li>URLs limpias, textos alternativos y enlazado interno.</li>
            </ul>
          </article>
          <article>
            <h3>SEO local Quito</h3>
            <ul>
              <li>Keywords por zona: Quito, Inaquito, La Carolina.</li>
              <li>Google Business Profile orientado a conversion.</li>
              <li>Servicios descritos por intencion de busqueda real.</li>
              <li>Consistencia NAP: nombre, telefono, correo y ciudad.</li>
            </ul>
          </article>
          <article>
            <h3>Seguridad y confianza</h3>
            <ul>
              <li>HTTPS, formularios claros y reduccion de friccion.</li>
              <li>Correos corporativos y dominio correctamente presentado.</li>
              <li>Textos legales basicos segun alcance del proyecto.</li>
              <li>Evitar plugins pesados o inseguros cuando no aportan.</li>
            </ul>
          </article>
          <article>
            <h3>Entrega medible</h3>
            <ul>
              <li>Checklist tecnico previo a publicacion.</li>
              <li>Capturas o reporte de pruebas principales.</li>
              <li>Recomendaciones de mantenimiento mensual.</li>
              <li>Prioridades futuras para SEO, contenido y automatizacion.</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section class="section web-builder-section" id="web-builder">
      <div class="web-service-shell">
        <div class="section-head web-service-head">
          <p class="eyebrow">Creacion de webs</p>
          <h2>Paginas web profesionales para vender, posicionar y generar confianza.</h2>
          <p>
            No usamos plantillas genericas como entrega final. Primero entendemos el negocio, ordenamos la oferta,
            definimos la ruta de conversion y construimos una web clara para clientes reales.
          </p>
        </div>

        <div class="web-service-content">
          <aside class="web-service-intro">
            <p class="eyebrow">Alcance base</p>
            <h3>Web operativa, medible y lista para campanas locales.</h3>
            <p>
              Ideal para empresas que necesitan verse confiables antes de enviar propuestas, activar WhatsApp,
              captar solicitudes y aparecer mejor en busquedas de Quito.
            </p>
            <ul>
              <li>Arquitectura de secciones segun servicio, zona y tipo de cliente.</li>
              <li>Formulario conectado, WhatsApp visible y llamadas a la accion medibles.</li>
              <li>Base tecnica para rendimiento, SEO local, seguridad y mantenimiento.</li>
            </ul>
          </aside>

          <div class="web-service-grid">
            <article class="web-service-card">
              <span>01</span>
              <h3>Web corporativa o landing</h3>
              <p>Diseno responsive, estructura comercial, secciones de confianza, pruebas sociales y rutas claras hacia contacto.</p>
            </article>
            <article class="web-service-card">
              <span>02</span>
              <h3>SEO tecnico inicial</h3>
              <p>Titles, metadescripciones, jerarquia H1-H3, URLs limpias, sitemap, indexacion y marcado local cuando aplica.</p>
            </article>
            <article class="web-service-card">
              <span>03</span>
              <h3>Performance y estabilidad</h3>
              <p>Imagenes optimizadas, CSS liviano, revision responsive, cache compatible y control de cambios para evitar fallos.</p>
            </article>
            <article class="web-service-card">
              <span>04</span>
              <h3>Entrega lista para operar</h3>
              <p>Formulario probado, enlaces verificados, analitica opcional y recomendaciones para publicar contenido sin romper la web.</p>
            </article>
          </div>
        </div>

        <div class="web-service-cta">
          <div>
            <p class="eyebrow">Cotizacion con alcance real</p>
            <h3>Cuentanos que web necesitas y la convertimos en una propuesta tecnica.</h3>
            <p>Definimos contenido, funcionalidades, tiempos, prioridades de publicacion y mantenimiento posterior.</p>
          </div>
          <div class="web-service-actions">
            <a class="button button--primary" href="#contacto">Solicitar cotizacion web</a>
            <a class="button button--outline" href="https://wa.me/593984905420?text=Hola%20Lucmatek%2C%20quiero%20cotizar%20una%20pagina%20web" target="_blank" rel="noopener">WhatsApp directo</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="b2c">
      <div class="section-head">
        <p class="eyebrow">Ruta taller</p>
        <h2>Para hogar, estudiantes y gamers que quieren recuperar rendimiento sin vueltas.</h2>
        <p>El cliente lleva el equipo al taller, aprobamos el alcance antes de intervenir y entregamos pruebas de funcionamiento.</p>
      </div>
      <div class="cards-three">
        <article>
          <h3>Gaming</h3>
          <p>Limpieza, pasta termica, revision de GPU, drivers, estabilidad y recomendaciones de refrigeracion.</p>
        </article>
        <article>
          <h3>Laptops lentas</h3>
          <p>Diagnostico, SSD/RAM si aplica, sistema limpio y mantenimiento preventivo para estudio o trabajo.</p>
        </article>
        <article>
          <h3>Reparacion</h3>
          <p>Revision de encendido, pantallas, fuentes, almacenamiento, virus y fallos comunes de Windows.</p>
        </article>
      </div>
    </section>

    <section class="section section--soft" id="proceso">
      <div class="section-head section-head--center">
        <p class="eyebrow">Proceso comercial</p>
        <h2>Un flujo claro para cada tipo de cliente.</h2>
      </div>
      <div class="process-grid">
        <article class="process-card" id="proceso-b2b">
          <h3>Corporativo B2B</h3>
          <ol>
            <li>Contacto inicial por WhatsApp, correo o referencia.</li>
            <li>Reunion exploratoria de 15 minutos sin compromiso.</li>
            <li>Revision rapida en sitio y propuesta por lote de equipos.</li>
            <li>Intervencion documentada con NDA, informe y factura SRI.</li>
          </ol>
        </article>
        <article class="process-card" id="proceso-b2c">
          <h3>Taller B2C</h3>
          <ol>
            <li>Mensaje por WhatsApp con sintomas del equipo.</li>
            <li>Recepcion del equipo en taller y diagnostico inicial.</li>
            <li>Aprobacion del costo antes de intervenir.</li>
            <li>Entrega con pruebas, recomendaciones y garantia basica.</li>
          </ol>
        </article>
      </div>
    </section>

    <section class="section section--dark" id="garantias">
      <div class="section-head section-head--center">
        <p class="eyebrow">Confianza operativa</p>
        <h2>La diferencia esta en como se protege al cliente.</h2>
      </div>
      <div class="trust-grid">
        <article>
          <h3>Confidencialidad</h3>
          <p>NDA disponible para informacion medica, legal, financiera o administrativa.</p>
        </article>
        <article>
          <h3>Formalidad</h3>
          <p>Factura electronica SRI y alcance documentado para compras internas.</p>
        </article>
        <article>
          <h3>Prevencion</h3>
          <p>Discos, temperaturas, BIOS y estabilidad revisados antes de que el fallo sea urgente.</p>
        </article>
        <article>
          <h3>Seguimiento</h3>
          <p>Garantia segun ruta, recomendaciones y contacto directo con el tecnico responsable.</p>
        </article>
      </div>
    </section>

    <section class="section contact-section" id="contacto">
      <div class="contact-layout">
        <div>
          <p class="eyebrow">Contacto</p>
          <h2>Solicite una revision inicial.</h2>
          <p>
            Para empresas, el primer objetivo es agendar una reunion exploratoria de 15 minutos. Para hogar/gamer,
            coordinamos recepcion del equipo en taller.
          </p>
          <div class="contact-list">
            <a href="tel:+593984905420">+593 98 490 5420</a>
            <a href="https://wa.me/593984905420" target="_blank" rel="noopener">WhatsApp directo</a>
            <a href="mailto:contacto@lucmatek.com">contacto@lucmatek.com</a>
          </div>
        </div>
        <form class="contact-form" id="contactForm">
          <h3>Enviar solicitud</h3>
          <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('lucmatek_contact')); ?>">
          <label class="form-hp" aria-hidden="true">
            Website
            <input name="website" type="text" tabindex="-1" autocomplete="off">
          </label>
          <label>
            Nombre
            <input name="nombre" type="text" placeholder="Su nombre" required>
          </label>
          <label>
            Empresa o equipo
            <input name="empresa" type="text" placeholder="Ej: Clinica / Laptop HP / PC gamer">
          </label>
          <label>
            Tipo de servicio
            <select name="servicio" required>
              <option value="">Seleccione una ruta</option>
              <option>Corporativo VIP en sitio</option>
              <option>Hogar o gamer en taller</option>
              <option>Modernizacion Total: hardware + web/SEO</option>
            </select>
          </label>
          <label>
            Telefono o WhatsApp
            <input name="telefono" type="tel" placeholder="+593 99 999 9999">
          </label>
          <label>
            Email
            <input name="email" type="email" placeholder="correo@empresa.com" required>
          </label>
          <label>
            Mensaje
            <textarea name="mensaje" rows="4" placeholder="Cuente que esta pasando o cuantos equipos necesita revisar." required></textarea>
          </label>
          <button class="button button--primary" type="submit">Registrar solicitud</button>
          <p class="form-status" id="formStatus" aria-live="polite"></p>
        </form>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/sublogo.png" alt="Lucmatek" class="footer-sublogo" loading="lazy" decoding="async">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-main.png" alt="Lucmatek" class="footer-logo" loading="lazy" decoding="async">
        </div>
        <p>Restauracion de rendimiento IT, mantenimiento termico y modernizacion digital para Quito.</p>
      </div>
      <div>
        <h4>Rutas</h4>
        <a href="#planes">Planes</a>
        <a href="#b2b">Corporativo VIP</a>
        <a href="#b2c">Hogar & Gamer</a>
      </div>
      <div>
        <h4>Empresa</h4>
        <a href="#web">Modernizacion Total</a>
        <a href="#diagnostico">Diagnostico tecnico</a>
        <a href="#garantias">Garantias</a>
        <a href="#proceso-b2b">Proceso B2B</a>
      </div>
      <div>
        <h4>Contacto</h4>
        <a href="tel:+593984905420">+593 98 490 5420</a>
        <a href="mailto:contacto@lucmatek.com">contacto@lucmatek.com</a>
        <a href="https://wa.me/593984905420" target="_blank" rel="noopener">WhatsApp</a>
        <?php $lucmatek_os_url = lucmatek_os_app_url(); ?>
        <?php if ($lucmatek_os_url) : ?>
          <a href="<?php echo esc_url($lucmatek_os_url); ?>" target="_blank" rel="noopener">Acceso LucmatekOS</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-bottom__brand">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/sublogo.png" alt="" class="footer-bottom__icon" loading="lazy" decoding="async">
        <span>&copy; 2026 Lucmatek. Quito, Ecuador.</span>
      </div>
      <span>Correo publico: contacto@lucmatek.com</span>
    </div>
  </footer>

  <a class="floating-whatsapp" href="https://wa.me/593984905420" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35ZM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.87 9.88ZM20.46 3.49A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.31-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.49-8.42Z"/>
    </svg>
  </a>

  <script>
    const nav = document.getElementById("nav");
    const ham = document.getElementById("ham");
    const navLinks = document.getElementById("navLinks");
    const form = document.getElementById("contactForm");
    const formStatus = document.getElementById("formStatus");

    ham.addEventListener("click", () => {
      const open = navLinks.classList.toggle("is-open");
      ham.setAttribute("aria-expanded", String(open));
      ham.setAttribute("aria-label", open ? "Cerrar menu" : "Abrir menu");
      ham.textContent = open ? "Cerrar" : "Menu";
    });

    window.addEventListener("scroll", () => {
      nav.classList.toggle("is-scrolled", window.scrollY > 20);
    });

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
      link.addEventListener("click", (event) => {
        const target = document.querySelector(link.getAttribute("href"));
        if (!target) return;
        event.preventDefault();
        navLinks.classList.remove("is-open");
        ham.setAttribute("aria-expanded", "false");
        ham.setAttribute("aria-label", "Abrir menu");
        ham.textContent = "Menu";
        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
      });
    });

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape") return;
      navLinks.classList.remove("is-open");
      ham.setAttribute("aria-expanded", "false");
      ham.setAttribute("aria-label", "Abrir menu");
      ham.textContent = "Menu";
    });


    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      const data = new FormData(form);
      const payload = {
        name: data.get("nombre") || "",
        company: data.get("empresa") || "",
        service: data.get("servicio") || "",
        phone: data.get("telefono") || "",
        email: data.get("email") || "",
        message: data.get("mensaje") || "",
        nonce: data.get("nonce") || "",
        website: data.get("website") || ""
      };
      const endpoint = window.LUCMATEK_CONTACT_ENDPOINT ||
        "<?php echo esc_url(admin_url('admin-ajax.php?action=lucmatek_contact')); ?>";
      const button = form.querySelector("button[type='submit']");
      button.disabled = true;
      formStatus.textContent = "Enviando solicitud...";
      try {
        const response = await fetch(endpoint, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload)
        });
        const result = await response.json().catch(() => ({}));
        const ok = result.ok || result.success;
        const message = result.message || (result.data && result.data.message);
        if (!response.ok || !ok) throw new Error(message || "No se pudo registrar la solicitud.");
        form.reset();
        formStatus.textContent = message || "Solicitud registrada. Te contactaremos pronto.";
      } catch (error) {
        formStatus.textContent = `${error.message} Tambien puedes escribir por WhatsApp directo.`;
      } finally {
        button.disabled = false;
      }
    });
  </script>

<?php wp_footer(); ?>
</body>
</html>
