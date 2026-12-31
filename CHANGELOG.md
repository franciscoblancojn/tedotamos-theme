# 📋 Registro de cambios

Todos los cambios importantes del tema TeDotamos. Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/).

> ✍️ Antes de publicar, agrega arriba una sección `## [Sin publicar]` con los cambios. `npm run push-v -- patch|minor|major` la renombra a `## [X.Y.Z] - fecha`, y no publica si esa sección no existe.

## [1.8.11] - 2026-12-30

### ⚡ Mejorado
- 🤖 **Botones de favoritos y comparar fuera del rastreo de Google**: `robots.txt` añade `Disallow` para `?add-to-wishlist=`, `?remove-from-wishlist=`, `?add_to_compare=`, `?add-to-compare=` y `?remove_compare_item=` (filtro `tedotamos_robots_action_params`), y los botones de WCBoost llevan `rel="nofollow"`. Search Console listaba ~850 copias de páginas con esos parámetros como «Página alternativa con etiqueta canónica adecuada» y gastaba el rastreo en ellas.

## [1.8.10] - 2026-12-19

### 🐛 Corregido
- 🗺️ **Carrito, finalizar compra y mi cuenta salían en el sitemap** (`page-sitemap.xml`) aunque son `noindex`: Rank Math pasa las páginas al filtro `rank_math/sitemap/entry` como `stdClass` y no como `WP_Post`, así que el filtro nunca las quitaba. Search Console las contaba como «Excluida por noindex» y «Página con redirección» dentro de las enviadas.

## [1.8.9] - 2026-12-19

### ⚡ Mejorado
- ↩️ **Política de devoluciones en el schema de productos** (`hasMerchantReturnPolicy` en la oferta): 5 días, devolución por transportadora y envío a cargo del comprador en cambios voluntarios, con enlace a la página de cambios y devoluciones. Google Merchant avisaba que faltaba. Filtro `tedotamos_return_policy` para cambiarla.

## [1.8.8] - 2026-12-18

### ⚡ Mejorado
- 🏷️ **Schema de producto con la marca** (`brand`): Rank Math no la ponía en ninguna ficha y Google Merchant la pide. Sale de la marca del producto (WooCommerce Brands).
- 🧭 **Migas de pan en el schema** (`BreadcrumbList`) en productos, categorías y marcas: Inicio › categoría › subcategoría › página, enlazadas desde la página. Se veían en la web pero Google no las tenía marcadas.
- 📋 La tabla de características de la descripción del producto toma la **primera fila como encabezado** (fondo gris y negrita) aunque venga en `<td><strong>` en lugar de `<th>`: es el formato que permite la ficha del cliente.

## [1.8.7] - 2026-12-14

### ⚡ Mejorado
- 🔠 **Descripción del producto con el mismo aspecto en todas las fichas** (`css/tedotamos.css`): títulos H1/H2 a 18 px (17 px en celular) y H3 a 16 px, en gris oscuro y semibold (antes 30–36 px en negro); la tabla de características con bordes, encabezado con fondo, filas alternas y la primera columna en negrita; las preguntas frecuentes en recuadros clicables.

## [1.8.6] - 2026-12-12

### ✨ Añadido
- 🧯 **Ícono de extintor para Extintores** (`extinguisher`): las categorías con «extint», «incendio» o «fuego» en el nombre o el slug lo toman solas (antes caían en la caja por defecto). También se puede elegir a mano en Productos → Categorías → «Ícono (TeDotamos)».

## [1.8.5] - 2026-12-12

### ✨ Añadido
- 🔀 **Plantilla V1 → Menú de categorías → «Orden de las categorías principales» → Personalizado**: aparece una lista con todas las categorías principales que se ordena arrastrando; las categorías nuevas que no estén en la lista salen al final. Aplica al desplegable del header, el menú del celular, la página de categorías y la portada.

## [1.8.4] - 2026-12-12

### ✨ Añadido
- 🔀 **Plantilla V1 → Menú de categorías → «Orden de las categorías principales»**: el de Productos → Categorías (arrastrando, como hasta ahora y por defecto), nombre A→Z o Z→A, más productos primero o más nuevas primero. Aplica al desplegable del header, el menú del celular, la página de categorías y la portada.

## [1.8.3] - 2026-12-12

### ✨ Añadido
- 🗂️ **Plantilla V1 → Menú de categorías → «No mostrar categorías sin productos»** (activa por defecto, como se comportaba antes): se aplica al desplegable del header, el menú del celular, la página de categorías y la portada; desmarcada, salen también las vacías. Las marcas no cambian.
- ↪️ **Redirección 301 de slugs viejos de categorías y marcas** (`inc/tedotamos/class-term-redirects.php`): al cambiar el slug de una categoría o marca de producto (en wp-admin o por la API), la URL anterior redirige a la nueva en vez de dar 404 (conserva `/page/N/` y la consulta). Solo actúa en 404. Mapa en la opción `tedotamos_term_old_slugs`.

## [1.8.2] - 2026-12-12

### ⚡ Mejorado
- 🧩 Campos relacionados en una sola línea dentro de un recuadro con título: los 4 espacios (arriba/abajo, computador/celular) del slider y de los demás banners, el degradado (inicial/final), el ancho del logo (computador/celular), los textos de la casilla de términos, los botones del aviso de cookies, B2C, B2B y el botón de la cotización personalizada. Un campo del esquema puede llevar `row`, `short`, `row_label` y `row_help` para agruparse.

## [1.8.1] - 2026-12-12

### ✨ Añadido
- 🎨 **Plantilla V1 → Banners**: degradado global (color inicial y final, variables `--tdt-banner-a/b`) para todos los banners (slides de la portada, página de categorías, categorías y marcas); espacio arriba/abajo en computador y celular, uno para el slider de la portada y otro para los demás banners; y la casilla «usar la imagen de la categoría padre (y la del padre del padre…) si la categoría no tiene imagen de banner» (activa por defecto; sin ninguna imagen queda el degradado).

