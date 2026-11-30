<?php
/**
 * Theme setup and assets.
 */

if (!defined('ABSPATH')) {
    exit;
}

function lucmatek_theme_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    load_theme_textdomain('lucmatek', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'lucmatek_theme_setup');

function lucmatek_enqueue_assets() {
    wp_enqueue_style('lucmatek-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));
}
add_action('wp_enqueue_scripts', 'lucmatek_enqueue_assets');

function lucmatek_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = array('href' => 'https://fonts.googleapis.com');
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous');
    }
    return $urls;
}
add_filter('wp_resource_hints', 'lucmatek_resource_hints', 10, 2);

function lucmatek_favicon_url($size = 32) {
    $file = ((int) $size >= 180) ? 'favicon-lucmatek-192.png' : 'favicon-lucmatek-32.png';
    return get_template_directory_uri() . '/assets/' . $file;
}

function lucmatek_favicon_tags() {
	$icon32   = esc_url(lucmatek_favicon_url(32));
	$icon192  = esc_url(lucmatek_favicon_url(192));
	$apple    = esc_url(get_template_directory_uri() . '/assets/apple-touch-icon.png');
	$ico      = esc_url(home_url('/favicon.ico?v=lucmatek-2'));
	echo "\n<link rel=\"icon\" type=\"image/x-icon\" href=\"{$ico}\">\n";
	echo "<link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"{$ico}\">\n";
	echo "<link rel=\"icon\" type=\"image/png\" sizes=\"32x32\" href=\"{$icon32}?v=lucmatek-2\">\n";
	echo "<link rel=\"icon\" type=\"image/png\" sizes=\"192x192\" href=\"{$icon192}?v=lucmatek-2\">\n";
	echo "<link rel=\"apple-touch-icon\" href=\"{$apple}?v=lucmatek-2\">\n";
}
add_action('wp_head', 'lucmatek_favicon_tags', 999);

function lucmatek_site_icon_url($url, $size, $blog_id) {
    return ((int) $size >= 180) ? lucmatek_favicon_url(192) : home_url('/favicon.ico');
}
add_filter('get_site_icon_url', 'lucmatek_site_icon_url', 10, 3);

function lucmatek_get_config($key, $default = '') {
    if (defined($key) && constant($key) !== '') {
        return constant($key);
    }
    $env = getenv($key);
    if ($env !== false && $env !== '') {
        return $env;
    }
    return $default;
}

function lucmatek_setting($theme_mod, $config_key, $default = '') {
    $value = get_theme_mod($theme_mod, '');
    if ($value !== '') {
        return $value;
    }
    return lucmatek_get_config($config_key, $default);
}

function lucmatek_sanitize_ga_id($value) {
    $value = strtoupper(sanitize_text_field($value));
    return preg_match('/^G-[A-Z0-9]{4,}$/', $value) ? $value : '';
}

function lucmatek_sanitize_video_url($value) {
    $value = esc_url_raw($value);
    if ($value === '') {
        return '';
    }
    $path = parse_url($value, PHP_URL_PATH);
    return preg_match('/\.(mp4|webm|ogg)$/i', (string) $path) ? $value : '';
}

function lucmatek_google_analytics_id() {
    return lucmatek_sanitize_ga_id(lucmatek_setting('lucmatek_ga_id', 'LUCMATEK_GA_ID'));
}

function lucmatek_google_site_verification() {
    $code = sanitize_text_field(lucmatek_setting('lucmatek_gsc_verification', 'LUCMATEK_GSC_VERIFICATION'));
    if ($code !== '') {
        echo "\n<meta name=\"google-site-verification\" content=\"" . esc_attr($code) . "\">\n";
    }
}
add_action('wp_head', 'lucmatek_google_site_verification', 5);

function lucmatek_sitemap_link() {
    echo "\n<link rel=\"sitemap\" type=\"application/xml\" href=\"" . esc_url(home_url('/wp-sitemap.xml')) . "\">\n";
}
add_action('wp_head', 'lucmatek_sitemap_link', 6);

function lucmatek_hero_video_url() {
    return lucmatek_sanitize_video_url(lucmatek_setting('lucmatek_hero_video_url', 'LUCMATEK_HERO_VIDEO_URL'));
}

function lucmatek_os_api_base_url() {
    $value = lucmatek_setting('lucmatek_os_api_base', 'LUCMATEKOS_API_BASE', '');
    return untrailingslashit(esc_url_raw($value));
}

function lucmatek_os_app_url() {
    $value = lucmatek_setting('lucmatek_os_app_url', 'LUCMATEKOS_APP_URL', '');
    return esc_url_raw($value);
}

