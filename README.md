# Tema WordPress Lucmatek

## Instalacion

1. En WordPress ve a Apariencia > Temas > Anadir nuevo > Subir tema.
2. Sube el ZIP final generado desde esta carpeta, por ejemplo `lucmatek-wordpress-lucmatekos-final.zip`.
3. Activa el tema Lucmatek.
4. Revisa la portada en una ventana privada.

## Formulario

El formulario usa `admin-ajax.php` de WordPress. Primero intenta registrar el lead en LucmatekOS mediante la API publica configurada en el personalizador. Si LucmatekOS no esta disponible, usa `wp_mail` como respaldo.

En WordPress ve a `Apariencia > Personalizar > Integraciones Lucmatek` y configura:

- `LucmatekOS API publica`: `https://lucmatek.com/api/public` o la URL real donde publiques el sistema.
- `URL de acceso a LucmatekOS`: `https://lucmatek.com/app` o la URL real del panel interno.

El SMTP de WordPress debe estar configurado con un plugin SMTP o desde el hosting para que el respaldo por `wp_mail` funcione.

## Importante

Este tema no borra tus carpetas ni proyectos existentes del hosting. Solo cambia la apariencia del sitio WordPress donde lo actives.

Para que el icono de la pestana no use el favicon viejo del hosting, sube tambien el archivo `favicon.ico` a `domains/lucmatek.com/public_html/favicon.ico`.

---

## Nota de portafolio

Pieza de portafolio de **Lucas Matías Guanin Chusin** (Lucmatek, Quito, Ecuador): tema WordPress desarrollado a medida para el sitio corporativo de Lucmatek (landing de servicios IT en Quito), en PHP 7.4+ / WordPress 6.0+, con formulario de leads integrado a LucmatekOS por API pública y respaldo por `wp_mail`.

Este repositorio contiene **solo la carpeta del tema** (`functions.php`, `index.php`, `style.css`, `assets/`), lista para subir a un WordPress.

**Licencia:** el tema conserva la licencia indicada en la cabecera de su `style.css` (**Proprietary**, © Lucmatek). Se publica únicamente como muestra de portafolio; no se otorga licencia MIT ni permiso de redistribución sobre el tema.