### ⚡ Mejorado
- 🧩 **Apariencia → TeDotamos → Plantilla V1**: cada sección es un desplegable de los que solo se abre uno a la vez (arranca abierta la primera) y los campos se reparten en cuadrícula aprovechando el ancho. Las listas, textos largos, slides, logos y categorías ocupan todo el ancho.

## [1.8.0] - 2026-12-12

### ⚡ Mejorado
- 🔎 **H1 de la portada fijo para SEO** (Plantilla V1 → Portada · Hero → «Título principal (H1) para SEO», por defecto «Todo para dotar y equipar tu empresa»): un H1 oculto (`.screen-reader-text`) que no depende del orden de los slides; todos los títulos de los slides pasan a H2. Vacío = como antes (el título del primer slide es el H1).
- 🔎 **Títulos SEO de categorías y marcas** (`class-archive-seo.php`): el título automático «<término> | Precio de fábrica en Colombia | <sitio>» reemplaza a los títulos de Rank Math escritos a mano que no llevan el nombre de la tienda (32 categorías tenían títulos con «2026», productos que no hay o un slug). Para fijar uno propio basta con incluir el nombre del sitio; filtro `tedotamos_archive_keep_seo_title`.

## [1.7.0] - 2026-12-12

### ✨ Añadido
- 🖼️ **Banner de categoría y marca** (`inc/tedotamos/class-archive-seo.php`, `render_banner()`): justo después de las migas de pan, a todo el ancho y con el aspecto del hero de la portada, pero fijo (sin slider). Fondo: la primera imagen de «Banners» de la categoría (`mf_cat_banners_id`) con degradado oscuro; si no tiene, el degradado oscuro del hero. El texto va siempre claro: el H1 de la descripción (o el nombre del término) y el resto como párrafo, sin la caja blanca ni los colores en línea (los `<span>` pasan a acento naranja claro). Sustituye a la caja que salía junto a los filtros; solo en la página 1.

## [1.6.0] - 2026-12-12

### ✨ Añadido
- 🖼️ **Banner de la portada con slides de texto + imagen** (Apariencia → TeDotamos → Plantilla V1 → Portada · Hero). Cada slide tiene su imagen de fondo, antetítulo, título, texto, dos botones, frase lateral y posición del texto (izquierda, centro o derecha). Se pueden añadir, quitar y ordenar (arrastrando o con ↑ ↓).
  - Título y texto con **editor visual** (negrita, cursiva, subrayado, color, enlaces; en el texto también párrafos, títulos, listas y alineación) y pestaña de código. Se guarda filtrado (`wp_kses`): sin scripts ni iframes.
  - Enlaces de botón: una URL, `whatsapp` (mensaje del campo de abajo), `{tienda}`, `{ofertas}` o `{marcas}`.
  - Fondo y texto cambian a la vez (`js/v1-hero.js`), con pausa al pasar el ratón o al enfocar un botón. **Un solo H1** (el título del primer slide); los demás son H2. Los textos ocultos llevan `inert`.
  - 4 slides por defecto: el texto actual con `hero-1-operarios.webp`, «Dotación empresarial directa de fábrica» (fin de año, crédito Sistecrédito y Addi), «Ofertas especiales» (35 % y 40 %) y el saludo de Navidad 2027 de GRUPSITI SAS.
  - Migración: si ya había textos o imágenes guardados en los campos anteriores, el primer slide los conserva hasta que se guarde de nuevo.

### 🗑️ Eliminado
- Campos sueltos del hero (antetítulo, título, texto, botones, frase y galería de imágenes): pasan a cada slide. Imagen `images/hero/hero-2-equipos.webp`.

## [1.5.25] - 2026-12-12

### ⚡ Mejorado
- 🔎 **SEO general** (`inc/tedotamos/class-site-seo.php`), sin tocar productos:
  - **Inicio y tienda:** título y meta description propios cuando la página no tiene unos en Rank Math. La tienda tiene H1 («Tienda: dotación, calzado de seguridad y EPP para empresas»).
  - **Un solo H1** en la portada V1 (el logo pasa a `<p>`; filtro `tedotamos_site_title_tag` en `template-parts/logo.php`) y en la página de categorías (el título de la página deja de ser H1; filtro `tedotamos_page_title_tag` en `template-parts/page-headers/page.php`).
  - **Títulos rotos** como «Seguridad Industrial - TeDotamos.comSeguridad Industrial»: se corta lo que queda pegado al nombre del sitio.
  - **Schema de la portada** sin `Article` ni `Person`; la organización se llama como la marca y conserva la razón social en `legalName`.
  - **Ofertas, 10 % y 5 %** (y sus hijas): `noindex, follow` y fuera del sitemap. Carrito, finalizar compra y mi cuenta, fuera del sitemap.
  - **`/llms.txt` propio** (reemplaza al de Rank Math): quiénes somos, categorías y marcas con su descripción y páginas de información, sin carrito ni cuentas. Caché de 6 h que se borra al editar categorías, marcas o páginas.

## [1.5.24] - 2026-12-11

### ⚡ Mejorado
- 🔎 **SEO de categorías y marcas** (`inc/tedotamos/class-archive-seo.php`): el catálogo ocultaba el título de la página, así que solo había H1 si se escribía a mano dentro de la descripción; las marcas y unas 50 categorías no tenían. Ahora, si la descripción no trae `<h1>`, se muestra una caja con el **H1 (nombre del término)** y la descripción debajo (estilo en `css/templates/v1.css`, bloque «Encabezado de categoría o marca»). Si el término no tiene título propio en Rank Math, el título pasa a «<término> | Precio de fábrica en Colombia | TeDotamos.com»; sin descripción ni meta propia, se genera la **meta description** con la cantidad de productos. Las categorías que ya tienen H1 propio no cambian.

## [1.5.23] - 2026-12-03

### ⚡ Mejorado
- 🚧 **Ícono de cono de tráfico para Señalización** (`cone`): las categorías con «señalización», «demarcación», «vial», «tránsito», «tráfico» o «cono» en el nombre o el slug lo toman solas (antes caían en la caja por defecto). También se puede elegir a mano en Productos → Categorías → «Ícono (TeDotamos)».