function lucmatek_customize_register($wp_customize) {
    $wp_customize->add_section('lucmatek_integrations', array(
        'title' => __('Integraciones Lucmatek', 'lucmatek'),
        'priority' => 160,
    ));
    $wp_customize->add_setting('lucmatek_ga_id', array(
        'sanitize_callback' => 'lucmatek_sanitize_ga_id',
        'default' => '',
    ));
    $wp_customize->add_control('lucmatek_ga_id', array(
        'label' => __('Google Analytics GA4 ID', 'lucmatek'),
        'section' => 'lucmatek_integrations',
        'type' => 'text',
    ));
    $wp_customize->add_setting('lucmatek_gsc_verification', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));
    $wp_customize->add_control('lucmatek_gsc_verification', array(
        'label' => __('Google Search Console verification', 'lucmatek'),
        'section' => 'lucmatek_integrations',
        'type' => 'text',
    ));
    $wp_customize->add_setting('lucmatek_hero_video_url', array(
        'sanitize_callback' => 'lucmatek_sanitize_video_url',
        'default' => '',
    ));
    $wp_customize->add_control('lucmatek_hero_video_url', array(
        'label' => __('URL del video hero', 'lucmatek'),
        'section' => 'lucmatek_integrations',
        'type' => 'url',
    ));
    $wp_customize->add_setting('lucmatek_os_api_base', array(
        'sanitize_callback' => 'esc_url_raw',
        'default' => '',
    ));
    $wp_customize->add_control('lucmatek_os_api_base', array(
        'label' => __('LucmatekOS API publica', 'lucmatek'),
        'description' => __('Ejemplo: https://lucmatek.com/api/public o https://app.lucmatek.com/api/public', 'lucmatek'),
        'section' => 'lucmatek_integrations',
        'type' => 'url',
    ));
    $wp_customize->add_setting('lucmatek_os_app_url', array(
        'sanitize_callback' => 'esc_url_raw',
        'default' => '',
    ));
    $wp_customize->add_control('lucmatek_os_app_url', array(
        'label' => __('URL de acceso a LucmatekOS', 'lucmatek'),
        'description' => __('Ejemplo: https://lucmatek.com/app o https://app.lucmatek.com/app', 'lucmatek'),
        'section' => 'lucmatek_integrations',
        'type' => 'url',
    ));
}
add_action('customize_register', 'lucmatek_customize_register');

function lucmatek_language_switcher() {
    if (function_exists('pll_the_languages')) {
        return pll_the_languages(array('show_flags' => 0, 'show_names' => 1, 'echo' => 0, 'hide_if_empty' => 0));
    }
    if (function_exists('icl_get_languages')) {
        $languages = icl_get_languages('skip_missing=0');
        if (!empty($languages) && is_array($languages)) {
            $output = '';
            foreach ($languages as $language) {
                $class = !empty($language['active']) ? ' class="is-active"' : '';
                $output .= '<a' . $class . ' href="' . esc_url($language['url']) . '">' . esc_html($language['native_name']) . '</a>';
            }
            return $output;
        }
    }
    return '';
}

function lucmatek_configure_smtp($phpmailer) {
    $host = (string) lucmatek_get_config('LUCMATEK_SMTP_HOST', '');
    $user = (string) lucmatek_get_config('LUCMATEK_SMTP_USER', '');
    $pass = (string) lucmatek_get_config('LUCMATEK_SMTP_PASS', '');
    if ($host === '' || $user === '' || $pass === '') {
        return;
    }

    $port = (int) lucmatek_get_config('LUCMATEK_SMTP_PORT', 587);
    $secure = (string) lucmatek_get_config('LUCMATEK_SMTP_SECURE', 'tls');
    $from = sanitize_email((string) lucmatek_get_config('LUCMATEK_SMTP_FROM', $user));
    $from_name = lucmatek_clean_text_field((string) lucmatek_get_config('LUCMATEK_SMTP_FROM_NAME', 'Lucmatek'), 120);

    $phpmailer->isSMTP();
    $phpmailer->Host = $host;
    $phpmailer->SMTPAuth = true;
    $phpmailer->Port = $port > 0 ? $port : 587;
    $phpmailer->SMTPSecure = $secure;
    $phpmailer->Username = $user;
    $phpmailer->Password = $pass;
    if ($from) {
        $phpmailer->From = $from;
    }
    $phpmailer->FromName = $from_name;
}
add_action('phpmailer_init', 'lucmatek_configure_smtp');

function lucmatek_cookie_notice() {
    $ga_id = lucmatek_google_analytics_id();
    ?>
    <div class="cookie-notice" id="cookieNotice" role="dialog" aria-live="polite" aria-label="Aviso de cookies" hidden>
      <p>Usamos cookies tecnicas y, si aceptas, analitica para mejorar el sitio.</p>
      <div class="cookie-notice__actions">
        <button type="button" class="button button--outline" id="cookieReject">Solo necesarias</button>
        <button type="button" class="button button--primary" id="cookieAccept">Aceptar analitica</button>
      </div>
    </div>
    <script>
      window.LUCMATEK_GA_ID = <?php echo wp_json_encode($ga_id); ?>;
    </script>
    <?php
}
add_action('wp_footer', 'lucmatek_cookie_notice', 5);

function lucmatek_render_analytics_script() {
    $ga_id = lucmatek_google_analytics_id();
    if ($ga_id === '') {
        return;
    }
    ?>
    <script>
      window.lucmatekLoadAnalytics = function() {
        if (!window.LUCMATEK_GA_ID || window.lucmatekAnalyticsLoaded) return;
        window.lucmatekAnalyticsLoaded = true;
        var script = document.createElement("script");
        script.async = true;
        script.src = "https://www.googletagmanager.com/gtag/js?id=" + encodeURIComponent(window.LUCMATEK_GA_ID);
        document.head.appendChild(script);
        window.dataLayer = window.dataLayer || [];
        window.gtag = function(){ window.dataLayer.push(arguments); };
        window.gtag("js", new Date());
        window.gtag("config", window.LUCMATEK_GA_ID, { anonymize_ip: true });
      };
    </script>
    <?php
}
add_action('wp_footer', 'lucmatek_render_analytics_script', 6);

function lucmatek_cookie_script() {
    ?>
    <script>
      (function() {
        var notice = document.getElementById("cookieNotice");
        var accept = document.getElementById("cookieAccept");
        var reject = document.getElementById("cookieReject");
        var choice = localStorage.getItem("lucmatek_cookie_choice");
        if (notice && !choice) notice.hidden = false;
        if (choice === "analytics" && window.lucmatekLoadAnalytics) window.lucmatekLoadAnalytics();
        if (accept) accept.addEventListener("click", function() {
          localStorage.setItem("lucmatek_cookie_choice", "analytics");
          if (notice) notice.hidden = true;
          if (window.lucmatekLoadAnalytics) window.lucmatekLoadAnalytics();
        });
        if (reject) reject.addEventListener("click", function() {
          localStorage.setItem("lucmatek_cookie_choice", "necessary");
          if (notice) notice.hidden = true;
        });
      }());
    </script>
    <?php
}
add_action('wp_footer', 'lucmatek_cookie_script', 7);