## [1.5.22] - 2026-11-21

### ⚡ Mejorado
- 🔔 **Aviso de «añadido al carrito»** (notify.js de Martfury): tarjeta blanca con sombra y borde izquierdo en el color principal, ícono de check en naranja, texto oscuro, «Ver carrito» como botón debajo del texto y X redonda para cerrar. Los errores usan el mismo diseño en rojo. En el celular ocupa el ancho de la pantalla. Solo con la Plantilla V1 (`css/templates/v1.css`).

## [1.5.21] - 2026-11-21

### 🐛 Corregido
- 🛒 **Botones del desplegable del carrito**: en producción un `<style id="martfury-quick-fix-minicart">` (fuera del tema) los forzaba con `!important` al 48 % de ancho, en amarillo/negro y en mayúsculas. Ahora `css/templates/v1.css` lo anula: a todo el ancho, «Finalizar compra» primero en el color principal y «Ver carrito» con borde.

## [1.5.20] - 2026-11-21

### ⚡ Mejorado
- 🛒 **Desplegable del carrito** (header y panel del celular), como el de Grupsity, con los colores de TeDotamos:
  - Caja redondeada con sombra y sin el triángulo de Martfury.
  - Miniatura en un cuadro de 60 px y nombre en 2 líneas como máximo.
  - Precio actual en negrita, sin el subrayado del plugin de descuentos, con el anterior en rojo tachado.
  - Subtotal grande en oscuro.
  - Botones a todo el ancho, uno debajo del otro: «Finalizar compra» primero, en el color principal, y «Ver carrito» con borde.
  - Vuelve el botón para quitar un producto (lo ocultaba `css/tedotamos.css`), con una X que se pone roja.
  - Solo con la Plantilla V1 (`css/templates/v1.css`).

## [1.5.19] - 2026-11-16

### ⚡ Mejorado
- 🧾 **Página «Pedido recibido» (gracias por tu compra)**: el bloque salía a todo el ancho, con la tabla de detalles mostrando una cabecera «Producto / Total» sin productos y los datos amontonados. Ahora va en una tarjeta centrada de 880 px, con el aviso de compra en verde, el resumen del pedido en una cuadrícula de datos (número, fecha, email, total y medio de pago), las instrucciones de la transferencia destacadas y los datos bancarios y la dirección de facturación en sus propias cajas.
  - Solo aplica en `body.woocommerce-order-received`. Se oculta el `<p>` que envuelve el script de gtag (lo mete `wpautop`) y los `<p>` vacíos.
  - El tema añadía un clearfix (`::before`/`::after` con `display: table`) al resumen y a los datos bancarios; en la cuadrícula esos pseudo-elementos cuentan como celdas y descolocaban todo, así que se anulan en esta página.

## [1.5.18] - 2026-11-16

### 🐛 Corregido
- ✅ **Página «Pagar el pedido» (envío de contraentrega): la casilla de términos**. Salía desactivada y no dejaba continuar. Los términos ya se aceptaron al crear el pedido, así que en esa página la casilla sale **marcada y bloqueada** (no se puede desmarcar) y el pedido se envía igual con un campo oculto `terms=1`.
  - La casilla se veía sin marcar aunque lo estuviera: `style.css` la oculta (`opacity: 0`) y dibuja el ícono en `span:before`, pero el `<br>` que mete `wpautop` rompe el selector `:checked + span`. En el pago se pinta la casilla nativa (naranja con ✓ al estar marcada) y se oculta el ícono de fuente.
  - El checkout normal no cambia: solo se bloquea en `is_checkout_pay_page()` y el CSS va bajo `body.woocommerce-order-pay`.

## [1.5.17] - 2026-11-16

### 🐛 Corregido
- 💳 **Página «Pagar el pedido» (envío de contraentrega)**: el formulario salía a todo el ancho, la tabla de totales mostraba una cabecera sin productos y las etiquetas de los medios de pago se partían en varias líneas (sin círculo ni logo alineado). Ahora es una tarjeta centrada de 880 px con la tabla de totales limpia, el aviso del envío destacado, los medios de pago como tarjetas con círculo y logo a la derecha, los términos en su propia caja y el botón «Pagar por el pedido» a todo el ancho.
  - El HTML del pago pasa por `wpautop` y mete la etiqueta del medio de pago dentro de un `<p>`; los estilos de checkout no la alcanzaban. Los nuevos selectores van bajo `body.woocommerce-order-pay`, así que el checkout normal no cambia.

## [1.5.16] - 2026-11-12

### 🐛 Corregido
- 🚚 **Carrito y checkout: selector de envío**. Tiene las mismas tarjetas que los medios de pago: círculo a la izquierda, transportadora y precio a la derecha (en negrita), y el método elegido con borde y punto naranja.
  - Antes el elegido se quedaba sin círculo (fuente ElegantIcons) y solo se distinguía por el precio en rojo.
  - Si hay un solo método, la tarjeta sale sin círculo.
- 🏷️ **Etiqueta de descuento en la ficha del producto**: el «%» de «-30%» se salía de la etiqueta, a una segunda línea. `span.onsale` tenía un ancho fijo de 60 px, y con el padding de Martfury el texto no cabía. Ahora el ancho lo da el texto, siempre en una línea.

## [1.5.15] - 2026-11-12

### 🐛 Corregido
- 💳 **Checkout: selector de medios de pago**. Cada medio es ahora una tarjeta con su círculo de selección a la izquierda y el logo a la derecha. El elegido queda con borde y punto naranja.
  - El círculo se dibuja con CSS. Antes salía con la fuente ElegantIcons, y el seleccionado aparecía como «\» o igual que los demás.
  - Los logos tienen la misma altura. El de Addi medía 115×44 px.
  - La plantilla de Addi deja etiquetas `<b>` sin cerrar, y el navegador metía Wompi y Sistecrédito dentro de ellas. Así quedaban sin los estilos del tema: texto gris, círculo distinto y desalineado. Los selectores ya no dependen de `ul > li`.

## [1.5.14] - 2026-11-12

### 🐛 Corregido
- 🛒 **Carrito: no se veía el valor de los atributos de la variación** (salía «Selecciona tu Color:» vacío). Una regla de `css/tedotamos.css` ocultaba todos los `<p>` de las filas del carrito, y WooCommerce pone el valor de cada atributo dentro de un `<p>`. Se añade una excepción para `dl.variation dd p`.

## [1.5.13] - 2026-11-12

### ✨ Nuevo
- 🔎 **Buscador con sugerencias al escribir (como Homecenter)**: el desplegable del buscador ahora muestra, a la izquierda, **búsquedas sugeridas** sacadas de los títulos del catálogo (p. ej. «guante **soldador**», «guante **pvc**») y **categorías** (las que se llaman como lo escrito y «casco en **Protección de Cabeza**»); a la derecha, los **productos** con la palabra resaltada, foto y precio, y un botón fijo **«Ver todos los resultados»**. En el celular va en una columna. Se puede recorrer con ↓/↑ y cerrar con Escape. Se apaga en Apariencia → TeDotamos → General → Buscador.

### 🐛 Corregido
- 🔍 **El desplegable del buscador no se veía**: en la plantilla V1 la caja del buscador tenía `overflow: hidden` (para redondear las esquinas) y recortaba la lista de resultados, así que al escribir no aparecía nada aunque el servidor sí respondía. Las esquinas redondeadas pasan al campo y al botón.
- ⌨️ Si el visitante escribía antes de que LiteSpeed cargara el JavaScript (que se retrasa hasta la primera interacción), la búsqueda no se lanzaba hasta otra tecla. Ahora se lanza sola, y al volver al campo reaparecen los resultados.

## [1.5.12] - 2026-11-10

### 🐛 Corregido
- 🔍 **Visor de imágenes del producto (al tocar la foto)**: la barra superior de la plantilla V1 y el botón de WhatsApp quedaban encima del visor y tapaban la **X** y el **zoom**. Ahora el visor va por encima de todo y la X, la lupa (con «+» para acercar y «−» para alejar) y las flechas son botones blancos redondos y grandes, que no se esconden solos. El fondo es más oscuro, para que no se vea la página de atrás.

## [1.5.11] - 2026-11-10

### 🐛 Corregido
- 🖼️ **Galería de la ficha del producto (escritorio)**: al hacer clic en una miniatura, las miniaturas desaparecían y la imagen principal quedaba corrida a la derecha. Martfury las montaba en un slider vertical a la izquierda y el CSS heredado las forzaba a una fila encima de la parte baja de la imagen, que además tapaba la foto y abría el visor al hacer clic. Ahora la imagen va a todo el ancho y centrada, y las miniaturas en una fila debajo (5 a la vista, con flechas si hay más; la activa con borde naranja). El slider también arranca cuando LiteSpeed retrasa el JavaScript. En el celular sigue la paginación por puntos.

## [1.5.10] - 2026-11-10

### ⚡ Mejorado
- 🔣 **Íconos mucho más livianos**: el tema cargaba tres fuentes de íconos completas (Linearicons, Ionicons y ElegantIcons: ~250 KB de fuentes y ~120 KB de CSS) para usar unas decenas de íconos. Ahora carga una sola hoja `css/icons.css` (4 KB) con fuentes recortadas a los íconos que usa el sitio (~13 KB en total). Se ven igual. Si un ícono elegido en el menú o en un widget sale como un cuadro vacío, en Apariencia → TeDotamos → General → **Íconos** se puede volver a **Completos**.
- 🧹 **`style.css` 64 KB más chico**: se quitaron los estilos de plugins que el sitio no tiene (Dokan, WCFM, WC Vendors, WCMp, WPBakery, YITH, WPML, Advanced Woo Search) y de los diseños de Martfury que no se usan (headers 2–9, plantillas de producto distintas de la 6 y de catálogo distintas de la 10). Si se cambia el diseño del header, del producto o del catálogo en el Customizer, hay que recuperar esos estilos de Martfury 3.4.4.
- 📦 El CSS de «Comprados juntos» solo se carga en la ficha del producto (antes, en todas las páginas).
- 🧽 `css/tedotamos.css` y `css/templates/v1.css`: fuera las reglas sin uso (widgets de Elementor Pro, que no está instalado; botón de OneClick Chat to Order, reemplazado por Chat por WhatsApp; `#topbar`, `.tdt-page-head`, `.tdt-btn--outline`).

## [1.5.9] - 2026-11-07

### 🔄 Cambiado
- 🏷️ **Marca del producto**: en la ficha del producto y en las tarjetas de las listas, «Visita la tienda: Camisetas Positex» pasa a ser un solo enlace **«Visita Tienda Oficial»** a la página de la marca. El nombre de la marca queda en el `aria-label` para lectores de pantalla. El texto se puede cambiar con el filtro `tedotamos_product_brand_link_text`.

## [1.5.8] - 2026-11-07

### ✨ Añadido
- 🍪 **Aviso de cookies (plantilla V1)**: al abrir el sitio, quien no lo ha aceptado ve una barra abajo con título, descripción, **«Ver política de cookies»** (abre la página en otra pestaña) y **«Aceptar»**. Al aceptar no vuelve a salir en ese navegador durante un año. En el celular sale encima de la barra de navegación inferior. Funciona con la caché de LiteSpeed (el navegador decide si mostrarlo) y sale al cargar aunque LiteSpeed retrase el resto del JavaScript. Es informativo: no bloquea los píxeles antes de aceptar.
- ⚙️ Se configura en Apariencia → TeDotamos → Plantilla V1 → **Aviso de cookies**: activar, título, descripción, texto de los botones y página de la política (por defecto `/politica-de-cookies/`).

## [1.5.7] - 2026-11-07