function lucmatek_clean_text_field($value, $max_length = 500) {
    $value = is_string($value) ? sanitize_text_field($value) : '';
    return substr($value, 0, $max_length);
}

/**
 * Build the branded HTML email wrapper.
 */
function lucmatek_email_wrap($inner_html, $preview_text = '') {
    $logo_url  = esc_url(get_template_directory_uri() . '/assets/sublogo.png');
    $year      = date('Y');
    $preview   = esc_html($preview_text);

    return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lucmatek</title>
<!--[if mso]><noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript><![endif]-->
<style>
  body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
  table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
  img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
  body { margin: 0; padding: 0; width: 100% !important; background-color: #f0f4f8; }
</style>
</head>
<body style="margin:0;padding:0;background-color:#f0f4f8;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">

<!-- Preview text -->
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all;">{$preview}</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f0f4f8;">
<tr><td align="center" style="padding:32px 16px;">

  <!-- Main card -->
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(7,18,31,0.08);">

    <!-- Header with gradient -->
    <tr>
      <td align="center" style="background:linear-gradient(135deg,#0b1c2d 0%,#10283e 100%);padding:32px 24px 28px;">
        <img src="{$logo_url}" alt="Lucmatek" width="64" height="64" style="display:block;width:64px;height:64px;margin:0 auto 14px;">
        <p style="margin:0;color:#17c7df;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;">Lucmatek &middot; Rendimiento IT</p>
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td style="padding:32px 36px 28px;">
        {$inner_html}
      </td>
    </tr>

    <!-- Divider -->
    <tr>
      <td style="padding:0 36px;">
        <div style="border-top:1px solid #e4ebf2;"></div>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="padding:22px 36px 28px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td style="font-size:12px;color:#8a9bb0;line-height:1.6;">
            <strong style="color:#0b1c2d;">Lucmatek</strong><br>
            Quito, Ecuador<br>
            <a href="tel:+593984905420" style="color:#1b83d8;text-decoration:none;">+593 98 490 5420</a> &nbsp;|&nbsp;
            <a href="mailto:recepcion@lucmatek.com" style="color:#1b83d8;text-decoration:none;">recepcion@lucmatek.com</a>
          </td>
          <td align="right" valign="top" style="font-size:11px;color:#b0bec5;">
            &copy; {$year} Lucmatek
          </td>
        </tr>
        </table>
      </td>
    </tr>

  </table>

</td></tr>
</table>

</body>
</html>
HTML;
}

function lucmatek_os_create_lead($payload) {
    $base_url = lucmatek_os_api_base_url();
    if ($base_url === '') {
        return array('ok' => false, 'configured' => false, 'message' => 'LucmatekOS no configurado.');
    }

    $endpoint = $base_url . '/contact';
    $response = wp_remote_post($endpoint, array(
        'timeout' => 8,
        'redirection' => 2,
        'headers' => array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'Accept' => 'application/json',
        ),
        'body' => wp_json_encode($payload),
    ));

    if (is_wp_error($response)) {
        return array(
            'ok' => false,
            'configured' => true,
            'message' => $response->get_error_message(),
        );
    }

    $status = (int) wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);
    if ($status >= 200 && $status < 300 && is_array($body) && !empty($body['ok'])) {
        return array(
            'ok' => true,
            'configured' => true,
            'message' => $body['message'] ?? 'Solicitud registrada en LucmatekOS.',
        );
    }

    return array(
        'ok' => false,
        'configured' => true,
        'message' => is_array($body) && !empty($body['message']) ? $body['message'] : 'LucmatekOS no acepto la solicitud.',
    );
}

function lucmatek_contact_handler() {
	$raw = file_get_contents('php://input', false, null, 0, 1048576);
	$payload = json_decode($raw, true);
    if (!is_array($payload)) {
        $payload = $_POST;
    }

    if (!wp_verify_nonce($payload['nonce'] ?? '', 'lucmatek_contact')) {
        wp_send_json_error(array('message' => 'La solicitud no paso la verificacion de seguridad. Recarga la pagina e intenta nuevamente.'), 403);
    }
    if (!empty($payload['website'] ?? '')) {
        wp_send_json_error(array('message' => 'Solicitud rechazada.'), 400);
    }
    if (!lucmatek_web_builder_rate_limit('contact', 8, HOUR_IN_SECONDS)) {
        wp_send_json_error(array('message' => 'Has enviado varias solicitudes. Intenta nuevamente en una hora o escribe por WhatsApp.'), 429);
    }

    $name    = lucmatek_clean_text_field($payload['name'] ?? '', 120);
    $company = lucmatek_clean_text_field($payload['company'] ?? '', 160);
    $service = lucmatek_clean_text_field($payload['service'] ?? '', 160);
    $phone   = lucmatek_clean_text_field($payload['phone'] ?? '', 60);
    $email   = sanitize_email($payload['email'] ?? '');
    $message = sanitize_textarea_field($payload['message'] ?? '');

    if (strlen($name) < 2) {
        wp_send_json_error(array('message' => 'Por favor ingresa tu nombre.'), 400);
    }

    if ($email && !is_email($email)) {
        wp_send_json_error(array('message' => 'El correo ingresado no es valido.'), 400);
    }
    if (!$email && strlen($phone) < 7) {
        wp_send_json_error(array('message' => 'Ingresa un email o telefono valido para poder contactarte.'), 400);
    }
    if (strlen($service) < 2) {
        wp_send_json_error(array('message' => 'Selecciona el tipo de servicio.'), 400);
    }
    if (strlen($message) < 8) {
        wp_send_json_error(array('message' => 'Cuéntanos brevemente que necesitas revisar.'), 400);
    }

    $os_result = lucmatek_os_create_lead(array(
        'name' => $name,
        'company' => $company,
        'service' => $service,
        'phone' => $phone,
        'email' => $email,
        'message' => $message,
        'source' => 'wordpress-theme',
    ));

    if (!empty($os_result['ok'])) {
        wp_send_json_success(array(
            'message' => $os_result['message'] ?: 'Solicitud registrada en LucmatekOS. Recibiras una confirmacion si ingresaste email.',
            'system' => 'lucmatekos',
        ));
    }

    $esc_name    = esc_html($name);
    $esc_company = esc_html($company ?: '—');
    $esc_service = esc_html($service ?: '—');
    $esc_phone   = esc_html($phone ?: '—');
    $esc_email   = esc_html($email ?: '—');
    $esc_message = nl2br(esc_html($message ?: '—'));
    $date_str    = wp_date('j M Y, H:i');

    // --- Internal notification email (to recepcion@) ---
    $label_style  = 'display:block;margin:0 0 2px;font-size:11px;font-weight:700;color:#8a9bb0;text-transform:uppercase;letter-spacing:0.06em;';
    $value_style  = 'margin:0 0 16px;font-size:15px;color:#0b1c2d;line-height:1.5;';
    $card_style   = 'background:#f7fafc;border:1px solid #e4ebf2;border-radius:8px;padding:22px 24px;';

    $internal_body = <<<HTML
<h2 style="margin:0 0 6px;font-size:20px;color:#0b1c2d;font-weight:700;">Nuevo contacto recibido</h2>
<p style="margin:0 0 24px;font-size:13px;color:#8a9bb0;">{$date_str} &middot; desde lucmatek.com</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="{$card_style}">
<tr><td>
  <p style="{$label_style}">Nombre</p>
  <p style="{$value_style}">{$esc_name}</p>

  <p style="{$label_style}">Empresa / Equipo</p>
  <p style="{$value_style}">{$esc_company}</p>

  <p style="{$label_style}">Servicio solicitado</p>
  <p style="{$value_style}">{$esc_service}</p>

  <p style="{$label_style}">Telefono / WhatsApp</p>
  <p style="{$value_style}">{$esc_phone}</p>

  <p style="{$label_style}">Email</p>
  <p style="{$value_style}">{$esc_email}</p>

  <p style="{$label_style}">Mensaje</p>
  <p style="margin:0;font-size:15px;color:#0b1c2d;line-height:1.6;">{$esc_message}</p>
</td></tr>
</table>

<p style="margin:20px 0 0;font-size:13px;color:#8a9bb0;">
  Responder directamente a este correo contacta al remitente.
</p>
HTML;

    $to      = 'recepcion@lucmatek.com';
    $subject = 'Nuevo contacto: ' . $name . ' — Lucmatek.com';
    $body    = lucmatek_email_wrap($internal_body, 'Nuevo contacto de ' . $name . ' desde lucmatek.com');

    $headers = array('Content-Type: text/html; charset=UTF-8');
    if ($email) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    $sent = wp_mail($to, $subject, $body, $headers);

    // --- Client confirmation email ---
    if ($email) {
        $client_body = <<<HTML
<h2 style="margin:0 0 6px;font-size:20px;color:#0b1c2d;font-weight:700;">Hola {$esc_name},</h2>
<p style="margin:0 0 24px;font-size:15px;color:#5f7286;line-height:1.6;">
  Recibimos tu solicitud en Lucmatek. Nuestro equipo la revisara y te contactaremos para coordinar la revisión inicial de tu equipo.
</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f0f9ff;border:1px solid #d0e8f7;border-radius:8px;padding:20px 24px;">
<tr><td>
  <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#1b83d8;">Resumen de tu solicitud</p>
  <p style="margin:0;font-size:14px;color:#34495e;line-height:1.7;">
    <strong>Servicio:</strong> {$esc_service}<br>
    <strong>Empresa:</strong> {$esc_company}
  </p>
</td></tr>
</table>

<p style="margin:24px 0 20px;font-size:15px;color:#5f7286;line-height:1.6;">
  Si necesitas contactarnos antes, puedes escribirnos directamente:
</p>

<table role="presentation" cellpadding="0" cellspacing="0" border="0">
<tr>
  <td style="padding-right:10px;">
    <a href="https://wa.me/593984905420" target="_blank" rel="noopener" style="display:inline-block;padding:12px 22px;background:linear-gradient(135deg,#1b83d8,#075fa9);color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;border-radius:8px;">WhatsApp directo</a>
  </td>
  <td>
    <a href="tel:+593984905420" style="display:inline-block;padding:12px 22px;background:#f0f4f8;color:#0b1c2d;font-size:14px;font-weight:700;text-decoration:none;border-radius:8px;border:1px solid #dbe4ee;">+593 98 490 5420</a>
  </td>
</tr>
</table>

<p style="margin:24px 0 0;font-size:13px;color:#8a9bb0;line-height:1.5;">
  Este correo es una confirmacion automatica. No es necesario responder.
</p>
HTML;

        wp_mail(
            $email,
            'Recibimos tu solicitud — Lucmatek',
            lucmatek_email_wrap($client_body, 'Hola ' . $name . ', recibimos tu solicitud en Lucmatek.'),
            array('Content-Type: text/html; charset=UTF-8')
        );
    }

    if (!$sent) {
        wp_send_json_error(array('message' => 'No se pudo enviar el correo desde WordPress. Revisa SMTP o wp_mail.'), 500);
    }

    wp_send_json_success(array('message' => 'Solicitud registrada. Recibiras una confirmacion si ingresaste email.'));
}
add_action('wp_ajax_lucmatek_contact', 'lucmatek_contact_handler');
add_action('wp_ajax_nopriv_lucmatek_contact', 'lucmatek_contact_handler');