### ✨ Añadido
- ✅ **Términos y condiciones en el checkout (plantilla V1)**: casilla obligatoria «He leído y acepto los términos y condiciones», después de los métodos de pago y antes de «Realizar el pedido». Sin marcarla, WooCommerce no deja hacer el pedido, y lo marcado se conserva cuando el checkout se recalcula (envío, cupón…). Junto a la casilla, el enlace **«Ver términos y condiciones»** abre la página en otra pestaña (antes WooCommerce desplegaba el texto dentro del checkout).
- ⚙️ Se configura en Apariencia → TeDotamos → Plantilla V1 → **Checkout · Términos y condiciones**: activar, página (por defecto la de WooCommerce o, si no hay, `/terminos-y-condiciones/`), texto de la casilla y texto del enlace.

## [1.5.6] - 2026-11-05

### ⚡ Mejorado
- 🔍 **Buscador del header más rápido**: el desplegable espera 250 ms desde la última tecla (antes lanzaba una petición por pulsación), busca solo en el título y cachea la respuesta unos minutos (se invalida al guardar productos, precios o stock). Las consultas de SKU solo corren cuando el término parece un SKU (sin espacios y con algún número), en vez de recorrer `wp_postmeta` con cada palabra. El término se valida entre 2 y 80 caracteres: una sola letra tardaba ~2 s.
- 🗂️ **Búsqueda por SKU en la página de resultados**: acotada a variaciones y con tope de 100 IDs por consulta, para no recorrer toda la tabla de metadatos. Mismos resultados en los SKU reales.
- ⚙️ Opciones en Apariencia → TeDotamos → General: caché y minutos, buscar solo en el título en el desplegable y heurística de SKU. Se pueden desactivar.

## [1.5.5] - 2026-11-04

### 🐛 Corregido
- ♾️ **Scroll infinito de la tienda, categorías, marcas y búsqueda**: se quedaba en "Cargando más productos…" sin añadir nada porque el enlace a la página siguiente salía como `https://tedotamos.com/tienda/%_%` (error 400). WooCommerce 11 entrega la base con el marcador `%_%` y el formato `page/%#%/`; ahora se expande `%_%` antes de sustituir el número de página. El enlace queda en `…/tienda/page/2/` y el scroll vuelve a cargar los productos.

## [1.5.4] - 2026-11-04

### ✨ Añadido
- ♾️ **Scroll infinito** en la tienda, las categorías, las marcas y la búsqueda: al llegar al final de la lista se cargan solos los siguientes productos, con un indicador "Cargando más productos…". Se elige en Plantilla V1 → Tienda → "Navegación del catálogo" (scroll infinito, números de página o lo del Customizer). Usa el scroll infinito de Martfury, pero la paginación imprime solo el enlace a la página siguiente (los buscadores lo siguen y sirve de "cargar más" si hiciera falta). Antes, en ese modo, Martfury mostraba también los números de página y podía volver a cargar la última página.

### 🐛 Corregido
- 📝 **Descripción corta que no se mostraba** en algunas fichas (p. ej. "Polo Hombre Manga Larga 2XL Positex Línea Cross" y "Camiseta Polo Manga Larga Hombre"): con la opción de Martfury "características en lugar de la descripción corta", un campo de características con solo un título vacío (`<h3></h3>`) reemplazaba a la descripción. Ahora, si las características no tienen texto ni imágenes, se muestra la descripción corta. Los 40 productos con características reales siguen igual.

## [1.5.3] - 2026-11-04

### ✨ Añadido
- 🏷️ **Editor de marcas** en Plantilla V1 → Portada · Marcas: cada logo con su imagen (de la biblioteca de medios), su nombre y a dónde lleva (una marca de la tienda de la lista u otra URL). Se ordenan arrastrando, se quitan con la ✕ y "+ Añadir marca" agrega logos nuevos (p. ej. Botas Cana → su página de marca). Por defecto vienen los 12 logos del tema, ahora con enlace: antes solo Steelpro y Zubi-Ola enlazaban, porque se buscaba una marca con el mismo nombre (y en la tienda se llaman "3M Colombia", "Croydon Colombia", "Integral Impermeable"…). Sigmon lleva a la búsqueda (tiene tres marcas en la tienda); Aritex, Evacol y Dezega quedan sin enlace porque no tienen marca en la tienda.

### 🔁 Cambiado
- 🏠 Portada → **Ofertas**: 6 productos por defecto (una sola fila en computador; antes 8, en dos filas).
- 🏠 Portada → **Productos destacados** (los más vendidos): máximo 6, y la etiqueta **"Oferta"** solo en los productos de la categoría Ofertas. Antes la llevaban todos, porque con Descuentos por Volumen todo el catálogo tiene precio rebajado.
- 💳 Checkout → **Wompi**: el logo queda a la altura del círculo de selección y el texto "PSE, Bancolombia, Tarjetas…" debajo (antes el texto quedaba encima y el logo desalineado).
- 💬 Ficha del producto: estilo del botón del plugin **Chat por WhatsApp** (`.cpw-button--product`), igual que los demás botones de compra, para cuando reemplace a OneClick Chat to Order.

### 🐛 Corregido
- 🌐 Paginación de la tienda y las categorías en español: "Página siguiente" / "Página anterior" (antes "Next Page" / "Previous Page").

## [1.5.2] - 2026-11-04

### ✨ Añadido
- 👆 **Aviso de carga al tocar una categoría**: en el menú de categorías del celular (panel "Categoría" y botón ☰), en el desplegable "Categorías" del computador y en las tarjetas de categorías (portada y página de categorías), la opción tocada se pinta con el color principal y un indicador girando hasta que abre la página nueva, para que se note que está cambiando de página. Tocar una categoría que solo despliega sus subcategorías no la marca, y al volver con "Atrás" se limpia (`js/v1-nav-feedback.js`).

## [1.5.1] - 2026-11-03