function lucmatek_ai_generate_preview($logo_path, $company_name, $page_type, $extra_info = '', $source_url = '') {
	$colors = lucmatek_extract_logo_colors($logo_path);
	$palette = lucmatek_safe_palette($colors[0] ?? '#1b83d8');

	$industry_hint = lucmatek_clean_text_field(
		$extra_info ?: lucmatek_web_builder_fetch_public_context($source_url),
		300
	);

	$company = lucmatek_clean_text_field($company_name, 90);
	$ctx = $industry_hint ? lucmatek_clean_text_field($industry_hint, 180) : '';

	switch ($page_type) {

		case 'ventas':
			$hero_title = $company . ': la solución que tu negocio estaba buscando';
			$hero_lead = ($ctx
				? 'Para negocios como el tuyo — ' . $ctx . ' —' . ' '
				: '') .
				'Descubre por qué clientes de ' . $company . ' obtienen resultados claros antes de comparar precios. Sin sorpresas, sin letra pequeña.';
			$cta = 'Quiero mi propuesta ahora';
			$meta_title = $company . ' | Compra segura y sin riesgo';
			$meta_desc = 'Página de ventas de ' . $company . ': propuesta de valor, garantías y proceso de compra simple.';
			$sections = array(
				array('title' => 'Por qué ' . $company, 'text' => 'Resultados comprobados, transparencia total y un proceso sin fricción.'),
				array('title' => 'Qué obtienes', 'text' => 'Producto o servicio completo, soporte dedicado, garantía de satisfacción.'),
				array('title' => 'Garantía', 'text' => 'Si no cumplimos, te devolvemos tu inversión. Sin preguntas.'),
				array('title' => 'Proceso de compra', 'text' => '1) Eliges tu plan. 2) Confirmas datos. 3) Recibes acceso inmediato.'),
			);
			break;

		case 'portafolio':
			$hero_title = $company . ' | Proyectos que hablan por sí mismos';
			$hero_lead = ($ctx ? $ctx . '. ' : '') . 'Explora nuestro trabajo y descubre cómo ayudamos a cada cliente a superar sus objetivos.';
			$cta = 'Ver proyectos';
			$meta_title = $company . ' | Portafolio';
			$meta_desc = 'Portafolio de ' . $company . ': proyectos, resultados y casos de éxito documentados.';
			$sections = array(
				array('title' => 'Proyectos destacados', 'text' => 'Cada proyecto refleja compromiso, estrategia y ejecución impecable.'),
				array('title' => 'Resultados reales', 'text' => 'Números concretos: conversiones, eficiencia, crecimiento medible.'),
				array('title' => 'Cómo trabajamos', 'text' => 'Diagnóstico, estrategia, ejecución y medición continua.'),
			);
			break;

		case 'blog':
			$hero_title = $company . ' | Artículos, guías y recursos útiles';
			$hero_lead = ($ctx ? $ctx . '. ' : '') . 'Contenido técnico y práctico para tomar mejores decisiones.';
			$cta = 'Explorar artículos';
			$meta_title = $company . ' | Blog';
			$meta_desc = 'Blog de ' . $company . ': artículos, publicaciones y guías más recientes.';
			$sections = array(
				array('title' => 'Artículos recientes', 'text' => 'Análisis, tutoriales y novedades del sector.'),
				array('title' => 'Guías prácticas', 'text' => 'Pasos concretos para resolver problemas comunes.'),
				array('title' => 'Recursos', 'text' => 'Herramientas, plantillas y checklists descargables.'),
			);
			break;

		case 'servicios':
		default:
			$hero_title = $company . ' | Soluciones profesionales a tu medida';
			$hero_lead = ($ctx
				? 'Especializados en ' . $ctx . '. '
				: '') .
				'Desde el diagnóstico hasta la ejecución, cada servicio está diseñado para generar impacto real.';
			$cta = 'Conocer servicios';
			$meta_title = $company . ' | Servicios';
			$meta_desc = 'Servicios de ' . $company . ': descripción, alcance y proceso de trabajo.';
			$sections = array(
				array('title' => 'Qué ofrecemos', 'text' => 'Servicios adaptados a empresas que buscan resultados, no solo promesas.'),
				array('title' => 'Descripción de servicios', 'text' => 'Cada área cubre diagnóstico, estrategia, implementación y seguimiento.'),
				array('title' => 'Dónde estamos', 'text' => 'Atención local y remota, con disponibilidad flexible.'),
				array('title' => 'Por qué elegirnos', 'text' => 'Experiencia comprobada, enfoque medible, compromiso con resultados.'),
			);
			break;
	}

	return array(
		'palette' => $palette,
		'fonts' => array(
			'heading' => "'Inter', sans-serif",
			'body'    => "'Inter', sans-serif",
		),
		'copy' => array(
			'title'      => $hero_title,
			'lead'       => $hero_lead,
			'cta'        => $cta,
			'meta_title' => $meta_title,
			'meta_desc'  => $meta_desc,
		),
		'sections' => $sections,
	);
}