### 🔁 Cambiado
- 📝 Página de categorías: el texto del banner es ahora "¡Todo lo que necesitas para tu empresa, en un solo lugar! 👇 ¡Explora nuestras categorías y encuentra las mejores opciones para ti!", editable en Plantilla V1 → Tienda → "Página de categorías: texto del banner" (antes repetía el texto del banner de la portada).
- 📱 **Barra superior** ("Envíos a todo el país…", "Garantía…", "Ventas corporativas"): más espacio entre el ícono y el texto, y en el celular pasa a ser un **slider** que muestra un mensaje a la vez y cambia cada 4 segundos (antes solo se veía el primero).

## [1.5.0] - 2026-11-03

### ✨ Añadido
- 🛍️ **Productos por página** en Plantilla V1 → Tienda (24 por defecto). La tienda mostraba los 182 productos en una sola página: el servidor tardaba 24 s y el HTML pesaba 1,8 MB. Se aplica a la tienda, las categorías, las marcas y la búsqueda (0 = usar el valor del Customizer).

### 🔁 Cambiado
- 🔤 **Fuente Inter alojada en el tema** (`fonts/inter/`, licencia OFL), con precarga. Antes venía de Google Fonts y la opción "Eliminar Google Fonts" de LiteSpeed la quitaba, así que el sitio se veía en Roboto (que llegaba por Elementor). Con V1 tampoco se piden ya Work Sans ni Libre Baskerville a Google.
- ⚡ **Portada V1 sin Elementor**: ya no carga el JS y el CSS de Elementor (unos 60 KB de JS, más las fuentes Roboto), que la portada V1 no usa. Se quita también el error "elementorFrontendConfig is not defined".
- 🔐 Mi cuenta: el botón y la pestaña de acceso dicen "Ingresar" (antes "Mi Cuenta").

### 🐛 Corregido
- 🌐 **Textos en inglés**: "Filter", "Username or email address", "Password", "There are no reviews yet.", "Reviews", "Clear", "Wishlist", "Quick View", "Compare products", los botones del visor de fotos, "The wishlist is empty.", "Return to shop" y las etiquetas de accesibilidad de favoritos, comparar y rango de precios. Solo se traducen si no tienen traducción (no pisa Loco Translate); la lista está en `inc/tedotamos/class-translations.php`.

## [1.4.12] - 2026-11-03

### 🔁 Cambiado
- 🖼️ **Imágenes del slider de la portada con editor**: en Plantilla V1 → Portada · Hero → "Slider de fondo: imágenes" ahora se ven las miniaturas; "Añadir imágenes" abre la biblioteca de medios (se pueden elegir varias), se ordenan arrastrándolas, se quitan con la ✕ y "Restaurar las del tema" vuelve a las 2 que trae el tema (las que hay por defecto). Si se quitan todas, se usan las del tema. Antes había que pegar las URL a mano, una por línea (lo guardado así se sigue leyendo).

## [1.4.11] - 2026-11-03

### ✨ Añadido
- 🖼️ **Banner de la portada con slider de fondo**: las imágenes se alternan con un fundido cada 6 segundos (configurable) y se pueden elegir con los puntos de abajo. Lleva un degradado oscuro a la izquierda para que el texto se lea. Por defecto usa las imágenes del tema (`images/hero/`, en WebP); se pueden cambiar en Plantilla V1 → Portada · Hero → "Slider de fondo: imágenes" (una URL por línea). No avanza solo si el visitante pidió reducir el movimiento y se pausa con la pestaña oculta.

### 🔁 Cambiado
- 🖼️ El banner de la portada es más alto: 560 px en computador (antes 440) y 520 px en celular.
- 🖼️ "Imagen de fondo" del hero pasa a ser solo el fondo del encabezado de la página de categorías (la portada usa el slider).

## [1.4.10] - 2026-11-03

### ✨ Añadido
- 🖥️ **Desplegable "Categorías" del header en computador**: ahora muestra **todas las categorías principales** con su ícono (antes, solo las 5 del menú "Comprar por departamento", sin Ofertas). Al pasar el ratón por una categoría se abre a la derecha un panel con sus subcategorías y "Ver todo"; al final, "Ver todas las categorías". Se puede desactivar en Plantilla V1 → Menú de categorías.

## [1.4.9] - 2026-11-03

### 🐛 Corregido
- 📱 El menú del botón ☰ (el que aparece en el computador con la ventana estrecha o en el modo responsive del navegador) seguía mostrando las 5 categorías del menú de Martfury sin íconos. Ahora muestra la misma lista que el panel "Categoría" del celular: todas las categorías con su ícono y sus subcategorías.

## [1.4.8] - 2026-11-03

### ✨ Añadido
- 📱 **Panel "Categoría" del menú inferior en el celular**: ahora muestra **todas las categorías principales** (las mismas y en el mismo orden que la página de categorías de la tienda), cada una con su **ícono**. Al tocar una categoría se despliegan sus subcategorías, con "Ver todo en …" para ir a la categoría completa, y al final "Ver todas las categorías". El título del panel pasa a ser "Categorías" y enlaza a esa página. Se configura en Plantilla V1 → Menú móvil · Categorías.
- 🧩 **Ícono de cada categoría**: se elige solo según el nombre (calzado → bota, dotación → camisa, seguridad → casco, impermeables → paraguas, emergencia → botiquín, ofertas → etiqueta). Se puede cambiar a mano en Productos → Categorías → Editar → "Ícono (TeDotamos)", y la lista de categorías muestra una columna "Ícono".

### 🔁 Cambiado
- 🛒 **Botones de compra de la ficha del producto** (simples y variables, en computador y celular), en este orden: **cantidad, favorito y comparar** en la misma línea; debajo **Añadir al carrito**; debajo **Pagar ahora** (en oscuro, para distinguirlo); y debajo **Comprar por WhatsApp**, todos a lo ancho. Antes, en computador, favorito y comparar se salían por la derecha y los botones quedaban desalineados.

## [1.4.7] - 2026-10-30