function lucmatek_web_builder_preview_handler() {
	check_ajax_referer('lucmatek_web_builder', 'nonce');

	if (!lucmatek_web_builder_rate_limit('preview', 20, HOUR_IN_SECONDS)) {
		wp_send_json_error(array('message' => 'Has superado el límite temporal de solicitudes. Intenta en una hora.'), 429);
	}

	$company = lucmatek_clean_text_field($_POST['company'] ?? '', 90);
	$raw_page_type = sanitize_key($_POST['page_type'] ?? 'servicios');
	$allowed_page_types = array('servicios', 'ventas', 'portafolio', 'blog');
	$page_type = in_array($raw_page_type, $allowed_page_types, true) ? $raw_page_type : 'servicios';
	$extra_info = lucmatek_clean_text_field($_POST['extra_info'] ?? '', 700);
	$source_url = esc_url_raw($_POST['source_url'] ?? '');

	if (strlen($company) < 2) {
		wp_send_json_error(array('message' => 'Ingresa el nombre de la empresa.'), 400);
	}
	if (empty($_FILES['logo'])) {
		wp_send_json_error(array('message' => 'Sube un logo PNG, JPG o WEBP.'), 400);
	}
	if ((int) $_FILES['logo']['size'] > 2 * 1024 * 1024) {
		wp_send_json_error(array('message' => 'El logo no debe superar 2 MB.'), 400);
	}

	$file = $_FILES['logo'];
	$allowed = array(
		'png' => 'image/png',
		'jpg' => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'webp' => 'image/webp',
	);
	$check = wp_check_filetype_and_ext($file['tmp_name'], $file['name'], $allowed);
	if (empty($check['type']) || !in_array($check['type'], $allowed, true)) {
		wp_send_json_error(array('message' => 'Tipo de logo no permitido.'), 400);
	}

	$image_info = @getimagesize($file['tmp_name']);
	if (!$image_info || (int) $image_info[0] < 100 || (int) $image_info[1] < 100) {
		wp_send_json_error(array('message' => 'El logo debe tener mínimo 100x100 px.'), 400);
	}

	add_filter('upload_dir', 'lucmatek_web_builder_upload_dir');
	$upload = wp_handle_upload($file, array(
		'test_form' => false,
		'mimes' => $allowed,
	));
	remove_filter('upload_dir', 'lucmatek_web_builder_upload_dir');
	if (!empty($upload['error'])) {
		wp_send_json_error(array('message' => 'No se pudo procesar el logo.'), 500);
	}

	$cache_key = 'lucmatek_preview_' . md5($company . $page_type . $extra_info . $source_url . md5_file($upload['file']));
	$preview = get_transient($cache_key);
	if (!$preview) {
		$attempt = 0;
		while ($attempt < 3) {
			$preview = lucmatek_ai_generate_preview($upload['file'], $company, $page_type, $extra_info, $source_url);
			if (lucmatek_web_builder_validate_preview($preview)) {
				break;
			}
			$attempt++;
			usleep((int) pow(2, $attempt) * 120000);
		}
		if (!lucmatek_web_builder_validate_preview($preview)) {
			$preview = lucmatek_ai_generate_preview($upload['file'], $company, 'servicios', '', '');
		}
		if (!lucmatek_web_builder_validate_preview($preview)) {
			wp_send_json_error(array('message' => 'No se pudo generar una vista previa válida.'), 500);
		}
		set_transient($cache_key, $preview, 15 * MINUTE_IN_SECONDS);
	}

	wp_send_json_success(array(
		'previewData' => $preview,
		'logoUrl' => esc_url_raw($upload['url']),
	));
}
add_action('wp_ajax_lucmatek_ai_preview', 'lucmatek_web_builder_preview_handler');

function lucmatek_web_builder_upload_dir($dirs) {
	$subdir = '/web-builder';
	$dirs['subdir'] = $subdir;
	$dirs['path'] = $dirs['basedir'] . $subdir;
	$dirs['url'] = $dirs['baseurl'] . $subdir;
	if (!wp_mkdir_p($dirs['path'])) {
		return $dirs;
	}
	return $dirs;
}

function lucmatek_web_builder_schedule_cleanup() {
	if (!wp_next_scheduled('lucmatek_web_builder_cleanup')) {
		wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'lucmatek_web_builder_cleanup');
	}
}
add_action('wp', 'lucmatek_web_builder_schedule_cleanup');

function lucmatek_web_builder_cleanup() {
	$upload = wp_upload_dir();
	$dir = trailingslashit($upload['basedir']) . 'web-builder';
	if (!is_dir($dir) || !is_readable($dir)) {
		return;
	}
	foreach (glob($dir . '/*') as $file) {
		if (is_file($file) && filemtime($file) < time() - 7 * DAY_IN_SECONDS) {
			@unlink($file);
		}
	}
}
add_action('lucmatek_web_builder_cleanup', 'lucmatek_web_builder_cleanup');

function lucmatek_web_builder_request_handler() {
	if (!lucmatek_web_builder_rate_limit('request', 12, HOUR_IN_SECONDS)) {
		wp_send_json_error(array('message' => 'Has superado el límite temporal de solicitudes. Intenta en una hora.'), 429);
	}

	$raw = file_get_contents('php://input', false, null, 0, 1048576);
	$payload = json_decode($raw, true);
	if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
		wp_send_json_error(array('message' => 'Payload inválido.'), 400);
	}

	$name = lucmatek_clean_text_field($payload['name'] ?? '', 120);
	$email = sanitize_email($payload['email'] ?? '');
	$company = lucmatek_clean_text_field($payload['company'] ?? '', 90);
	$phone = lucmatek_clean_text_field($payload['phone'] ?? '', 30);
	$page_type = sanitize_key($payload['page_type'] ?? 'servicios');
	$extra_info = lucmatek_clean_text_field($payload['extra_info'] ?? '', 700);
	$source_url = esc_url_raw($payload['source_url'] ?? '');
	$preview_data = $payload['previewData'] ?? array();
	$logo_url = esc_url_raw($payload['logoUrl'] ?? '');

	if (empty($name) || empty($email) || empty($company)) {
		wp_send_json_error(array('message' => 'Nombre, email y empresa son obligatorios.'), 400);
	}
	if (!is_email($email)) {
		wp_send_json_error(array('message' => 'Email no válido.'), 400);
	}

	$sections = $preview_data['sections'] ?? array();
	$palette = $preview_data['palette'] ?? array();
	$section_summary = array();
	foreach ($sections as $section) {
		if (!empty($section['title'])) {
			$section_summary[] = sanitize_text_field($section['title']);
		}
	}

	$os_result = lucmatek_os_create_lead(array(
		'name' => $name,
		'company' => $company,
		'service' => 'Creacion web y SEO',
		'phone' => $phone,
		'email' => $email,
		'message' => trim(implode("\n", array_filter(array(
			'Tipo de pagina: ' . $page_type,
			$source_url ? 'Web actual: ' . $source_url : '',
			$extra_info ? 'Informacion adicional: ' . $extra_info : '',
			!empty($section_summary) ? 'Estructura sugerida: ' . implode(' | ', $section_summary) : '',
			$logo_url ? 'Logo cargado: ' . $logo_url : '',
		)))),
		'source' => 'wordpress-web-builder',
	));

	if (!empty($os_result['ok'])) {
		wp_send_json_success(array(
			'message' => $os_result['message'] ?: 'Solicitud web registrada en LucmatekOS. Revisaremos la propuesta y te contactaremos.',
			'system' => 'lucmatekos',
		));
	}

	$html  = '<div style="font-family:sans-serif;max-width:600px;margin:0 auto;">';
	$html .= '<div style="padding:24px;background:#f7fafc;border-bottom:3px solid ' . esc_attr($palette['primary'] ?? '#1b83d8') . ';">';
	$html .= '<h2 style="margin:0;font-size:22px;color:#0b1c2d;">Nueva solicitud de Web Builder</h2>';
	$html .= '<p style="margin:8px 0 0;font-size:14px;color:#718096;">' . esc_html($company) . ' &mdash; ' . esc_html($page_type) . '</p>';
	$html .= '</div>';
	$html .= '<div style="padding:24px;background:#ffffff;">';
	$html .= '<table style="width:100%;border-collapse:collapse;font-size:14px;">';
	$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;width:120px;">Nombre</td><td style="padding:6px 0;color:#1a202c;">' . esc_html($name) . '</td></tr>';
	$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;">Email</td><td style="padding:6px 0;color:#1a202c;"><a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></td></tr>';
	if ($phone) {
		$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;">Teléfono</td><td style="padding:6px 0;color:#1a202c;">' . esc_html($phone) . '</td></tr>';
	}
	$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;">Empresa</td><td style="padding:6px 0;color:#1a202c;">' . esc_html($company) . '</td></tr>';
	$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;">Tipo</td><td style="padding:6px 0;color:#1a202c;">' . esc_html($page_type) . '</td></tr>';
	if ($source_url) {
		$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;">Web actual</td><td style="padding:6px 0;color:#1a202c;"><a href="' . esc_attr($source_url) . '">' . esc_html($source_url) . '</a></td></tr>';
	}
	if ($extra_info) {
		$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;vertical-align:top;">Info extra</td><td style="padding:6px 0;color:#1a202c;">' . nl2br(esc_html($extra_info)) . '</td></tr>';
	}
	if ($logo_url) {
		$html .= '<tr><td style="padding:6px 0;font-weight:600;color:#4a5568;">Logo</td><td style="padding:6px 0;"><img src="' . esc_attr($logo_url) . '" alt="Logo" style="max-height:60px;"></td></tr>';
	}
	$html .= '</table></div>';

	$html .= '<div style="padding:24px;background:#ffffff;">';
	$html .= '<h4 style="margin:0 0 16px;font-size:14px;color:#718096;text-transform:uppercase;">Estructura Solicitada (' . count($sections) . ' secciones)</h4>';
	foreach ($sections as $i => $sec) {
		$html .= '<div style="margin-bottom:' . ($i === count($sections) - 1 ? '0' : '16px') . ';">';
		$html .= '<h5 style="margin:0 0 4px;font-size:16px;color:#0b1c2d;">' . esc_html($sec['title'] ?? '') . '</h5>';
		$html .= '<p style="margin:0;font-size:14px;color:#4a5568;line-height:1.4;">' . esc_html($sec['text'] ?? '') . '</p>';
		$html .= '</div>';
	}
	$html .= '</div></div>';

	$body = lucmatek_email_wrap($html, 'Nueva solicitud de AI Web Builder');

	$headers = array('Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>');
	$sent = wp_mail('recepcion@lucmatek.com', 'Solicitud Web Builder: ' . $company, $body, $headers);
	if (!$sent) {
		wp_send_json_error(array('message' => 'No se pudo enviar la solicitud.'), 500);
	}

	wp_send_json_success(array('message' => 'Solicitud enviada. Revisaremos la propuesta y te contactaremos.'));
}
add_action('wp_ajax_lucmatek_web_builder_request', 'lucmatek_web_builder_request_handler');