### 🐛 Corregido
- 🏷️ Tienda, categorías y ficha del producto: cuando un producto tenía dos etiquetas ("Nuevo" u "Oferta" + "+10%"), se tapaban porque Martfury pone cada una en la misma esquina. Ahora se apilan una debajo de otra.

## [1.4.6] - 2026-10-30

### ✨ Añadido
- 🏷️ **Etiqueta extra de Ofertas**: si el producto está en una subcategoría de "Ofertas" (p. ej. "10%" o "5%"), muestra una etiqueta oscura **+10%** / **+5%** junto a la de oferta, en la portada, la tienda, las categorías y los productos relacionados. El texto sale del nombre de la subcategoría ("10%" → "+10%"). Otros temas o plugins pueden añadir etiquetas con el filtro `tedotamos_product_ribbons`.

### 🔁 Cambiado
- 🧩 Portada: se quita el beneficio "Ventas corporativas · Soluciones a la medida de tu empresa" (solo cambia el valor por defecto; si editaste la lista, quítalo en Plantilla V1 → Beneficios).
- 🏷️ Tienda V1: la etiqueta de oferta pasa de círculo a pastilla, igual que la nueva "+10%".

## [1.4.5] - 2026-10-30

### 🐛 Corregido
- 📱 Cabeceras de sección de la portada ("Categorías principales", "Ofertas", "Productos destacados"): en móvil, si el título y "Ver todos…" no caben juntos, el enlace baja a la línea de abajo. Antes apretaba el título en dos líneas y se salía del margen.

## [1.4.4] - 2026-10-30

### ✨ Añadido
- 📱 **Ancho del logo en móvil** (160 px por defecto) en Plantilla V1.

### 🔁 Cambiado
- 🗂️ Portada: "Categorías principales" en 3 columnas (6 categorías = 3 + 3) y fotos en 16:9. En tablet y móvil, 2 columnas.

### 🐛 Corregido
- 🗂️ La página de categorías (y la portada sin categorías marcadas) ocultaba **"Dotación y Vestuario"**: es la categoría por defecto de WooCommerce renombrada. Ahora solo se oculta la categoría por defecto si de verdad es "Sin categorizar".
- 📱 En móvil se veía el logo móvil del Customizer en lugar del logo de V1 (la versión móvil de Martfury registra su filtro después y lo reemplazaba).

## [1.4.3] - 2026-10-30

### 🔁 Cambiado
- 🛍️ Tienda y páginas de categoría con el estilo de la portada V1:
  - contenido centrado a 1.320 px, igual que la portada. Antes el header, las migas y el catálogo iban de borde a borde;
  - migas de pan sobre fondo blanco, con enlaces del color del texto (antes azules);
  - barra lateral, filtros y barra de "ordenar / vista" como tarjetas blancas, con títulos sin mayúsculas forzadas;
  - tarjetas de producto con la foto a altura fija, precio rebajado en naranja arriba y tachado + "IVA incluido" abajo, etiquetas "Nuevo" / "-30 %" redondeadas, marca en naranja y botón de 14 px;
  - paginación con botones redondeados.

### 🐛 Corregido
- 💲 Filtro de precio de la barra lateral: el rango se salía de la tarjeta (Martfury lo posiciona en absoluto).
- 📏 En las tarjetas de producto la foto se estiraba para igualar el alto de la fila y bajaba el precio; ahora el precio queda a la misma altura en todas.
- 📱 En móvil el contenido de la tarjeta quedaba pegado al borde (`padding-inline: 0 !important` de `css/tedotamos.css`).

## [1.4.2] - 2026-10-30

### 🔁 Cambiado
- 🧱 Página de categorías en **mosaico** (columnas CSS):
  - cada tarjeta mide lo que necesitan sus subcategorías, sin estirarse a la más alta de la fila;
  - hasta 5 columnas, que bajan solas en pantallas chicas (1 en móvil);
  - la portada mantiene la grilla de alturas iguales.

## [1.4.1] - 2026-10-30

### 🔁 Cambiado
- 🗂️ Página de categorías:
  - el encabezado se ve como el hero de la portada (fondo oscuro o imagen del hero, antetítulo, título y botones);
  - todas las tarjetas tienen la misma altura, con las subcategorías dentro de la tarjeta;
  - el texto de las etiquetas de subcategorías queda centrado verticalmente.

### 🐛 Corregido
- 📏 Se quitó el espacio en blanco de 90 px sobre la portada y la página de categorías (`padding-top` de `.site-content` de Martfury).
- 🏷️ Las etiquetas de subcategorías heredaban el estilo de la tarjeta (borde y diseño en columna), porque la regla `.tdt-cats a` también les aplicaba.

## [1.4.0] - 2026-10-30

### 🔁 Cambiado
- 🗂️ La página de categorías se crea dentro de la tienda: **`/tienda/categorias/`** (hija de la página de la tienda de WooCommerce). Si ya existía en `/categorias/`, en Plantilla V1 → Configuración inicial aparece el botón **"Mover a /tienda/categorias/"**.

## [1.3.1] - 2026-10-29

### ✨ Añadido
- 🎨 Estilo V1 para la tabla "Más descuento por cantidad" del plugin *Descuentos por Volumen* en la ficha del producto. Lleva encabezado oscuro con el ícono %, el descuento como etiqueta naranja, el mayor tramo resaltado y el texto de contacto al pie. El plugin no se modifica: fuera de V1 conserva su estilo propio.
- 🖼️ Logo **TeDotamos** del tema (`images/logo/tedotamos-td26.webp`, optimizado) en el header de V1. Ancho configurable y alto automático para que no se deforme; se puede reemplazar desde Plantilla V1.
- 🏷️ Sección "Nuestras marcas y fabricantes" con 12 logos incluidos en el tema (`images/brands/*.webp`):
  - 3M, Aritex, Croydon, Evacol, Robusta, Dezega, E.P.I., Positex, Sigmon, Steelpro, Zubi-Ola e Inteimper;
  - recortados y en WebP: pasaron de 428 KB a 68 KB;
  - si la marca existe en WooCommerce, el logo enlaza a sus productos.