function lucmatek_extract_logo_colors($path) {
	$colors = array();
	if (!file_exists($path) || !is_readable($path)) {
		return $colors;
	}
	$mime = wp_check_filetype_and_ext($path, basename($path));
	$type = $mime['type'] ?? '';
	if (function_exists('imagecreatefrompng') && in_array($type, array('image/png', 'image/jpeg', 'image/gif', 'image/webp'), true)) {
		$im = ($type === 'image/png') ? @imagecreatefrompng($path)
			: (($type === 'image/jpeg') ? @imagecreatefromjpeg($path)
			: (($type === 'image/webp' && function_exists('imagecreatefromwebp')) ? @imagecreatefromwebp($path)
			: @imagecreatefromgif($path)));
		if ($im) {
			$w = imagesx($im);
			$h = imagesy($im);
			$step = max(1, (int) floor(min($w, $h) / 10));
			for ($x = 0; $x < $w; $x += $step) {
				for ($y = 0; $y < $h; $y += $step) {
					$rgb = imagecolorat($im, $x, $y);
					$a = ($rgb >> 24) & 0x7F;
					if ($a > 40) {
						continue;
					}
					$r = ($rgb >> 16) & 0xFF;
					$g = ($rgb >> 8) & 0xFF;
					$b = $rgb & 0xFF;
					if ($r + $g + $b < 30 || $r + $g + $b > 720) {
						continue;
					}
					$hex = sprintf('#%02x%02x%02x', $r, $g, $b);
					$colors[] = $hex;
				}
			}
			imagedestroy($im);
		}
	}
	$counts = array_count_values($colors);
	arsort($counts);
	return array_keys(array_slice($counts, 0, 5, true));
}

function lucmatek_safe_palette($base_hex) {
	$base_hex = sanitize_hex_color($base_hex) ?: '#1b83d8';
	$r = hexdec(substr($base_hex, 1, 2));
	$g = hexdec(substr($base_hex, 3, 2));
	$b = hexdec(substr($base_hex, 5, 2));
	$luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;
	$bg = ($luminance > 0.45) ? '#ffffff' : '#0b1c2d';
	$text = ($luminance > 0.45) ? '#1a202c' : '#f7fafc';
	$muted = ($luminance > 0.45) ? '#718096' : '#a0aec0';
	$accent = $base_hex;
	return array(
		'primary' => $base_hex,
		'bg'      => $bg,
		'text'    => $text,
		'muted'   => $muted,
		'accent'  => $accent,
	);
}

function lucmatek_web_builder_rate_limit($action, $max_attempts, $window) {
	$key = 'lucmatek_rl_' . $action . '_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
	$count = (int) get_transient($key);
	if ($count >= $max_attempts) {
		return false;
	}
	set_transient($key, $count + 1, $window);
	return true;
}

function lucmatek_is_public_http_url($url) {
	$parts = wp_parse_url($url);
	if (empty($parts['scheme']) || empty($parts['host'])) {
		return false;
	}
	if (!in_array(strtolower($parts['scheme']), array('http', 'https'), true)) {
		return false;
	}
	$host = strtolower($parts['host']);
	if (in_array($host, array('localhost', '127.0.0.1', '::1'), true) || substr($host, -6) === '.local') {
		return false;
	}

	$ips = filter_var($host, FILTER_VALIDATE_IP) ? array($host) : array();
	if (!$ips) {
		$ipv4 = gethostbynamel($host);
		if (is_array($ipv4)) {
			$ips = array_merge($ips, $ipv4);
		}
		$ipv6 = dns_get_record($host, DNS_AAAA);
		if (is_array($ipv6)) {
			foreach ($ipv6 as $record) {
				if (!empty($record['ipv6'])) {
					$ips[] = $record['ipv6'];
				}
			}
		}
	}
	if (!$ips) {
		return false;
	}
	foreach ($ips as $ip) {
		if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
			return false;
		}
	}
	return true;
}

function lucmatek_web_builder_fetch_public_context($url) {
	if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL) || !lucmatek_is_public_http_url($url)) {
		return '';
	}
	$host = wp_parse_url($url, PHP_URL_HOST);
	if (!$host) {
		return '';
	}
	$response = wp_remote_get($url, array(
		'timeout'      => 8,
		'redirection'  => 1,
		'headers'      => array('Accept' => 'text/html'),
		'sslverify'    => true,
		'limit_response_size' => 120000,
	));
	if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
		return '';
	}
	$html = wp_remote_retrieve_body($response);
	if (strlen($html) > 500000) {
		$html = substr($html, 0, 500000);
	}
	$context = '';
	if (preg_match('/<meta\s+name=["\']description["\']\s+content=["\']([^"\']+)["\']/i', $html, $m)) {
		$context .= $m[1] . ' ';
	}
	if (preg_match('/<title[^>]*>([^<]+)<\/title>/i', $html, $m)) {
		$context .= $m[1] . ' ';
	}
	foreach (array('h1', 'h2') as $tag) {
		if (preg_match_all('/<' . $tag . '[^>]*>([^<]+)<\/' . $tag . '>/i', $html, $matches, PREG_SET_ORDER)) {
			foreach (array_slice($matches, 0, 3) as $match) {
				$context .= strip_tags($match[1]) . ' ';
			}
		}
	}
	$context = trim(lucmatek_clean_text_field($context, 300));
	return $context ?: '';
}

function lucmatek_web_builder_validate_preview($preview) {
	if (!is_array($preview) || empty($preview)) {
		return false;
	}
	$required = array('palette', 'fonts', 'copy', 'sections');
	foreach ($required as $key) {
		if (!isset($preview[$key]) || (is_array($preview[$key]) && empty($preview[$key]))) {
			return false;
		}
	}
	if (!is_array($preview['palette']) || empty($preview['palette']['primary'])) {
		return false;
	}
	if (!is_array($preview['copy']) || empty($preview['copy']['title'])) {
		return false;
	}
	if (!is_array($preview['sections']) || count($preview['sections']) < 1) {
		return false;
	}
	return true;
}