- 📍 Cotización inteligente: campo **"Departamento de entrega"** (los 32 departamentos y Bogotá D.C.) antes de la ciudad. Se incluye en el mensaje de WhatsApp.

### 🔁 Cambiado
- 📝 Nota de la tabla de descuentos: "Categoría Ofertas: 5 – 10 % de descuento adicional".
- 📐 La sección **Ofertas** ocupa todo el ancho, como Categorías.
- 📞 En la barra de menú, el teléfono va al final (después de Ofertas y Marcas).

### 🐛 Corregido
- 🦶 Footer en V1: la ubicación, el correo y "Disponibilidad" no se leían, porque traían colores oscuros escritos en el widget. El copyright ahora es más grande y claro.

## [1.3.0] - 2026-10-28

### ✨ Añadido
- 🧭 Plantilla V1, barra de menú propia (reemplaza el menú y el "Header Bar" de Martfury):
  - "Todas las categorías", teléfono, Ofertas y Marcas;
  - enlaces configurables, con enlaces especiales `{ofertas}`, `{marcas}` y `{categorias}`.
- 🗂️ Página de categorías:
  - plantilla "Categorías (TeDotamos V1)": todas las categorías con sus subcategorías;
  - botón "Crear página Categorías" en Apariencia → TeDotamos → Plantilla V1.
- 🏷️ Sección **Ofertas** en la portada, con los productos de la categoría Ofertas y su % de descuento. "Ver todos los productos" lleva a la categoría. Incluye el botón "Crear categoría Ofertas".
- 🤖 Cotización inteligente: bot SVG animado (respeta "reducir movimiento") y botón "Cotizar por WhatsApp".
- 💬 Cada botón de WhatsApp envía un mensaje propio de su sección (editable). El número se configura una sola vez.
- ☑️ Las categorías de la portada se eligen con casillas (ninguna = todas).

### 🔁 Cambiado
- 🛒 "Comprar ahora" → **"Ir a la tienda"**. Los enlaces de la portada que iban a la tienda llevan a la página de categorías.
- 🏢 "Comprar para empresa" abre WhatsApp.
- 📊 Tabla de descuentos por volumen:
  - 1–5 → 30 %, 6–48 → 35 %, 49–200 → 40 %, más de 200 → "Contáctanos" (WhatsApp);
  - nota "Categoría Ofertas: 4 % de descuento adicional";
  - columnas configurables.
- ⭐ "Productos destacados" muestra los más vendidos.
- 📐 Las categorías de la portada ocupan todo el ancho (antes quedaban amontonadas a la izquierda).
- 💼 "¿Necesitas una cotización?" → **"Cotización personalizada"**, con botón a WhatsApp.
- 🔄 Los valores guardados que seguían siendo los viejos por defecto pasan a los nuevos. Lo que se había editado a mano se respeta.

### 🐛 Corregido
- 📏 En las tarjetas de producto de la portada, el botón "Ver producto" ya no se sale del borde.

## [1.2.1] - 2026-10-27

### 🐛 Corregido
- 🔄 Actualizaciones: la versión nueva aparece aunque la revisión de WordPress no llegue a consultar GitHub (por ejemplo, si falla la conexión con WordPress.org desde el hosting). Antes la página mostraba "Hay una versión nueva en GitHub", pero no aparecía el botón "Actualizar".

### ✨ Añadido
- 🩺 Sección "Diagnóstico de actualizaciones" en Apariencia → TeDotamos → Actualizaciones.

## [1.2.0] - 2026-10-27

### 🐛 Corregido
- 🛒 Mini carrito del header y panel móvil:
  - las miniaturas tienen ancho fijo y el texto de los productos queda alineado;
  - los botones "Ver carrito" y "Finalizar compra" van a todo el ancho, uno debajo del otro, con el texto centrado.

## [1.1.5] - 2026-10-27

### ✨ Añadido
- 🎨 Las personalizaciones del plugin "Martfury Custom" 1.0.37 se integran directamente en el tema:
  - CSS en `css/tedotamos.css`, cargado después de WooCommerce, Elementor y los colores del Customizer;
  - botón "Pagar ahora" en productos simples y variables;
  - carrito: cupón en su propio formulario, miniaturas pequeñas y placeholder "Codigo Postal".
- 🔌 Si el plugin "Martfury Custom" sigue activo, el tema anula sus hooks y muestra un aviso para borrarlo.

### 🔁 Cambiado
- 📝 `readme.txt` pasa a `README.md`, y el historial de cambios a este `CHANGELOG.md`.

## [1.1.4] - 2026-10-27

### 🔁 Cambiado
- 📝 Readme propio de TeDotamos con iconos (antes era el de Martfury).
- 🧰 La descripción del tema en Apariencia → Temas lleva iconos.
- 🏷️ `npm run push-v` también actualiza la versión del readme.

## [1.1.3] - 2026-10-27

- 📦 Nueva publicación sin cambios de código.

## [1.1.2] - 2026-10-27

### ✨ Añadido
- 📦 Copia automática de la configuración del Customizer de Martfury al activar el tema.
- ⚙️ Pestaña "Migración" con los botones "Copiar configuración desde Martfury" y "Restaurar copia anterior".
- 🧹 Después de la copia, limpia la caché de estilos del tema y purga LiteSpeed.

## [1.1.1] - 2026-10-27

### ✨ Añadido
- 🚀 Comando `npm run push-v` para publicar versiones.

### 🔁 Cambiado
- 🏷️ El workflow de releases acepta tags `X.Y.Z` y `vX.Y.Z`.

## [1.1.0] - 2026-10-27

### ✨ Añadido
- 🔄 Actualizaciones desde GitHub Releases (Update URI).
- ⚙️ Página Apariencia → TeDotamos (Actualizaciones, General, Información).
- 🔔 Aviso en el escritorio cuando hay una versión nueva.

## [1.0.0] - 2026-10-26

### 🎉 Primera versión
- Copia independiente de Martfury 3.4.4.
