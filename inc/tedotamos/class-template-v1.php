<?php
/**
 * TeDotamos: plantilla V1 (diseño TeDotamos 2026).
 *
 * - Estilo propio en todo el sitio (css/templates/v1.css), con el color principal configurable.
 * - Fuerza en Martfury el header con barra de menú (layout 1), sin la barra superior ni la
 *   promoción de Martfury (V1 pinta su propia barra superior).
 * - Portada propia (templates/v1/front-page.php) en lugar de la de Elementor.
 *
 * Todo el contenido se edita en Apariencia → TeDotamos → Plantilla V1. Los campos se definen
 * en schema(): de ahí salen el formulario, los valores por defecto y la validación.
 *
 * @package TeDotamos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TeDotamos_Template_V1 {

	const OPTION = 'tedotamos_v1';

	/** Plantilla de página "Categorías (TeDotamos V1)" (templates/v1/categories.php). */
	const CATEGORIES_TEMPLATE = 'tedotamos-categorias.php';

	/**
	 * Campos configurables, agrupados por sección.
	 * Listas (textarea "lines"): un elemento por línea, columnas separadas por "|".
	 */
	public static function schema() {
		return array(
			'Estilo'            => array(
				'primary_color' => array( 'type' => 'color', 'label' => 'Color principal', 'default' => '#f57c00' ),
				'dark_color'    => array( 'type' => 'color', 'label' => 'Color oscuro (barra superior, footer)', 'default' => '#1b1d22' ),
				'logo'          => array( 'type' => 'image', 'label' => 'Logo del header', 'default' => '', 'help' => 'Vacío = logo TeDotamos del tema (images/logo/tedotamos-td26.webp). Reemplaza al del Customizer mientras V1 esté activa.' ),
				'logo_width'    => array( 'row' => 'logo', 'short' => 'Computador (px)', 'row_label' => 'Ancho del logo', 'type' => 'number', 'label' => 'Ancho del logo (px)', 'default' => 230, 'min' => 80, 'max' => 400, 'help' => 'El alto se ajusta solo para no deformarlo.' ),
				'logo_mobile_width' => array( 'row' => 'logo', 'short' => 'Celular (px)', 'type' => 'number', 'label' => 'Ancho del logo en móvil (px)', 'default' => 160, 'min' => 60, 'max' => 300, 'help' => 'Header de la versión móvil de Martfury. Reemplaza al "logo móvil" del Customizer mientras V1 esté activa.' ),
			),
			'WhatsApp'          => array(
				'quote_whatsapp' => array( 'type' => 'phone', 'label' => 'Número (con indicativo, solo números)', 'default' => '573212151598', 'help' => 'Lo usan todos los botones de WhatsApp de la portada. Cada botón tiene su propio mensaje, en su sección.' ),
			),
			'Tienda'            => array(
				'categories_page_text' => array( 'type' => 'textarea', 'label' => 'Página de categorías: texto del banner', 'default' => "¡Todo lo que necesitas para tu empresa, en un solo lugar!\n\n👇 ¡Explora nuestras categorías y encuentra las mejores opciones para ti!", 'help' => 'Una línea en blanco separa párrafos. Si la página tiene contenido escrito en el editor, se usa ese contenido en su lugar.' ),
				'catalog_nav'      => array(
					'type'    => 'select',
					'label'   => 'Navegación del catálogo',
					'default' => 'infinite',
					'choices' => array(
						'infinite' => 'Scroll infinito (carga más productos al llegar al final)',
						'numbers'  => 'Números de página',
						''         => 'La del Customizer de Martfury',
					),
					'help'    => 'Tienda, categorías, marcas y búsqueda.',
				),
				'catalog_per_page' => array( 'type' => 'number', 'label' => 'Productos por página (tienda, categorías, marcas y búsqueda)', 'default' => 24, 'min' => 0, 'max' => 100, 'help' => 'Con más productos por página la tienda tarda mucho en cargar (con todos, 182, el servidor tardaba 24 s). 0 = usar el valor del Customizer de Martfury.' ),
			),
			'Checkout · Términos y condiciones' => array(
				'terms_enabled'   => array( 'type' => 'checkbox', 'label' => 'Pedir que acepten los términos y condiciones para hacer el pedido', 'default' => 1, 'help' => 'Casilla obligatoria en Finalizar compra, después de los métodos de pago y antes del botón "Realizar el pedido". Sin marcarla no se puede hacer el pedido.' ),
				'terms_page'      => array( 'type' => 'page', 'label' => 'Página de términos y condiciones', 'default' => 0, 'help' => 'Se abre en otra pestaña desde el enlace de la casilla. Automática = la de WooCommerce (Ajustes → Avanzado) o, si no hay, la página /terminos-y-condiciones/. Tiene prioridad sobre la de WooCommerce mientras V1 esté activa.' ),
				'terms_label'     => array( 'row' => 'termstxt', 'short' => 'Texto de la casilla', 'row_label' => 'Textos de la casilla y el enlace', 'type' => 'text', 'label' => 'Texto de la casilla', 'default' => 'He leído y acepto los términos y condiciones' ),
				'terms_link_text' => array( 'row' => 'termstxt', 'short' => 'Texto del enlace', 'type' => 'text', 'label' => 'Texto del enlace', 'default' => 'Ver términos y condiciones', 'help' => 'Vacío = sin enlace.' ),
			),
			'Aviso de cookies'  => array(
				'cookies_enabled'     => array( 'type' => 'checkbox', 'label' => 'Mostrar el aviso de cookies a quien no lo ha aceptado', 'default' => 1, 'help' => 'Barra fija abajo en todas las páginas. Al pulsar "Aceptar" no vuelve a salir en ese navegador durante un año. Es informativo: no bloquea los píxeles (Meta, Google Ads) antes de aceptar.' ),
				'cookies_title'       => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Usamos cookies 🍪', 'help' => 'Vacío = sin título.' ),
				'cookies_text'        => array( 'type' => 'textarea', 'label' => 'Descripción', 'default' => 'Usamos cookies propias y de terceros para que la tienda funcione, recordar tu carrito, analizar el uso del sitio y mostrarte publicidad relevante. Al continuar navegando o pulsar "Aceptar", aceptas su uso.' ),
				'cookies_accept_text' => array( 'row' => 'ckbtn', 'short' => 'Botón aceptar: texto', 'row_label' => 'Botones del aviso', 'type' => 'text', 'label' => 'Botón aceptar: texto', 'default' => 'Aceptar' ),
				'cookies_policy_text' => array( 'row' => 'ckbtn', 'short' => 'Botón de la política: texto', 'type' => 'text', 'label' => 'Botón de la política: texto', 'default' => 'Ver política de cookies', 'help' => 'Vacío = sin botón.' ),
				'cookies_page'        => array( 'row' => 'ckbtn', 'short' => 'Botón de la política: página', 'type' => 'page', 'label' => 'Botón de la política: página', 'default' => 0, 'help' => 'Se abre en otra pestaña. Automática = la página /politica-de-cookies/ o, si no existe, la política de privacidad de WordPress (Ajustes → Privacidad).' ),
			),
			'Barra superior'    => array(
				'topbar_enabled' => array( 'type' => 'checkbox', 'label' => 'Mostrar la barra superior', 'default' => 1 ),
				'topbar_items'   => array(
					'type'    => 'lines',
					'label'   => 'Elementos',
					'help'    => 'Una línea por elemento: <code>icono|texto|enlace (opcional)</code>.',
					'default' => "truck|Envíos a todo el país y el mundo|\nshield|Garantía de satisfacción|\nbuilding|Ventas corporativas|",
				),
			),
			'Barra de menú'     => array(
				'nav_enabled' => array( 'type' => 'checkbox', 'label' => 'Usar esta barra en lugar del menú y el "Header Bar" de Martfury', 'default' => 1 ),
				'nav_hotline' => array( 'type' => 'text', 'label' => 'Teléfono', 'default' => '(+57) 321 2151598', 'help' => 'Vacío = no se muestra.' ),
				'nav_items'   => array(
					'type'    => 'lines',
					'label'   => 'Enlaces',
					'help'    => 'Una línea por enlace: <code>texto|enlace</code>. Enlaces especiales: <code>{ofertas}</code> (categoría Ofertas), <code>{marcas}</code> (sección de marcas de la portada), <code>{categorias}</code> (página de categorías).',
					'default' => "Ofertas|{ofertas}\nMarcas|{marcas}",
				),
			),
			'Menú de categorías' => array(
				'dcats_enabled'  => array( 'type' => 'checkbox', 'label' => 'Computador: en el desplegable "Categorías" del header, mostrar todas las categorías con su ícono (y sus subcategorías al pasar el ratón), en lugar del menú "Comprar por departamento"', 'default' => 1 ),
				'mcats_enabled'  => array( 'type' => 'checkbox', 'label' => 'Celular: en el panel "Categoría" del menú inferior del celular, mostrar todas las categorías (como la página de categorías) con su ícono, en lugar del menú de Martfury', 'default' => 1, 'help' => 'El ícono de cada categoría se elige solo según el nombre; se puede cambiar en Productos → Categorías → Editar → "Ícono (TeDotamos)".' ),
				'cats_hide_empty' => array( 'type' => 'checkbox', 'label' => 'No mostrar categorías sin productos', 'default' => 1, 'help' => 'En el desplegable del header, el menú del celular, la página de categorías y la portada. Desmarcada, salen también las vacías.' ),
				'cats_order'     => array(
					'type'    => 'select',
					'label'   => 'Orden de las categorías principales',
					'default' => 'menu',
					'choices' => array(
						'menu'      => 'El de Productos → Categorías (arrastrando)',
						'name'      => 'Nombre A → Z',
						'name_desc' => 'Nombre Z → A',
						'count'     => 'Más productos primero',
						'newest'    => 'Más nuevas primero',
						'custom'    => 'Personalizado (lo defines abajo arrastrando)',
					),
					'help'    => 'Desplegable del header, menú del celular, página de categorías y portada (si no eliges categorías a mano). Con la primera opción se ordenan arrastrando en Productos → Categorías.',
				),
				'cats_custom'    => array( 'type' => 'catsort', 'label' => 'Orden personalizado de las categorías principales', 'default' => array(), 'help' => 'Se usa cuando el orden de arriba es «Personalizado». Arrastra para ordenar; las categorías nuevas que no estén en la lista salen al final.' ),
				'mcats_title'    => array( 'type' => 'text', 'label' => 'Título del panel', 'default' => 'Categorías', 'help' => 'Enlaza a la página de categorías.' ),
				'mcats_children' => array( 'type' => 'checkbox', 'label' => 'Mostrar las subcategorías (se despliegan al tocar la categoría)', 'default' => 1 ),
			),
			'Portada'           => array(
				'home_enabled' => array( 'type' => 'checkbox', 'label' => 'Usar la portada V1 (reemplaza la portada de Elementor mientras V1 esté activa)', 'default' => 1 ),
			),
			'Banners'           => array(
				'banner_color_1'  => array( 'row' => 'grad', 'short' => 'Color inicial', 'row_label' => 'Degradado de los banners (todos: slides de la portada, página de categorías, categorías y marcas)', 'row_help' => 'Con imagen de fondo, es el color del degradado oscuro que se pone encima para que se lea el texto.', 'type' => 'color', 'label' => 'Degradado de los banners: color inicial', 'default' => '#111317' ),
				'banner_color_2'  => array( 'row' => 'grad', 'short' => 'Color final', 'type' => 'color', 'label' => 'Degradado de los banners: color final', 'default' => '#2d3037' ),
				'banner_inherit'  => array( 'type' => 'checkbox', 'label' => 'Si la categoría no tiene imagen de banner, usar la de su categoría padre (y si tampoco, la del padre del padre, y así hasta encontrar una)', 'default' => 1, 'help' => 'Si ninguna tiene imagen, el banner usa el degradado de arriba.' ),
				'hero_pad_top'    => array( 'row' => 'padhero', 'short' => 'Arriba · computador', 'row_label' => 'Slider de la portada: espacio interior (px)', 'type' => 'number', 'label' => 'Slider de la portada: espacio arriba (px, computador)', 'default' => 56, 'min' => 0, 'max' => 300 ),
				'hero_pad_bottom' => array( 'row' => 'padhero', 'short' => 'Abajo · computador', 'type' => 'number', 'label' => 'Slider de la portada: espacio abajo (px, computador)', 'default' => 56, 'min' => 0, 'max' => 300 ),
				'hero_pad_top_m'  => array( 'row' => 'padhero', 'short' => 'Arriba · celular', 'type' => 'number', 'label' => 'Slider de la portada: espacio arriba (px, celular)', 'default' => 40, 'min' => 0, 'max' => 300 ),
				'hero_pad_bottom_m' => array( 'row' => 'padhero', 'short' => 'Abajo · celular', 'type' => 'number', 'label' => 'Slider de la portada: espacio abajo (px, celular)', 'default' => 96, 'help' => 'Deja sitio a los puntos del slider.', 'min' => 0, 'max' => 300 ),
				'banner_pad_top'  => array( 'row' => 'padban', 'short' => 'Arriba · computador', 'row_label' => 'Demás banners (categorías, marcas y página de categorías): espacio interior (px)', 'type' => 'number', 'label' => 'Demás banners (categorías, marcas, página de categorías): espacio arriba (px, computador)', 'default' => 44, 'min' => 0, 'max' => 300 ),
				'banner_pad_bottom' => array( 'row' => 'padban', 'short' => 'Abajo · computador', 'type' => 'number', 'label' => 'Demás banners: espacio abajo (px, computador)', 'default' => 44, 'min' => 0, 'max' => 300 ),
				'banner_pad_top_m' => array( 'row' => 'padban', 'short' => 'Arriba · celular', 'type' => 'number', 'label' => 'Demás banners: espacio arriba (px, celular)', 'default' => 44, 'min' => 0, 'max' => 300 ),
				'banner_pad_bottom_m' => array( 'row' => 'padban', 'short' => 'Abajo · celular', 'type' => 'number', 'label' => 'Demás banners: espacio abajo (px, celular)', 'default' => 44, 'min' => 0, 'max' => 300 ),
			),
			'Portada · Hero'    => array(
				'hero_enabled'  => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'hero_seo_title' => array( 'type' => 'text', 'label' => 'Título principal (H1) para SEO', 'default' => 'Todo para dotar y equipar tu empresa', 'help' => 'No se ve en la página: es el H1 que leen Google y los lectores de pantalla, así no depende del slide que vaya primero. Los títulos de los slides pasan a H2. Vacío = el título del primer slide es el H1.' ),
				'hero_items'    => array( 'type' => 'hero_items', 'label' => 'Slides', 'default' => self::default_hero_items(), 'help' => 'Cada slide tiene su imagen de fondo, su texto y sus botones. Arrastra o usa ↑ ↓ para cambiar el orden; si el «Título principal (H1) para SEO» está vacío, el título del primero es el H1 de la portada. Imagen recomendada: 1920×800 px, con lo importante del lado contrario al texto. Enlaces: una URL, <code>whatsapp</code> (mensaje de abajo), <code>{tienda}</code>, <code>{ofertas}</code> o <code>{marcas}</code>.' ),
				'hero_interval' => array( 'type' => 'number', 'label' => 'Segundos por slide', 'default' => 6, 'min' => 3, 'max' => 20 ),
				'hero_wa_text'  => array( 'type' => 'textarea', 'label' => 'Mensaje de WhatsApp de los botones con enlace «whatsapp»', 'default' => 'Hola, quiero comprar para mi empresa. ¿Me pueden asesorar con una cotización?' ),
				'hero_image'    => array( 'type' => 'image', 'label' => 'Imagen de fondo (página de categorías)', 'default' => '', 'help' => 'Fondo del encabezado de la página de categorías. La portada usa los slides de arriba.' ),
			),
			'Portada · Descuentos por volumen' => array(
				'volume_enabled'   => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'volume_title'     => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Compras por volumen,' ),
				'volume_highlight' => array( 'type' => 'text', 'label' => 'Título (parte resaltada)', 'default' => 'mayores descuentos' ),
				'volume_b2c_title' => array( 'row' => 'b2c', 'short' => 'Título', 'row_label' => 'B2C', 'type' => 'text', 'label' => 'B2C: título', 'default' => 'B2C – Personas' ),
				'volume_b2c_text'  => array( 'row' => 'b2c', 'short' => 'Texto', 'type' => 'text', 'label' => 'B2C: texto', 'default' => 'Descuentos según cantidad' ),
				'volume_b2b_title' => array( 'row' => 'b2b', 'short' => 'Título', 'row_label' => 'B2B', 'type' => 'text', 'label' => 'B2B: título', 'default' => 'B2B – Empresas' ),
				'volume_b2b_text'  => array( 'row' => 'b2b', 'short' => 'Texto', 'type' => 'text', 'label' => 'B2B: texto', 'default' => 'Desde 30% en adelante' ),
				'volume_headers'   => array( 'type' => 'text', 'label' => 'Encabezados de la tabla', 'default' => 'Descuentos por cantidad|Descuento', 'help' => 'Separados por <code>|</code>; las filas deben tener las mismas columnas.' ),
				'volume_rows'      => array(
					'type'    => 'lines',
					'label'   => 'Filas',
					'help'    => 'Una fila por línea, columnas separadas por <code>|</code>. Un enlace se escribe <code>[texto](url)</code>; con <code>[texto](whatsapp)</code> abre WhatsApp con el mensaje de abajo. ⚠️ Verificar que coincida con las reglas reales de descuento.',
					'default' => "1 a 5 unidades|30 %\n6 a 48 unidades|35 %\n49 a 200 unidades|40 %\nMás de 200 unidades|[Contáctanos](whatsapp)",
				),
				'volume_note'      => array( 'type' => 'text', 'label' => 'Nota bajo la tabla', 'default' => 'Categoría Ofertas: 5 – 10 % de descuento adicional.' ),
				'volume_wa_text'   => array( 'type' => 'textarea', 'label' => 'Mensaje de WhatsApp', 'default' => 'Hola, quiero comprar más de 200 unidades. ¿Me pueden dar una cotización?' ),
			),
			'Portada · Beneficios' => array(
				'benefits_enabled' => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'benefits_items'   => array(
					'type'    => 'lines',
					'label'   => 'Elementos',
					'help'    => 'Una línea por elemento: <code>icono|título|texto</code>.',
					'default' => "card|Medios de pago|Transferencia · Consignación · Wompi · Llave\ncredit|Créditos personales|Sistecrédito · Addi · Suma+Play · Compra ahora, paga después Bancolombia\ntruck|Envíos|A todo el país y el mundo\nshield|Garantía de satisfacción|Tu compra protegida",
				),
			),
			'Portada · Categorías' => array(
				'categories_enabled'  => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'categories_title'    => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Categorías principales' ),
				'categories_selected' => array( 'type' => 'terms', 'taxonomy' => 'product_cat', 'label' => 'Categorías a mostrar', 'default' => array(), 'help' => 'Ninguna marcada = todas las categorías principales, en su orden.' ),
				'categories_count'    => array( 'type' => 'number', 'label' => 'Máximo', 'default' => 0, 'min' => 0, 'max' => 50, 'help' => '0 = sin límite.' ),
			),
			'Portada · Ofertas' => array(
				'offers_enabled'  => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'offers_title'    => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Ofertas' ),
				'offers_category' => array( 'type' => 'term', 'taxonomy' => 'product_cat', 'label' => 'Categoría de ofertas', 'default' => 'ofertas', 'help' => 'Si la categoría no existe o está vacía, la sección no se muestra.' ),
				'offers_count'    => array( 'type' => 'number', 'label' => 'Cantidad', 'default' => 6, 'min' => 1, 'max' => 24, 'help' => 'En computador caben 6 por fila: con más se hace una segunda fila.' ),
			),
			'Portada · Productos' => array(
				'products_enabled' => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'products_title'   => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Productos destacados' ),
				'products_source'  => array(
					'type'    => 'select',
					'label'   => 'Productos',
					'default' => 'best_selling',
					'choices' => array(
						'best_selling' => 'Más vendidos',
						'featured'     => 'Destacados (estrella en WooCommerce)',
						'sale'         => 'En oferta',
						'latest'       => 'Más recientes',
					),
					'help'    => 'Si no hay productos de ese tipo, se muestran los más recientes.',
				),
				'products_count'   => array( 'type' => 'number', 'label' => 'Cantidad', 'default' => 6, 'min' => 1, 'max' => 6, 'help' => 'Máximo 6 (una fila en computador).' ),
			),
			'Portada · Cotización inteligente' => array(
				'quote_enabled'  => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'quote_kicker'   => array( 'type' => 'text', 'label' => 'Antetítulo', 'default' => 'B2B · Empresas · Cotizaciones' ),
				'quote_title'    => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Cotización inteligente' ),
				'quote_text'     => array( 'type' => 'textarea', 'label' => 'Texto', 'default' => 'Dinos qué necesitas, cantidades y ciudad. Te ayudamos a armar tu pedido.' ),
				'quote_bullets'  => array( 'type' => 'lines', 'label' => 'Puntos', 'help' => 'Uno por línea.', 'default' => "Responde tus preguntas\nTe sugiere productos\nTe entrega una cotización personalizada" ),
				'quote_btn_text' => array( 'type' => 'text', 'label' => 'Botón de WhatsApp: texto', 'default' => 'Cotizar por WhatsApp' ),
				'quote_wa_text'  => array( 'type' => 'textarea', 'label' => 'Botón de WhatsApp: mensaje', 'default' => 'Hola, quiero una cotización. ¿Me ayudan a armar mi pedido?' ),
				'quote_bot'      => array( 'type' => 'checkbox', 'label' => 'Mostrar el bot animado', 'default' => 1 ),
			),
			'Portada · Marcas'  => array(
				'brands_enabled' => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'brands_title'   => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Nuestras marcas y fabricantes' ),
				'brands_items'   => array( 'type' => 'brand_items', 'label' => 'Logos', 'default' => self::default_brand_items(), 'help' => 'Cada logo lleva a la página de su marca en la tienda (o a otra URL). Arrastra las filas para cambiar el orden. "Restaurar los del tema" vuelve a los logos incluidos en el tema.' ),
				'brands_count'   => array( 'type' => 'number', 'label' => 'Cantidad máxima', 'default' => 30, 'min' => 1, 'max' => 30, 'help' => 'Se muestran los primeros de la lista.' ),
			),
			'Portada · Cotización personalizada' => array(
				'cta_enabled'   => array( 'type' => 'checkbox', 'label' => 'Mostrar', 'default' => 1 ),
				'cta_title'     => array( 'type' => 'text', 'label' => 'Título', 'default' => 'Cotización personalizada' ),
				'cta_text'      => array( 'type' => 'textarea', 'label' => 'Texto', 'default' => 'Te asesoramos y te damos la mejor solución para tu empresa o negocio.' ),
				'cta_btn_text'  => array( 'row' => 'ctabtn', 'short' => 'Texto', 'row_label' => 'Botón', 'type' => 'text', 'label' => 'Botón: texto', 'default' => 'Cotizar por WhatsApp' ),
				'cta_btn_url'   => array( 'row' => 'ctabtn', 'short' => 'Enlace', 'type' => 'url', 'label' => 'Botón: enlace', 'default' => '', 'help' => 'Vacío = WhatsApp con el mensaje de abajo.' ),
				'cta_wa_text'   => array( 'type' => 'textarea', 'label' => 'Botón: mensaje de WhatsApp', 'default' => 'Hola, quiero una cotización personalizada para mi empresa.' ),
				'cta_features'  => array( 'type' => 'lines', 'label' => 'Características', 'help' => 'Una por línea: <code>icono|texto</code>.', 'default' => "headset|Atención personalizada\nshield|Asesoría técnica\ncart|Precios especiales por volumen" ),
			),
		);
	}

	/**
	 * Valores por defecto de versiones anteriores. Si lo guardado sigue siendo el valor viejo
	 * (nadie lo editó), se usa el nuevo por defecto; lo que el usuario cambió se respeta.
	 */
	const OLD_DEFAULTS = array(
		'offers_count'    => array( 8 ),
		'hero_btn1_text'  => array( 'Comprar ahora' ),
		'volume_rows'     => array( "1 a 5|15 %|Compra directa|Medios habilitados\n6 a 24|20 %|Compra directa|Medios habilitados\n25 a 60|35 %|Cotización revisada|Transferencia anticipada\n61 o más|40 %|Cotización autorizada|Transferencia anticipada" ),
		'categories_count' => array( 6 ),
		'products_source' => array( 'featured' ),
		'cta_title'       => array( '¿Necesitas una cotización?' ),
		'cta_btn_text'    => array( 'Solicitar cotización' ),
		'quote_whatsapp'  => array( '' ),
		'volume_note'     => array( 'Categoría Ofertas: 4 % de descuento adicional.' ),
		'brands_count'    => array( 10, 12 ),
		'benefits_items'  => array( "card|Medios de pago|Transferencia · Consignación · Wompi · Llave\ncredit|Créditos personales|Sistecrédito · Addi · Suma+Play · Compra ahora, paga después Bancolombia\ntruck|Envíos|A todo el país y el mundo\nshield|Garantía de satisfacción|Tu compra protegida\nbuilding|Ventas corporativas|Soluciones a la medida de tu empresa" ),
	);

	// ------------------------------------------------------------------ opciones

	public static function fields() {
		return array_merge( ...array_values( self::schema() ) );
	}

	public static function get( $key ) {
		static $values = null;
		if ( null === $values ) {
			$defaults = wp_list_pluck( self::fields(), 'default' );
			$saved    = (array) get_option( self::OPTION, array() );
			foreach ( self::OLD_DEFAULTS as $old_key => $old_values ) {
				if ( array_key_exists( $old_key, $saved ) && in_array( $saved[ $old_key ], $old_values, true ) ) {
					unset( $saved[ $old_key ] );
				}
			}
			// Campo reemplazado: slugs escritos a mano → casillas de categorías.
			if ( ! empty( $saved['categories_slugs'] ) && empty( $saved['categories_selected'] ) ) {
				$saved['categories_selected'] = array_filter( array_map( 'trim', explode( ',', $saved['categories_slugs'] ) ) );
			}
			$values = wp_parse_args( $saved, $defaults );
		}

		return isset( $values[ $key ] ) ? $values[ $key ] : null;
	}

	/**
	 * Lista de un campo "lines": array de arrays de columnas (vacías rellenadas con '').
	 */
	public static function lines( $key, $columns ) {
		$rows = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) self::get( $key ) ) as $line ) {
			if ( '' === trim( $line ) ) {
				continue;
			}
			$rows[] = array_pad( array_map( 'trim', explode( '|', $line, $columns ) ), $columns, '' );
		}

		return $rows;
	}

	public static function sanitize( $input ) {
		$input = (array) $input;
		$clean = array();
		foreach ( self::fields() as $key => $field ) {
			$value = isset( $input[ $key ] ) ? $input[ $key ] : '';
			switch ( $field['type'] ) {
				case 'checkbox':
					$clean[ $key ] = empty( $value ) ? 0 : 1;
					break;
				case 'color':
					$clean[ $key ] = sanitize_hex_color( $value ) ? sanitize_hex_color( $value ) : $field['default'];
					break;
				case 'number':
					$clean[ $key ] = min( $field['max'], max( $field['min'], absint( $value ) ) );
					break;
				case 'url':
				case 'image':
					$clean[ $key ] = esc_url_raw( trim( $value ) );
					break;
				case 'phone':
					$clean[ $key ] = preg_replace( '/\D+/', '', $value );
					break;
				case 'terms':
					$clean[ $key ] = array_values( array_filter( array_map( 'sanitize_title', (array) $value ) ) );
					break;
				case 'brand_items':
					$clean[ $key ] = self::sanitize_brand_items( $value );
					break;
				case 'hero_items':
					$clean[ $key ] = self::sanitize_hero_items( $value );
					break;
				case 'catsort':
					$clean[ $key ] = array_values( array_unique( array_filter( array_map( 'sanitize_title', (array) $value ) ) ) );
					break;
				case 'gallery':
					$clean[ $key ] = array_values( array_filter( array_map( 'esc_url_raw', array_map( 'trim', (array) $value ) ) ) );
					break;
				case 'term':
					$clean[ $key ] = sanitize_title( $value );
					break;
				case 'page':
					$clean[ $key ] = absint( $value );
					break;
				case 'select':
					$clean[ $key ] = isset( $field['choices'][ $value ] ) ? $value : $field['default'];
					break;
				case 'textarea':
				case 'lines':
					$clean[ $key ] = sanitize_textarea_field( $value );
					break;
				default:
					$clean[ $key ] = sanitize_text_field( $value );
			}
		}

		return $clean;
	}

	// ------------------------------------------------------------------ frontend

	public static function init() {
		add_filter( 'martfury_get_option', array( __CLASS__, 'override_martfury_options' ), 20, 2 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 30 );
		add_action( 'martfury_before_header', array( __CLASS__, 'render_topbar' ), 1 );
		add_action( 'wp_head', array( __CLASS__, 'preload_font' ), 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'dequeue_elementor_on_home' ), 999 );
		add_filter( 'template_include', array( __CLASS__, 'front_page_template' ), 100 );
		if ( self::get( 'nav_enabled' ) ) {
			add_action( 'tedotamos_header_nav', array( __CLASS__, 'render_nav' ) );
		}
		if ( self::get( 'mcats_enabled' ) ) {
			add_action( 'tedotamos_mobile_category_menu', array( __CLASS__, 'render_mobile_categories' ) );
		}
		if ( self::get( 'dcats_enabled' ) ) {
			add_filter( 'tedotamos_department_menu', array( __CLASS__, 'department_menu' ) );
		}
		if ( self::get( 'terms_enabled' ) && class_exists( 'WooCommerce' ) ) {
			TeDotamos_Checkout_Terms::init();
		}
		if ( self::get( 'cookies_enabled' ) ) {
			TeDotamos_Cookie_Notice::init();
		}
		// Prioridad 99: la versión móvil de Martfury (Martfury_Mobile, en after_setup_theme:100)
		// registra sus propios filtros de logo después y, con la misma prioridad, ganaba en móvil.
		add_filter( 'martfury_site_logo', array( __CLASS__, 'logo_url' ), 99 );
		add_filter( 'martfury_logo_width', array( __CLASS__, 'logo_width' ), 99 );
		add_filter( 'martfury_logo_height', '__return_zero', 99 ); // alto automático: no deformar el logo
	}

	public static function logo_url() {
		return self::get( 'logo' ) ? self::get( 'logo' ) : get_template_directory_uri() . '/images/logo/tedotamos-td26.webp';
	}

	public static function logo_width() {
		$mobile = function_exists( 'martfury_is_mobile' ) && intval( martfury_is_mobile() );

		return (int) self::get( $mobile ? 'logo_mobile_width' : 'logo_width' );
	}

	/**
	 * Categoría por defecto de WooCommerce, solo si sigue siendo "Sin categorizar". En este sitio
	 * se renombró a una categoría real (p. ej. "Dotación y Vestuario") y no hay que ocultarla.
	 *
	 * @return int[]
	 */
	public static function excluded_default_category() {
		$term = get_term( (int) get_option( 'default_product_cat' ), 'product_cat' );
		if ( ! $term instanceof WP_Term ) {
			return array();
		}
		$is_placeholder = in_array( $term->slug, array( 'uncategorized', 'sin-categorizar', 'sin-categoria' ), true )
			|| preg_match( '/^(sin categor|uncategori)/i', $term->name );

		return $is_placeholder ? array( $term->term_id ) : array();
	}

	/**
	 * Lo que debe existir aunque V1 no esté activa: la plantilla de página de categorías
	 * (para poder crearla antes de cambiar de plantilla) y los botones de configuración inicial.
	 */
	public static function init_always() {
		add_filter( 'theme_page_templates', array( __CLASS__, 'register_page_template' ) );
		add_filter( 'tedotamos_product_ribbons', array( __CLASS__, 'offer_ribbons' ), 10, 2 );
		add_action( 'admin_post_tedotamos_v1_setup', array( __CLASS__, 'handle_setup' ) );
	}

	public static function register_page_template( $templates ) {
		$templates[ self::CATEGORIES_TEMPLATE ] = 'Categorías (TeDotamos V1)';

		return $templates;
	}

	/**
	 * Ajustes de Martfury que V1 necesita, sin tocar los guardados en el Customizer.
	 */
	public static function override_martfury_options( $value, $name ) {
		switch ( $name ) {
			case 'header_layout':
				return '1'; // header + barra de menú con "Todas las categorías"
			case 'topbar':
			case 'promotion':
			case 'custom_header_skin':
				return 0; // V1 pinta su propia barra superior y colores
			case 'custom_color_scheme':
				return 1;
			case 'custom_color':
				return self::get( 'primary_color' );
			case 'footer_skin':
				return 'light'; // el fondo oscuro lo pone v1.css
			case 'font_families_typo':
				return array(); // V1 usa Inter (en el tema): sin Work Sans / Libre Baskerville de Google ni sus preconnect
			case 'logo_sticky':
				return ''; // el header fijo usa el mismo logo de V1
			case 'catalog_nav_type':
				$nav = (string) self::get( 'catalog_nav' );
				return '' !== $nav ? $nav : $value;
			case 'products_per_page_1': // un valor por cada "Catalog Layout" de Martfury
			case 'products_per_page_3':
			case 'products_per_page_10':
			case 'products_per_page_12':
				$per_page = (int) self::get( 'catalog_per_page' );
				return $per_page > 0 ? $per_page : $value;
			case 'navigation_cat_panel_mobile_title':
				return self::get( 'mcats_enabled' ) && self::get( 'mcats_title' ) ? self::get( 'mcats_title' ) : $value;
			case 'header_menu_panel_mobile_title': // panel del botón ☰ (ventana estrecha sin versión móvil)
				return self::get( 'mcats_enabled' ) && self::get( 'mcats_title' ) && ! $value ? self::get( 'mcats_title' ) : $value;
			case 'navigation_cat_panel_mobile_link':
				return self::get( 'mcats_enabled' ) && ! $value ? self::categories_url() : $value;
			case 'footer_newsletter':
				// No mostrar el bloque si su formulario usa un shortcode de un plugin desactivado.
				return self::newsletter_form_ok() ? $value : 0;
		}

		return $value;
	}

	private static function newsletter_form_ok() {
		remove_filter( 'martfury_get_option', array( __CLASS__, 'override_martfury_options' ), 20 );
		$form = (string) martfury_get_option( 'footer_newsletter_form' );
		add_filter( 'martfury_get_option', array( __CLASS__, 'override_martfury_options' ), 20, 2 );

		if ( preg_match_all( '/\[([a-zA-Z0-9_-]+)/', $form, $m ) ) {
			foreach ( $m[1] as $tag ) {
				if ( ! shortcode_exists( $tag ) ) {
					return false;
				}
			}
		}

		return true;
	}

	public static function body_class( $classes ) {
		$classes[] = 'tdt-tpl-v1';
		if ( self::is_v1_front_page() ) {
			$classes[] = 'tdt-v1-home';
		} elseif ( is_page() && self::CATEGORIES_TEMPLATE === get_page_template_slug() ) {
			$classes[] = 'tdt-v1-page';
		}

		return $classes;
	}

	public static function enqueue() {
		$nav_js = get_template_directory() . '/js/v1-nav-feedback.js';
		wp_enqueue_script( 'tedotamos-v1-nav-feedback', get_template_directory_uri() . '/js/v1-nav-feedback.js', array(), filemtime( $nav_js ), true );
		if ( self::get( 'topbar_enabled' ) && count( self::lines( 'topbar_items', 3 ) ) > 1 ) {
			$js = get_template_directory() . '/js/v1-topbar.js';
			wp_enqueue_script( 'tedotamos-v1-topbar', get_template_directory_uri() . '/js/v1-topbar.js', array(), filemtime( $js ), true );
		}
		if ( self::is_v1_front_page() && self::get( 'hero_enabled' ) && count( self::hero_items() ) > 1 ) {
			$js = get_template_directory() . '/js/v1-hero.js';
			wp_enqueue_script( 'tedotamos-v1-hero', get_template_directory_uri() . '/js/v1-hero.js', array(), filemtime( $js ), true );
		}
		$file = get_template_directory() . '/css/templates/v1.css';
		// Inter alojada en el tema (LiteSpeed elimina los enlaces a Google Fonts).
		$fonts = get_template_directory() . '/css/templates/v1-fonts.css';
		wp_enqueue_style( 'tedotamos-v1-fonts', get_template_directory_uri() . '/css/templates/v1-fonts.css', array(), filemtime( $fonts ) );
		wp_enqueue_style( 'tedotamos-v1', get_template_directory_uri() . '/css/templates/v1.css', array( 'martfury' ), filemtime( $file ) );
		wp_add_inline_style(
			'tedotamos-v1',
			sprintf(
				'body.tdt-tpl-v1{--tdt-primary:%1$s;--tdt-dark:%2$s;--mf-primary-color:%1$s;--mf-background-primary-color:%1$s;--mf-border-primary-color:%1$s;--tdt-banner-a:%3$s;--tdt-banner-b:%4$s;--tdt-hero-pt:%5$dpx;--tdt-hero-pb:%6$dpx;--tdt-hero-pt-m:%7$dpx;--tdt-hero-pb-m:%8$dpx;--tdt-banner-pt:%9$dpx;--tdt-banner-pb:%10$dpx;--tdt-banner-pt-m:%11$dpx;--tdt-banner-pb-m:%12$dpx;}',
				self::get( 'primary_color' ),
				self::get( 'dark_color' ),
				self::get( 'banner_color_1' ),
				self::get( 'banner_color_2' ),
				self::get( 'hero_pad_top' ),
				self::get( 'hero_pad_bottom' ),
				self::get( 'hero_pad_top_m' ),
				self::get( 'hero_pad_bottom_m' ),
				self::get( 'banner_pad_top' ),
				self::get( 'banner_pad_bottom' ),
				self::get( 'banner_pad_top_m' ),
				self::get( 'banner_pad_bottom_m' )
			)
		);
	}

	/**
	 * Precarga Inter (subconjunto latino): es la fuente de todo el texto.
	 */
	public static function preload_font() {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/fonts/inter/inter-latin.woff2' )
		);
	}

	/**
	 * La portada V1 es una plantilla propia: no pinta el contenido de Elementor de la página de
	 * inicio, pero Elementor seguía cargando su JS y CSS (unos 60 KB de JS, más fuentes Roboto) y
	 * su JS fallaba ("elementorFrontendConfig is not defined") porque nunca se imprime su
	 * configuración. Se quitan solo en la portada V1. Se deja el CSS del kit (post-8: variables
	 * globales) y Font Awesome (lo usa Martfury).
	 */
	public static function dequeue_elementor_on_home() {
		if ( ! self::is_v1_front_page() ) {
			return;
		}
		foreach ( array( 'elementor-frontend', 'elementor-frontend-modules', 'elementor-webpack-runtime', 'martfury-elementor', 'elementor-pro-frontend', 'pro-elements-handlers' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
		$styles = array( 'elementor-frontend', 'widget-image', 'elementor-gf-local-roboto', 'elementor-gf-local-robotoslab' );
		$post   = get_queried_object_id();
		if ( $post ) {
			$styles[] = 'elementor-post-' . $post;
		}
		foreach ( $styles as $handle ) {
			wp_dequeue_style( $handle );
		}
	}

	public static function render_topbar() {
		if ( ! self::get( 'topbar_enabled' ) ) {
			return;
		}
		$items = self::lines( 'topbar_items', 3 );
		if ( ! $items ) {
			return;
		}
		// En móvil es un slider (js/v1-topbar.js): se ve un elemento a la vez; sin JS, el primero.
		echo '<div class="tdt-topbar"><div class="tdt-container"><ul class="tdt-topbar__items">';
		foreach ( $items as $i => $item ) {
			list( $icon, $text, $url ) = $item;
			$inner = self::icon( $icon ) . '<span>' . esc_html( $text ) . '</span>';
			printf(
				'<li class="tdt-topbar__slide%s">%s</li>',
				0 === $i ? ' is-active' : '',
				$url ? '<a class="tdt-topbar__item" href="' . esc_url( $url ) . '">' . $inner . '</a>' : '<span class="tdt-topbar__item">' . $inner . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}
		echo '</ul></div></div>';
	}

	// ------------------------------------------------------------------ hero de la portada (slides)

	/** Campos de un slide del hero. */
	const HERO_ITEM = array(
		'image'     => '',
		'align'     => 'left',
		'kicker'    => '',
		'title'     => '',
		'text'      => '',
		'btn1_text' => '',
		'btn1_link' => '',
		'btn2_text' => '',
		'btn2_link' => '',
		'side'      => '',
	);

	const HERO_ALIGN = array(
		'left'   => 'Texto a la izquierda',
		'center' => 'Texto al centro',
		'right'  => 'Texto a la derecha',
	);

	/** Etiquetas permitidas en el título de un slide (en línea: sin párrafos ni bloques). */
	public static function hero_title_tags() {
		$attrs = array(
			'class' => true,
			'style' => true,
		);

		return array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'u'      => array(),
			's'      => array(),
			'del'    => array(),
			'sup'    => array(),
			'sub'    => array(),
			'br'     => array(),
			'span'   => $attrs,
			'mark'   => $attrs,
			'a'      => array_merge( $attrs, array( 'href' => true, 'target' => true, 'rel' => true ) ),
		);
	}

	public static function theme_hero_image( $file ) {
		return get_template_directory_uri() . '/images/hero/' . rawurlencode( $file );
	}

	/**
	 * Slides por defecto: el primero con el texto y la primera imagen que tenía el hero antes de los slides
	 * (lo guardado en los campos hero_* de 1.5.25 o anteriores, si existe), y los de temporada del tema.
	 */
	public static function default_hero_items() {
		$saved  = (array) get_option( self::OPTION, array() );
		$legacy = function ( $key, $default ) use ( $saved ) {
			return isset( $saved[ $key ] ) && '' !== $saved[ $key ] ? $saved[ $key ] : $default;
		};
		$images = isset( $saved['hero_slides'] ) ? $saved['hero_slides'] : array();
		$images = array_values( array_filter( array_map( 'trim', is_string( $images ) ? preg_split( '/\r\n|\r|\n/', $images ) : (array) $images ) ) ); // 1.4.11 guardaba una URL por línea
		$btn1   = $legacy( 'hero_btn1_text', 'Ir a la tienda' );

		return array(
			array_merge(
				self::HERO_ITEM,
				array(
					'image'     => $images ? $images[0] : self::theme_hero_image( 'hero-1-operarios.webp' ),
					'kicker'    => $legacy( 'hero_kicker', 'Industria · Empresas · Negocios · Personas' ),
					'title'     => esc_html( $legacy( 'hero_title', 'Todo para dotar' ) ) . ' <span class="tdt-accent">' . esc_html( $legacy( 'hero_highlight', 'y equipar tu empresa' ) ) . '</span>',
					'text'      => '<p>' . esc_html( $legacy( 'hero_text', 'Productos de calidad, marcas confiables y los mejores precios en dotación, seguridad industrial, EPP, maquinaria, herramientas, insumos y mucho más.' ) ) . '</p>',
					'btn1_text' => 'Comprar ahora' === $btn1 ? 'Ir a la tienda' : $btn1,
					'btn1_link' => $legacy( 'hero_btn1_url', '{tienda}' ),
					'btn2_text' => $legacy( 'hero_btn2_text', 'Comprar para empresa' ),
					'btn2_link' => $legacy( 'hero_btn2_url', 'whatsapp' ),
					'side'      => $legacy( 'hero_side_text', 'Tu seguridad y la de tu equipo empieza aquí' ),
				)
			),
			array_merge(
				self::HERO_ITEM,
				array(
					'image'     => self::theme_hero_image( 'hero-2-fin-de-ano.webp' ),
					'kicker'    => 'Prepárate para fin de año',
					'title'     => 'Dotación empresarial <span class="tdt-accent">directa de fábrica</span>',
					'text'      => '<p><strong>Descuentos al por mayor</strong> y pago con <strong>Crédito fácil: Sistecrédito y Addi</strong>.</p>',
					'btn1_text' => 'Cotiza ahora',
					'btn1_link' => 'whatsapp',
					'btn2_text' => 'Ir a la tienda',
					'btn2_link' => '{tienda}',
				)
			),
			array_merge(
				self::HERO_ITEM,
				array(
					'image'     => self::theme_hero_image( 'hero-3-ofertas.webp' ),
					'align'     => 'right',
					'kicker'    => '35 % y 40 % de descuento',
					'title'     => 'Ofertas <span class="tdt-accent">especiales</span>',
					'text'      => '<p>En dotación y vestuario empresarial.</p>',
					'btn1_text' => 'Ver ofertas',
					'btn1_link' => '{ofertas}',
				)
			),
			array_merge(
				self::HERO_ITEM,
				array(
					'image'  => self::theme_hero_image( 'hero-4-navidad.webp' ),
					'kicker' => 'Felices fiestas',
					'title'  => 'Que esta <span class="tdt-accent">Navidad</span>',
					'text'   => '<p>esté llena de amor, paz y prosperidad para ti, tu familia y tu empresa. Y que el Año Nuevo <strong>2027</strong> sea próspero y lleno de bendiciones.</p><p>Les desea: <strong>GRUPSITI SAS | TeDotamos.com</strong></p>',
				)
			),
		);
	}

	/**
	 * Limpia los slides del formulario: [clave => campos]. Se conserva el orden en que llegan; se descartan los
	 * slides sin imagen, título ni texto.
	 */
	public static function sanitize_hero_items( $value ) {
		$out = array();
		foreach ( (array) $value as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$row  = array_merge( self::HERO_ITEM, array_intersect_key( wp_unslash( $row ), self::HERO_ITEM ) );
			$item = array(
				'image'     => esc_url_raw( trim( (string) $row['image'] ) ),
				'align'     => isset( self::HERO_ALIGN[ $row['align'] ] ) ? $row['align'] : 'left',
				'kicker'    => sanitize_text_field( $row['kicker'] ),
				'title'     => trim( wp_kses( (string) $row['title'], self::hero_title_tags() ) ),
				'text'      => trim( wp_kses_post( (string) $row['text'] ) ),
				'btn1_text' => sanitize_text_field( $row['btn1_text'] ),
				'btn1_link' => self::sanitize_hero_link( $row['btn1_link'] ),
				'btn2_text' => sanitize_text_field( $row['btn2_text'] ),
				'btn2_link' => self::sanitize_hero_link( $row['btn2_link'] ),
				'side'      => sanitize_text_field( $row['side'] ),
			);
			if ( '' === $item['image'] && '' === wp_strip_all_tags( $item['title'] ) && '' === wp_strip_all_tags( $item['text'] ) ) {
				continue;
			}
			$out[] = $item;
		}

		return $out;
	}

	/** Enlace de botón: «whatsapp», un enlace especial ({tienda}…) o una URL. */
	private static function sanitize_hero_link( $link ) {
		$link = trim( (string) $link );
		if ( 'whatsapp' === strtolower( $link ) ) {
			return 'whatsapp';
		}
		if ( preg_match( '/^\{[a-z]+\}$/', $link ) ) {
			return $link;
		}

		return esc_url_raw( $link );
	}

	/** Slides guardados (o los por defecto), con todos los campos. */
	public static function hero_items() {
		$items = self::get( 'hero_items' );
		$items = is_array( $items ) && $items ? $items : self::default_hero_items();

		return array_values(
			array_map(
				function ( $item ) {
					return array_merge( self::HERO_ITEM, (array) $item );
				},
				$items
			)
		);
	}

	/** URL de un botón del hero: vacío = tienda (botón 1) o WhatsApp (botón 2). */
	public static function hero_link( $link, $fallback ) {
		$link = '' === trim( (string) $link ) ? $fallback : $link;
		if ( 'whatsapp' === $link ) {
			$wa = self::wa( 'hero_wa_text' );

			return $wa ? $wa : ( self::get( 'quote_enabled' ) ? '#tdt-quote' : self::categories_url() );
		}

		return self::resolve_link( $link );
	}

	private static function hero_button( $text, $link, $fallback, $class ) {
		if ( '' === $text ) {
			return '';
		}
		$url  = self::hero_link( $link, $fallback );
		$icon = 'whatsapp' === ( '' === trim( (string) $link ) ? $fallback : $link ) ? 'building' : 'cart';

		return sprintf(
			'<a class="tdt-btn %s" href="%s"%s>%s%s</a>',
			esc_attr( $class ),
			esc_url( $url ),
			0 === strpos( $url, 'https://wa.me/' ) ? ' target="_blank" rel="noopener"' : '',
			self::icon( $icon ),
			esc_html( $text )
		);
	}

	/**
	 * Hero de la portada: fondos apilados (.tdt-hero__slides), textos apilados (.tdt-hero__panels) y puntos.
	 * js/v1-hero.js alterna los dos a la vez; sin JS queda el primero. H1: el «Título principal (H1) para SEO»
	 * (oculto, .screen-reader-text) y todos los slides en H2; si está vacío, el título del primer slide. La primera imagen carga con prioridad y sin lazy load (es lo primero que se ve).
	 */
	public static function render_hero_home() {
		$items = self::hero_items();
		if ( ! $items ) {
			return;
		}
		$count = count( $items );
		$seo_h1 = trim( (string) self::get( 'hero_seo_title' ) );
		echo '<section class="tdt-hero tdt-hero--home tdt-hero--slides"' . ( $count > 1 ? ' aria-roledescription="carrusel"' : '' ) . '>';
		if ( '' !== $seo_h1 ) {
			echo '<h1 class="screen-reader-text">' . esc_html( $seo_h1 ) . '</h1>';
		}
		echo '<div class="tdt-hero__slides" data-interval="' . (int) self::get( 'hero_interval' ) . '">';
		foreach ( $items as $i => $item ) {
			printf(
				'<div class="tdt-hero__slide tdt-hero__slide--%s%s">%s</div>',
				esc_attr( $item['align'] ),
				0 === $i ? ' is-active' : '',
				$item['image'] ? sprintf(
					'<img class="tdt-hero__bg" src="%s" alt="" aria-hidden="true" decoding="async"%s>',
					esc_url( $item['image'] ),
					0 === $i ? ' fetchpriority="high" data-no-lazy="1"' : ' loading="lazy"'
				) : ''
			);
		}
		echo '</div><div class="tdt-hero__panels">';
		foreach ( $items as $i => $item ) {
			$tag = 0 === $i && '' === $seo_h1 ? 'h1' : 'h2';
			printf( '<div class="tdt-container tdt-hero__inner tdt-hero__panel tdt-hero__panel--%s%s"%s>', esc_attr( $item['align'] ), 0 === $i ? ' is-active' : '', 0 === $i ? '' : ' aria-hidden="true" inert' );
			echo '<div class="tdt-hero__content">';
			if ( '' !== $item['kicker'] ) {
				echo '<p class="tdt-kicker">' . esc_html( $item['kicker'] ) . '</p>';
			}
			if ( '' !== $item['title'] ) {
				printf( '<%1$s class="tdt-hero__title">%2$s</%1$s>', $tag, wp_kses( $item['title'], self::hero_title_tags() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( '' !== $item['text'] ) {
				echo '<div class="tdt-hero__text">' . wpautop( wp_kses_post( $item['text'] ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			$buttons = self::hero_button( $item['btn1_text'], $item['btn1_link'], '{tienda}', 'tdt-btn--primary' )
				. self::hero_button( $item['btn2_text'], $item['btn2_link'], 'whatsapp', 'tdt-btn--ghost' );
			if ( '' !== $buttons ) {
				echo '<div class="tdt-actions">' . $buttons . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</div>';
			if ( '' !== $item['side'] ) {
				echo '<p class="tdt-hero__side">' . esc_html( $item['side'] ) . '</p>';
			}
			echo '</div>';
		}
		echo '</div>';
		if ( $count > 1 ) {
			echo '<div class="tdt-hero__dots" role="tablist" aria-label="Slides del banner">';
			foreach ( $items as $i => $item ) {
				printf(
					'<button type="button" class="tdt-hero__dot%s" aria-label="Slide %d"%s></button>',
					0 === $i ? ' is-active' : '',
					$i + 1,
					0 === $i ? ' aria-current="true"' : ''
				);
			}
			echo '</div>';
		}
		echo '</section>';
	}

	public static function is_v1_front_page() {
		return self::get( 'home_enabled' ) && is_front_page() && ! is_paged();
	}

	public static function front_page_template( $template ) {
		$v1 = '';
		if ( self::is_v1_front_page() ) {
			$v1 = get_template_directory() . '/templates/v1/front-page.php';
		} elseif ( is_page() && self::CATEGORIES_TEMPLATE === get_page_template_slug() ) {
			$v1 = get_template_directory() . '/templates/v1/categories.php';
		}

		return $v1 && file_exists( $v1 ) ? $v1 : $template;
	}

	/**
	 * Barra de menú de V1 (reemplaza el menú principal y el "Header Bar" de Martfury).
	 */
	public static function render_nav() {
		echo '<nav class="tdt-nav" aria-label="Menú principal"><ul>';
		foreach ( self::lines( 'nav_items', 2 ) as $item ) {
			$url = self::resolve_link( $item[1] );
			if ( $url ) {
				printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $item[0] ) );
			}
		}
		// El teléfono va al final de la barra.
		$hotline = self::get( 'nav_hotline' );
		if ( $hotline ) {
			printf(
				'<li class="tdt-nav__hotline"><a href="tel:%s">%s<span>%s</span></a></li>',
				esc_attr( preg_replace( '/[^\d+]/', '', $hotline ) ),
				self::icon( 'headset' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html( $hotline )
			);
		}
		echo '</ul></nav>';
	}

	/**
	 * Enlaces especiales: {ofertas}, {marcas}, {categorias}, {tienda}.
	 */
	public static function resolve_link( $url ) {
		switch ( trim( $url ) ) {
			case '{ofertas}':
				return self::offers_url();
			case '{marcas}':
				return home_url( '/#tdt-brands' );
			case '{categorias}':
			case '{tienda}':
				return self::categories_url();
		}

		return $url;
	}

	// ------------------------------------------------------------------ datos de la portada

	public static function shop_url() {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	}

	/**
	 * Página que usa la plantilla "Categorías (TeDotamos V1)"; si no existe, la tienda.
	 */
	public static function categories_page() {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => self::CATEGORIES_TEMPLATE, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
			)
		);

		return $pages ? (int) $pages[0] : 0;
	}

	/**
	 * ID de la página de la tienda de WooCommerce (la página de categorías va dentro de ella).
	 */
	public static function shop_page_id() {
		$id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;

		return $id > 0 ? $id : 0;
	}

	public static function categories_url() {
		$page = self::categories_page();

		return $page ? get_permalink( $page ) : self::shop_url();
	}

	/**
	 * @return WP_Term|null
	 */
	public static function offers_term() {
		$slug = self::get( 'offers_category' );
		$term = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;

		return $term instanceof WP_Term ? $term : null;
	}

	public static function offers_url() {
		$term = self::offers_term();
		$link = $term ? get_term_link( $term ) : '';

		return $link && ! is_wp_error( $link ) ? $link : self::categories_url();
	}

	/**
	 * @return WC_Product[]
	 */
	public static function offers_products() {
		$term = self::offers_term();
		if ( ! $term || ! function_exists( 'wc_get_products' ) ) {
			return array();
		}

		return wc_get_products(
			array(
				'status'     => 'publish',
				'visibility' => 'catalog',
				'category'   => array( $term->slug ),
				'limit'      => (int) self::get( 'offers_count' ),
				'orderby'    => 'date',
				'order'      => 'DESC',
			)
		);
	}

	/**
	 * Etiquetas extra de oferta según las subcategorías de la categoría Ofertas en las que está el
	 * producto: subcategoría "10%" → "+10%", "5%" → "+5%". Si el nombre no tiene un %, se usa tal cual.
	 *
	 * @param WC_Product $product
	 * @return string[]
	 */
	/**
	 * ¿El producto está en la categoría Ofertas (o en una de sus subcategorías)?
	 */
	public static function in_offers( $product ) {
		$offers = self::offers_term();
		if ( ! $offers || ! $product ) {
			return false;
		}
		$id  = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
		$ids = array_merge( array( (int) $offers->term_id ), array_map( 'intval', (array) get_term_children( $offers->term_id, 'product_cat' ) ) );

		return has_term( $ids, 'product_cat', $id );
	}

	public static function offer_extra_labels( $product ) {
		$offers = self::offers_term();
		if ( ! $offers || ! $product ) {
			return array();
		}
		$id    = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
		$terms = get_the_terms( $id, 'product_cat' );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return array();
		}
		$labels = array();
		foreach ( $terms as $term ) {
			if ( (int) $term->parent !== (int) $offers->term_id ) {
				continue;
			}
			$labels[] = preg_match( '/(\d+(?:[.,]\d+)?)\s*%/', $term->name, $m ) ? '+' . $m[1] . '%' : $term->name;
		}
		$labels = array_unique( $labels );
		// De mayor a menor descuento, si hubiera varias.
		usort(
			$labels,
			function ( $a, $b ) {
				return (float) str_replace( ',', '.', ltrim( $b, '+' ) ) <=> (float) str_replace( ',', '.', ltrim( $a, '+' ) );
			}
		);

		return $labels;
	}

	/**
	 * Agrega las etiquetas "+5%" / "+10%" a las de Martfury (catálogo y ficha del producto).
	 */
	public static function offer_ribbons( $output, $product ) {
		foreach ( self::offer_extra_labels( $product ) as $label ) {
			$output[] = '<span class="tdt-offer-extra ribbon">' . esc_html( $label ) . '</span>';
		}

		return $output;
	}

	/**
	 * Enlace de WhatsApp con el mensaje de una sección (campo *_wa_text).
	 */
	public static function wa( $text_key ) {
		return self::whatsapp_url( (string) self::get( $text_key ) );
	}

	/**
	 * Celda de tabla: texto o enlace con formato [texto](url); "whatsapp" usa el mensaje dado.
	 */
	public static function cell( $value, $wa_key ) {
		if ( preg_match( '/^\[(.+)\]\((.+)\)$/', trim( $value ), $m ) ) {
			$url = 'whatsapp' === $m[2] ? self::wa( $wa_key ) : self::resolve_link( $m[2] );
			if ( $url ) {
				return '<a class="tdt-cell-link" href="' . esc_url( $url ) . '"' . ( 0 === strpos( $url, 'https://wa.me/' ) ? ' target="_blank" rel="noopener"' : '' ) . '>' . esc_html( $m[1] ) . '</a>';
			}
			$value = $m[1];
		}

		return esc_html( $value );
	}

	public static function whatsapp_url( $text = '' ) {
		$phone = self::get( 'quote_whatsapp' );
		if ( ! $phone ) {
			return '';
		}

		return 'https://wa.me/' . $phone . ( $text ? '?text=' . rawurlencode( $text ) : '' );
	}

	/** Ordena por la lista guardada en «cats_custom» si el orden es «Personalizado»; las que no están, al final en su orden. */
	public static function apply_custom_order( $terms ) {
		if ( 'custom' !== self::get( 'cats_order' ) || ! is_array( $terms ) ) {
			return $terms;
		}
		$pos = array_flip( array_values( (array) self::get( 'cats_custom' ) ) );
		$big = count( $pos ) + 1;
		$i   = 0;
		$idx = array();
		foreach ( $terms as $t ) {
			$idx[ $t->term_id ] = $i++;
		}
		usort(
			$terms,
			function ( $a, $b ) use ( $pos, $big, $idx ) {
				$pa = isset( $pos[ $a->slug ] ) ? $pos[ $a->slug ] : $big;
				$pb = isset( $pos[ $b->slug ] ) ? $pos[ $b->slug ] : $big;

				return $pa === $pb ? $idx[ $a->term_id ] - $idx[ $b->term_id ] : $pa - $pb;
			}
		);

		return $terms;
	}

	/**
	 * Argumentos de orden de las categorías principales según «cats_order» (Menú de categorías). `menu` es el orden
	 * que se arrastra en Productos → Categorías (argumento `menu_order` de WooCommerce).
	 */
	public static function order_args() {
		switch ( self::get( 'cats_order' ) ) {
			case 'name':
				return array( 'orderby' => 'name', 'order' => 'ASC' );
			case 'name_desc':
				return array( 'orderby' => 'name', 'order' => 'DESC' );
			case 'count':
				return array( 'orderby' => 'count', 'order' => 'DESC' );
			case 'newest':
				return array( 'orderby' => 'term_id', 'order' => 'DESC' );
			default:
				return array( 'menu_order' => 'ASC' );
		}
	}

	/** ¿Ocultar las categorías sin productos? (Menú de categorías → «cats_hide_empty») */
	public static function hide_empty_cats() {
		return (bool) self::get( 'cats_hide_empty' );
	}

	/**
	 * Todas las categorías principales, en su orden (página de categorías y panel de categorías del móvil); las
	 * vacías según `hide_empty_cats()`.
	 *
	 * @return WP_Term[]
	 */
	public static function top_categories() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => self::hide_empty_cats(),
				'exclude'    => self::excluded_default_category(),
			) + self::order_args()
		);

		return is_wp_error( $terms ) ? array() : self::apply_custom_order( $terms );
	}

	/**
	 * Panel "Categoría" del menú inferior en móvil y panel del botón ☰ (gancho
	 * tedotamos_mobile_category_menu en inc/mobile/layout.php e inc/frontend/footer.php). Usa las clases del menú de Martfury (.menu, .menu-item-has-children,
	 * .sub-menu) para que su JS despliegue las subcategorías al tocar la categoría; por eso la
	 * primera subcategoría es "Ver todo", que lleva a la categoría.
	 */
	public static function render_mobile_categories() {
		$categories = self::top_categories();
		echo '<ul class="menu tdt-mcats">';
		foreach ( $categories as $cat ) {
			$link     = get_term_link( $cat );
			$children = array();
			if ( self::get( 'mcats_children' ) ) {
				$children = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $cat->term_id, 'hide_empty' => self::hide_empty_cats(), 'menu_order' => 'ASC' ) );
				$children = is_wp_error( $children ) ? array() : $children;
			}
			$active = is_tax( 'product_cat', $cat->term_id ) || ( is_tax( 'product_cat' ) && term_is_ancestor_of( $cat, get_queried_object(), 'product_cat' ) );
			printf(
				'<li class="menu-item tdt-mcats__item%s%s"><a href="%s"><span class="tdt-mcats__icon">%s</span><span class="tdt-mcats__name">%s</span>%s</a>',
				$children ? ' menu-item-has-children' : '',
				$active ? ' current-menu-item' : '',
				esc_url( $link ),
				TeDotamos_Category_Icons::svg( $cat ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html( $cat->name ),
				$children ? '' : self::icon( 'chevron', 'tdt-icon tdt-mcats__chevron' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
			if ( $children ) {
				echo '<ul class="sub-menu">';
				printf( '<li class="menu-item tdt-mcats__all-in"><a href="%s">Ver todo en %s</a></li>', esc_url( $link ), esc_html( $cat->name ) );
				foreach ( $children as $child ) {
					printf(
						'<li class="menu-item"><a href="%s">%s <span class="tdt-mcats__count">(%d)</span></a></li>',
						esc_url( get_term_link( $child ) ),
						esc_html( $child->name ),
						(int) $child->count
					);
				}
				echo '</ul>';
			}
			echo '</li>';
		}
		printf(
			'<li class="menu-item tdt-mcats__all"><a href="%s">%s<span class="tdt-mcats__name">Ver todas las categorías</span>%s</a></li>',
			esc_url( self::categories_url() ),
			'<span class="tdt-mcats__icon">' . self::icon( 'cart' ) . '</span>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			self::icon( 'chevron', 'tdt-icon tdt-mcats__chevron' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		echo '</ul>';
	}

	/**
	 * Desplegable "Categorías" del header en computador (filtro tedotamos_department_menu en
	 * inc/functions/header.php). Cada categoría con su ícono; al pasar el ratón se abre a la
	 * derecha un panel con sus subcategorías. Sin <ul> directo dentro de los <li> para que no
	 * se apliquen los submenús de Martfury (.menu li:hover > ul).
	 */
	public static function department_menu() {
		ob_start();
		echo '<ul class="menu tdt-dcats">';
		foreach ( self::top_categories() as $cat ) {
			$link     = get_term_link( $cat );
			$children = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $cat->term_id, 'hide_empty' => self::hide_empty_cats(), 'menu_order' => 'ASC' ) );
			$children = is_wp_error( $children ) ? array() : $children;
			printf(
				'<li class="menu-item tdt-dcats__item%s"><a href="%s"><span class="tdt-dcats__icon">%s</span><span class="tdt-dcats__name">%s</span>%s</a>',
				$children ? ' tdt-dcats__item--parent' : '',
				esc_url( $link ),
				TeDotamos_Category_Icons::svg( $cat ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html( $cat->name ),
				$children ? self::icon( 'chevron', 'tdt-icon tdt-dcats__chevron' ) : '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
			if ( $children ) {
				echo '<div class="tdt-dcats__panel">';
				printf(
					'<a class="tdt-dcats__panel-title" href="%s">%s<span>Ver todo %s</span></a>',
					esc_url( $link ),
					esc_html( $cat->name ),
					self::icon( 'arrow' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				);
				echo '<div class="tdt-dcats__links">';
				foreach ( $children as $child ) {
					printf(
						'<a href="%s">%s <span class="tdt-dcats__count">(%d)</span></a>',
						esc_url( get_term_link( $child ) ),
						esc_html( $child->name ),
						(int) $child->count
					);
				}
				echo '</div></div>';
			}
			echo '</li>';
		}
		printf(
			'<li class="menu-item tdt-dcats__all"><a href="%s"><span class="tdt-dcats__icon">%s</span><span class="tdt-dcats__name">Ver todas las categorías</span></a></li>',
			esc_url( self::categories_url() ),
			self::icon( 'cart' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		echo '</ul>';

		return ob_get_clean();
	}

	/**
	 * @return WP_Term[]
	 */
	public static function categories() {
		$count = (int) self::get( 'categories_count' ); // 0 = todas
		$slugs = array_filter( (array) self::get( 'categories_selected' ) );
		$args  = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => self::hide_empty_cats(),
			'number'     => $count,
		);
		if ( $slugs ) {
			$args['slug']    = $slugs;
			$args['orderby'] = 'slug__in';
		} else {
			$args['parent']  = 0;
			$args['exclude'] = self::excluded_default_category();
			$args            = array_merge( $args, self::order_args() );
		}
		$terms = get_terms( $args );

		return is_wp_error( $terms ) ? array() : ( $slugs ? $terms : self::apply_custom_order( $terms ) );
	}

	/**
	 * @return WC_Product[]
	 */
	public static function products() {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return array();
		}
		$limit = min( 6, max( 1, (int) self::get( 'products_count' ) ) ); // máximo 6, aunque se haya guardado más
		$base  = array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => $limit,
		);
		switch ( self::get( 'products_source' ) ) {
			case 'featured':
				$products = wc_get_products( $base + array( 'featured' => true ) );
				break;
			case 'sale':
				$ids      = array_slice( wc_get_product_ids_on_sale(), 0, 50 );
				$products = $ids ? wc_get_products( $base + array( 'include' => $ids ) ) : array();
				break;
			case 'best_selling':
				$products = wc_get_products( $base + array( 'orderby' => 'meta_value_num', 'meta_key' => 'total_sales', 'order' => 'DESC' ) );
				break;
			default:
				$products = array();
		}
		if ( ! $products ) {
			$products = wc_get_products( $base + array( 'orderby' => 'date', 'order' => 'DESC' ) );
		}

		return $products;
	}

	/** Departamentos de Colombia (y Bogotá D.C.) para el formulario de cotización. */
	const COLOMBIA_DEPARTMENTS = array(
		'Amazonas', 'Antioquia', 'Arauca', 'Atlántico', 'Bogotá D.C.', 'Bolívar', 'Boyacá', 'Caldas', 'Caquetá',
		'Casanare', 'Cauca', 'Cesar', 'Chocó', 'Córdoba', 'Cundinamarca', 'Guainía', 'Guaviare', 'Huila',
		'La Guajira', 'Magdalena', 'Meta', 'Nariño', 'Norte de Santander', 'Putumayo', 'Quindío', 'Risaralda',
		'San Andrés y Providencia', 'Santander', 'Sucre', 'Tolima', 'Valle del Cauca', 'Vaupés', 'Vichada',
	);

	/**
	 * Logos de marcas incluidos en el tema (images/brands/*.webp, optimizados): archivo => nombre.
	 */
	const BRAND_LOGOS = array(
		'3m'        => '3M',
		'aritex'    => 'Aritex',
		'croydon'   => 'Croydon',
		'evacol'    => 'Evacol',
		'robusta'   => 'Robusta',
		'dezega'    => 'Dezega',
		'epi'       => 'E.P.I.',
		'positex'   => 'Positex',
		'sigmon'    => 'Sigmon',
		'steelpro'  => 'Steelpro',
		'zubi-ola'  => 'Zubi-Ola',
		'inteimper' => 'Inteimper',
	);

	/**
	 * Logos por defecto: los incluidos en el tema, con la marca de WooCommerce (product_brand) a la
	 * que llevan. Enlace: "brand:<slug>" (página de la marca), una URL o vacío (sin enlace).
	 * Sigmon tiene tres marcas en la tienda (botiquines, guantes, ropa): lleva a la búsqueda.
	 */
	public static function default_brand_items() {
		$links = array(
			'3m'        => 'brand:3m-colombia',
			'aritex'    => '',
			'croydon'   => 'brand:croydon-colombia',
			'evacol'    => '',
			'robusta'   => 'brand:botas-robusta',
			'dezega'    => '',
			'epi'       => 'brand:epi-safety',
			'positex'   => 'brand:camisetas-positex',
			'sigmon'    => home_url( '/?s=Sigmon&post_type=product' ),
			'steelpro'  => 'brand:steelpro',
			'zubi-ola'  => 'brand:zubi-ola',
			'inteimper' => 'brand:integral-impermeable',
		);
		$items = array();
		foreach ( self::BRAND_LOGOS as $file => $name ) {
			$items[] = array(
				'image' => get_template_directory_uri() . '/images/brands/' . $file . '.webp',
				'name'  => $name,
				'link'  => isset( $links[ $file ] ) ? $links[ $file ] : '',
			);
		}

		return $items;
	}

	/**
	 * Filas del editor de marcas: [ ['image', 'name', 'link', 'url'], … ] → [ ['image', 'name', 'link'], … ].
	 * En el formulario, "link" es "brand:<slug>", "url" (y la URL va en "url") o vacío.
	 */
	public static function sanitize_brand_items( $value ) {
		$items = array();
		foreach ( (array) $value as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$image = esc_url_raw( trim( (string) ( $row['image'] ?? '' ) ) );
			if ( ! $image ) {
				continue;
			}
			$link = trim( (string) ( $row['link'] ?? '' ) );
			if ( 'url' === $link ) {
				$link = esc_url_raw( trim( (string) ( $row['url'] ?? '' ) ) );
			} elseif ( 0 === strpos( $link, 'brand:' ) ) {
				$link = 'brand:' . sanitize_title( substr( $link, 6 ) );
			} elseif ( preg_match( '#^https?://#', $link ) ) {
				$link = esc_url_raw( $link );
			} else {
				$link = '';
			}
			$items[] = array(
				'image' => $image,
				'name'  => sanitize_text_field( (string) ( $row['name'] ?? '' ) ),
				'link'  => $link,
			);
		}

		return $items;
	}

	/**
	 * URL de un enlace guardado ("brand:<slug>" o URL). Vacío si la marca ya no existe.
	 */
	public static function resolve_brand_link( $link ) {
		if ( 0 === strpos( (string) $link, 'brand:' ) ) {
			if ( ! taxonomy_exists( 'product_brand' ) ) {
				return '';
			}
			$term = get_term_by( 'slug', substr( $link, 6 ), 'product_brand' );
			$url  = $term instanceof WP_Term ? get_term_link( $term ) : '';

			return $url && ! is_wp_error( $url ) ? $url : '';
		}

		return (string) $link;
	}

	/**
	 * Logos de la sección de marcas de la portada (editor de Plantilla V1 → Portada · Marcas).
	 *
	 * @return array<int, array{name:string, image:string, link:string}>
	 */
	public static function brand_logos() {
		$items = self::get( 'brands_items' );
		$items = is_array( $items ) && $items ? $items : self::default_brand_items();
		$out   = array();
		foreach ( array_slice( $items, 0, (int) self::get( 'brands_count' ) ) as $item ) {
			$out[] = array(
				'name'  => (string) $item['name'],
				'image' => (string) $item['image'],
				'link'  => self::resolve_brand_link( $item['link'] ),
			);
		}

		return $out;
	}

	/**
	 * Marcas de WooCommerce (taxonomía product_brand) con imagen primero.
	 *
	 * @return WP_Term[]
	 */
	public static function brands() {
		if ( ! taxonomy_exists( 'product_brand' ) ) {
			return array();
		}
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_brand',
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => (int) self::get( 'brands_count' ),
			)
		);
		if ( is_wp_error( $terms ) ) {
			return array();
		}
		usort(
			$terms,
			function ( $a, $b ) {
				return (int) ! get_term_meta( $a->term_id, 'thumbnail_id', true ) - (int) ! get_term_meta( $b->term_id, 'thumbnail_id', true );
			}
		);

		return $terms;
	}

	// ------------------------------------------------------------------ bloques reutilizables

	/**
	 * Tarjetas de categorías (portada y página de categorías).
	 *
	 * @param WP_Term[] $categories
	 * @param bool      $with_children Lista de subcategorías debajo de cada tarjeta.
	 */
	public static function category_cards( $categories, $with_children = false ) {
		ob_start();
		echo '<ul class="tdt-cats">';
		foreach ( $categories as $cat ) {
			$thumb_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
			$children = $with_children ? get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $cat->term_id, 'hide_empty' => self::hide_empty_cats(), 'menu_order' => 'ASC' ) ) : array();
			?>
			<li>
				<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
					<span class="tdt-cats__img">
						<?php
						echo $thumb_id
							? wp_get_attachment_image( $thumb_id, 'woocommerce_thumbnail', false, array( 'alt' => $cat->name ) )
							: wc_placeholder_img( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</span>
					<span class="tdt-cats__body">
						<strong><?php echo esc_html( $cat->name ); ?></strong>
						<?php if ( $cat->description ) : ?>
							<span><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $cat->description ), 12 ) ); ?></span>
						<?php elseif ( $with_children ) : ?>
							<span><?php echo (int) $cat->count; ?> productos</span>
						<?php endif; ?>
						<?php echo self::icon( 'arrow', 'tdt-icon tdt-cats__arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</a>
				<?php if ( $children && ! is_wp_error( $children ) ) : ?>
					<ul class="tdt-cats__children">
						<?php foreach ( $children as $child ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?> <span>(<?php echo (int) $child->count; ?>)</span></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
			<?php
		}
		echo '</ul>';

		return ob_get_clean();
	}

	/**
	 * Tarjetas de producto de la portada.
	 *
	 * @param WC_Product[] $products
	 * @param bool         $discount Mostrar el % de descuento en la etiqueta.
	 */
	public static function product_cards( $products, $discount = false ) {
		ob_start();
		echo '<ul class="tdt-products">';
		foreach ( $products as $product ) {
			$badge = '';
			// Solo los productos de la categoría Ofertas llevan la etiqueta: con Descuentos por
			// Volumen todo el catálogo tiene precio rebajado y is_on_sale() sería siempre cierto.
			if ( $product->is_on_sale() && self::in_offers( $product ) ) {
				$badge = 'Oferta';
				$regular = (float) $product->get_regular_price();
				$sale    = (float) $product->get_sale_price();
				if ( $discount && $regular > 0 && $sale > 0 ) {
					$badge = '-' . round( ( 1 - $sale / $regular ) * 100 ) . ' %';
				}
			}
			?>
			<?php $extra = self::offer_extra_labels( $product ); ?>
			<li class="tdt-product">
				<?php if ( $badge || $extra ) : ?>
					<span class="tdt-badges">
						<?php if ( $badge ) : ?>
							<span class="tdt-badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
						<?php foreach ( $extra as $label ) : ?>
							<span class="tdt-badge tdt-badge--extra"><?php echo esc_html( $label ); ?></span>
						<?php endforeach; ?>
					</span>
				<?php endif; ?>
				<a class="tdt-product__img" href="<?php echo esc_url( $product->get_permalink() ); ?>">
					<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<h3 class="tdt-product__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
				<?php if ( $product->get_sku() ) : ?>
					<span class="tdt-product__sku">Ref. <?php echo esc_html( $product->get_sku() ); ?></span>
				<?php endif; ?>
				<span class="tdt-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				<a class="tdt-btn tdt-btn--primary tdt-btn--block" href="<?php echo esc_url( $product->get_permalink() ); ?>">
					Ver producto <?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</li>
			<?php
		}
		echo '</ul>';

		return ob_get_clean();
	}

	/**
	 * Bot cotizando (SVG animado con CSS: .tdt-bot* en css/templates/v1.css).
	 */
	public static function bot_svg() {
		return '<svg class="tdt-bot" viewBox="0 0 240 210" role="img" aria-label="Asistente preparando una cotización">
	<ellipse class="tdt-bot__shadow" cx="92" cy="198" rx="54" ry="7"/>
	<g class="tdt-bot__bubble">
		<path d="M14 18h66a10 10 0 0 1 10 10v22a10 10 0 0 1-10 10H40l-14 12v-12H14A10 10 0 0 1 4 50V28a10 10 0 0 1 10-10z"/>
		<circle class="tdt-bot__dot" cx="30" cy="39" r="5"/>
		<circle class="tdt-bot__dot" cx="47" cy="39" r="5"/>
		<circle class="tdt-bot__dot" cx="64" cy="39" r="5"/>
	</g>
	<g class="tdt-bot__body">
		<line class="tdt-bot__antenna" x1="92" y1="58" x2="92" y2="74"/>
		<circle class="tdt-bot__led" cx="92" cy="54" r="6"/>
		<rect class="tdt-bot__head" x="52" y="74" width="80" height="62" rx="18"/>
		<rect class="tdt-bot__face" x="62" y="85" width="60" height="40" rx="12"/>
		<rect class="tdt-bot__eye" x="76" y="96" width="9" height="14" rx="4.5"/>
		<rect class="tdt-bot__eye" x="99" y="96" width="9" height="14" rx="4.5"/>
		<path class="tdt-bot__mouth" d="M84 116q8 5 16 0"/>
		<rect class="tdt-bot__torso" x="64" y="140" width="56" height="46" rx="14"/>
		<circle class="tdt-bot__core" cx="92" cy="162" r="7"/>
		<path class="tdt-bot__arm" d="M120 156q18 -2 30 -14"/>
	</g>
	<g class="tdt-bot__doc">
		<rect class="tdt-bot__paper" x="146" y="88" width="78" height="100" rx="8"/>
		<rect class="tdt-bot__clip" x="170" y="82" width="30" height="12" rx="4"/>
		<line class="tdt-bot__line" x1="158" y1="112" x2="212" y2="112"/>
		<line class="tdt-bot__line" x1="158" y1="126" x2="204" y2="126"/>
		<line class="tdt-bot__line" x1="158" y1="140" x2="210" y2="140"/>
		<line class="tdt-bot__line" x1="158" y1="154" x2="192" y2="154"/>
		<path class="tdt-bot__check" d="M190 170l7 7 14 -15"/>
	</g>
</svg>';
	}

	// ------------------------------------------------------------------ íconos

	/**
	 * Íconos SVG en línea (trazos estilo Lucide). Nombres disponibles: ver $paths.
	 */
	public static function icon( $name, $class = 'tdt-icon' ) {
		$paths = array(
			'truck'    => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
			'shield'   => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
			'building' => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
			'card'     => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
			'credit'   => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
			'percent'  => '<line x1="19" x2="5" y1="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
			'headset'  => '<path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/>',
			'user'     => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
			'cart'     => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
			'quote'    => '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>',
			'check'    => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
			'tag'      => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r="1"/>',
			'lock'     => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'chat'     => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
			'arrow'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
			'chevron'  => '<path d="m9 18 6-6-6-6"/>',
			// Categorías (ver TeDotamos_Category_Icons).
			'boot'     => '<path d="M6 3h7v8l4.7 1.9A3.5 3.5 0 0 1 20 16.1V18H6z"/><path d="M6 21h14"/><path d="M9 7h4"/>',
			'shirt'    => '<path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>',
			'hardhat'  => '<path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M14 6a6 6 0 0 1 6 6v3"/><path d="M4 15v-3a6 6 0 0 1 6-6"/><rect x="2" y="15" width="20" height="4" rx="1"/>',
			'umbrella' => '<path d="M22 12a10.06 10.06 1 0 0-20 0Z"/><path d="M12 12v8a2 2 0 0 0 4 0"/><path d="M12 2v1"/>',
			'firstaid' => '<path d="M12 11v4"/><path d="M14 13h-4"/><path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M18 6v14"/><path d="M6 6v14"/><rect width="20" height="14" x="2" y="6" rx="2"/>',
			'glove'    => '<path d="M18 11V6a2 2 0 0 0-4 0v0"/><path d="M14 10V4a2 2 0 0 0-4 0v2"/><path d="M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/>',
			'tool'     => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
			'cone'     => '<path d="M16.05 10.966a5 2.5 0 0 1-8.1 0"/><path d="m16.923 14.049 4.48 2.04a1 1 0 0 1 .001 1.831l-8.574 3.9a2 2 0 0 1-1.66 0l-8.574-3.9a1 1 0 0 1 0-1.83l4.484-2.04"/><path d="M16.949 14.14a5 2.5 0 1 1-9.9 0L10.063 3.5a2 2 0 0 1 3.874 0z"/><path d="M9.194 6.57a5 2.5 0 0 0 5.61 0"/>',
			'extinguisher' => '<path d="M15 6.5V3a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v3.5"/><path d="M9 18h8"/><path d="M18 3h-3"/><path d="M11 3a6 6 0 0 0-6 6v11"/><path d="M5 13h4"/><path d="M17 10a4 4 0 0 0-8 0v10a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2Z"/>',
			'box'      => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
			'whatsapp' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M9.2 8.6c.3-.4.8-.4 1.1 0l.8 1.4c.2.3.1.7-.1 1l-.5.5a6 6 0 0 0 2.5 2.5l.5-.5c.3-.3.7-.3 1-.1l1.4.8c.4.3.4.8 0 1.1l-.6.6c-.5.5-1.3.7-2 .4a9 9 0 0 1-4.7-4.7c-.3-.7-.1-1.5.4-2z"/>',
		);
		if ( ! isset( $paths[ $name ] ) ) {
			$name = 'check';
		}

		return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
	}

	public static function icon_names() {
		return 'truck, shield, building, card, credit, percent, headset, user, cart, quote, check, tag, lock, chat, whatsapp, arrow, boot, shirt, hardhat, umbrella, firstaid, glove, tool, cone, extinguisher, box';
	}

	// ------------------------------------------------------------------ admin

	/**
	 * Botones de configuración inicial: crear la página de categorías y la categoría Ofertas.
	 */
	public static function handle_setup() {
		if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'manage_product_terms' ) ) {
			wp_die( 'No tienes permisos para esta acción.', 403 );
		}
		check_admin_referer( 'tedotamos_v1_setup' );

		$do      = isset( $_POST['do'] ) ? sanitize_key( $_POST['do'] ) : '';
		$message = '';
		$ok      = true;
		if ( 'categories_page' === $do && ! self::categories_page() ) {
			// Hija de la página de la tienda → /tienda/categorias/
			$page_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => 'Categorías',
					'post_name'   => 'categorias',
					'post_parent' => self::shop_page_id(),
				),
				true
			);
			$ok      = ! is_wp_error( $page_id );
			if ( $ok ) {
				update_post_meta( $page_id, '_wp_page_template', self::CATEGORIES_TEMPLATE );
			}
			$message = $ok ? 'Se creó la página "Categorías": ' . get_permalink( $page_id ) : $page_id->get_error_message();
		} elseif ( 'move_categories_page' === $do && self::categories_page() && self::shop_page_id() ) {
			$page_id = wp_update_post(
				array(
					'ID'          => self::categories_page(),
					'post_parent' => self::shop_page_id(),
				),
				true
			);
			$ok      = ! is_wp_error( $page_id );
			$message = $ok ? 'La página de categorías ahora está en ' . get_permalink( $page_id ) : $page_id->get_error_message();
		} elseif ( 'offers_category' === $do && ! self::offers_term() ) {
			$slug    = self::get( 'offers_category' ) ? self::get( 'offers_category' ) : 'ofertas';
			$term    = wp_insert_term( 'Ofertas', 'product_cat', array( 'slug' => $slug ) );
			$ok      = ! is_wp_error( $term );
			$message = $ok ? 'Se creó la categoría "Ofertas". Agrégale productos desde Productos → editar → Categorías.' : $term->get_error_message();
		}
		if ( $message ) {
			set_transient( 'tedotamos_admin_message', array( 'text' => $message, 'ok' => $ok ), 60 );
			TeDotamos_Templates::clear_caches();
		}
		wp_safe_redirect( TeDotamos_Admin::page_url( 'template' ) );
		exit;
	}

	private static function render_setup() {
		$page  = self::categories_page();
		$offer = self::offers_term();
		$shop  = self::shop_page_id();
		// Ya existe pero no está dentro de la tienda (creada antes en /categorias/).
		$move  = $page && $shop && (int) wp_get_post_parent_id( $page ) !== $shop;
		$rows  = array(
			array(
				'label'  => 'Página de categorías',
				'ok'     => $page && ! $move,
				'detail' => $page
					? '<a href="' . esc_url( get_permalink( $page ) ) . '" target="_blank">' . esc_html( get_permalink( $page ) ) . '</a>' . ( $move ? ' — está fuera de la tienda; muévela para que quede en /tienda/categorias/.' : '' )
					: 'No existe. Los botones "Ir a la tienda" llevan a la tienda mientras tanto.',
				'do'     => $move ? 'move_categories_page' : 'categories_page',
				'button' => $move ? 'Mover a /tienda/categorias/' : 'Crear página "Categorías"',
			),
			array(
				'label'  => 'Categoría de ofertas',
				'ok'     => (bool) $offer,
				'detail' => $offer ? esc_html( $offer->name ) . ' (' . (int) $offer->count . ' productos)' : 'No existe la categoría "' . esc_html( self::get( 'offers_category' ) ) . '".',
				'do'     => 'offers_category',
				'button' => 'Crear categoría "Ofertas"',
			),
		);
		?>
		<h2 class="title">Configuración inicial</h2>
		<table class="widefat striped" style="max-width:900px">
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<th style="width:200px"><?php echo esc_html( $row['label'] ); ?></th>
						<td><?php echo $row['ok'] ? '✅ ' : '⚠️ '; ?><?php echo wp_kses_post( $row['detail'] ); ?></td>
						<td style="width:240px">
							<?php if ( ! $row['ok'] ) : ?>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<input type="hidden" name="action" value="tedotamos_v1_setup">
									<input type="hidden" name="do" value="<?php echo esc_attr( $row['do'] ); ?>">
									<?php wp_nonce_field( 'tedotamos_v1_setup' ); ?>
									<?php submit_button( $row['button'], 'secondary small', 'submit', false ); ?>
								</form>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	}

	private static function render_terms_field( $id, $field, $f, $value ) {
		$terms = get_terms( array( 'taxonomy' => $f['taxonomy'], 'hide_empty' => false, 'orderby' => 'name' ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			echo '<em>No hay categorías.</em>';
			return;
		}
		$by_parent = array();
		foreach ( $terms as $term ) {
			$by_parent[ $term->parent ][] = $term;
		}
		$walk = function ( $parent, $depth ) use ( &$walk, $by_parent, $f, $field, $value ) {
			foreach ( isset( $by_parent[ $parent ] ) ? $by_parent[ $parent ] : array() as $term ) {
				if ( 'term' === $f['type'] ) {
					printf( '<option value="%s" %s>%s%s (%d)</option>', esc_attr( $term->slug ), selected( $value, $term->slug, false ), esc_html( str_repeat( '— ', $depth ) ), esc_html( $term->name ), (int) $term->count );
				} else {
					printf(
						'<label style="display:block;margin-left:%dpx"><input type="checkbox" name="%s[]" value="%s" %s> %s <span class="description">(%d)</span></label>',
						(int) $depth * 18,
						esc_attr( $field ),
						esc_attr( $term->slug ),
						checked( in_array( $term->slug, (array) $value, true ), true, false ),
						esc_html( $term->name ),
						(int) $term->count
					);
				}
				$walk( $term->term_id, $depth + 1 );
			}
		};
		if ( 'term' === $f['type'] ) {
			printf( '<select id="%s" name="%s"><option value="">— Ninguna —</option>', esc_attr( $id ), esc_attr( $field ) );
			$walk( 0, 0 );
			echo '</select>';
		} else {
			echo '<div style="max-height:240px;overflow:auto;padding:8px 10px;border:1px solid #dcdcde;background:#fff;max-width:500px">';
			$walk( 0, 0 );
			echo '</div>';
		}
	}

	/**
	 * Campo galería: miniaturas ordenables (arrastrar), quitar, "Añadir imágenes" (biblioteca de
	 * medios, selección múltiple) y "Restaurar las del tema". Envía un array de URLs.
	 */
	/**
	 * Fila del editor de marcas. $i es un índice cualquiera (el orden lo da el HTML).
	 */
	private static function brand_row( $field, $i, $item, $brands ) {
		$link    = (string) ( $item['link'] ?? '' );
		$is_url  = '' !== $link && 0 !== strpos( $link, 'brand:' );
		$name    = $field . '[' . $i . ']';
		$options = '<option value="">Sin enlace</option><optgroup label="Marcas de la tienda">';
		foreach ( $brands as $term ) {
			$value    = 'brand:' . $term->slug;
			$options .= sprintf( '<option value="%s"%s>%s (%d)</option>', esc_attr( $value ), selected( $link, $value, false ), esc_html( $term->name ), (int) $term->count );
		}
		$options .= '</optgroup><option value="url"' . selected( $is_url, true, false ) . '>Otra URL…</option>';

		return sprintf(
			'<li class="tdt-brand-row">
				<span class="tdt-brand-row__handle dashicons dashicons-move" title="Arrastrar"></span>
				<img class="tdt-brand-row__img" src="%1$s" alt="">
				<input type="hidden" class="tdt-brand-row__image" name="%2$s[image]" value="%1$s">
				<button type="button" class="button-link tdt-brand-row__change">Cambiar logo</button>
				<input type="text" class="regular-text tdt-brand-row__name" name="%2$s[name]" value="%3$s" placeholder="Nombre de la marca">
				<select class="tdt-brand-row__link" name="%2$s[link]">%4$s</select>
				<input type="url" class="regular-text tdt-brand-row__url" name="%2$s[url]" value="%5$s" placeholder="https://…"%6$s>
				<button type="button" class="tdt-brand-row__remove" aria-label="Quitar">&times;</button>
			</li>',
			esc_url( (string) ( $item['image'] ?? '' ) ),
			esc_attr( $name ),
			esc_attr( (string) ( $item['name'] ?? '' ) ),
			$options, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba
			esc_attr( $is_url ? $link : '' ),
			$is_url ? '' : ' hidden'
		);
	}

	/**
	 * Editor de marcas: logo (biblioteca de medios), nombre y enlace (marca de la tienda u otra URL).
	 */
	private static function render_brands_field( $id, $field, $items, $defaults ) {
		$brands = array();
		if ( taxonomy_exists( 'product_brand' ) ) {
			$terms  = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => false, 'orderby' => 'name' ) );
			$brands = is_wp_error( $terms ) ? array() : $terms;
		}
		$rows = '';
		foreach ( array_values( (array) $items ) as $i => $item ) {
			$rows .= self::brand_row( $field, $i, $item, $brands );
		}
		$defaults_html = '';
		foreach ( array_values( (array) $defaults ) as $i => $item ) {
			$defaults_html .= self::brand_row( $field, 'd' . $i, $item, $brands );
		}
		printf(
			'<div class="tdt-brands-editor" id="%1$s" data-field="%2$s">
				<ul class="tdt-brands-editor__list">%3$s</ul>
				<template class="tdt-brands-editor__template">%4$s</template>
				<template class="tdt-brands-editor__defaults">%5$s</template>
				<p><button type="button" class="button tdt-brands-editor__add">+ Añadir marca</button>
				<button type="button" class="button-link tdt-brands-editor__reset">Restaurar los del tema</button></p>
			</div>',
			esc_attr( $id ),
			esc_attr( $field ),
			$rows, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			self::brand_row( $field, '__i__', array(), $brands ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$defaults_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}

	/** Lista arrastrable de las categorías principales (guarda los slugs en orden). */
	private static function render_catsort_field( $field, $saved ) {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false, 'menu_order' => 'ASC', 'exclude' => self::excluded_default_category() ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			echo '<p class="description">No hay categorías.</p>';

			return;
		}
		$pos = array_flip( $saved );
		$big = count( $pos ) + 1;
		$i   = 0;
		$idx = array();
		foreach ( $terms as $t ) {
			$idx[ $t->term_id ] = $i++;
		}
		usort(
			$terms,
			function ( $a, $b ) use ( $pos, $big, $idx ) {
				$pa = isset( $pos[ $a->slug ] ) ? $pos[ $a->slug ] : $big;
				$pb = isset( $pos[ $b->slug ] ) ? $pos[ $b->slug ] : $big;

				return $pa === $pb ? $idx[ $a->term_id ] - $idx[ $b->term_id ] : $pa - $pb;
			}
		);
		echo '<ul class="tdt-catsort">';
		foreach ( $terms as $t ) {
			printf(
				'<li><span class="dashicons dashicons-menu tdt-catsort__handle"></span><input type="hidden" name="%s[]" value="%s"><span>%s</span> <small>(%d)</small></li>',
				esc_attr( $field ),
				esc_attr( $t->slug ),
				esc_html( html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ) ),
				(int) $t->count
			);
		}
		echo '</ul>';
	}

	private static function render_gallery_field( $id, $field, $urls, $defaults ) {
		printf(
			'<div class="tdt-gallery" id="%s" data-name="%s" data-defaults="%s">',
			esc_attr( $id ),
			esc_attr( $field . '[]' ),
			esc_attr( wp_json_encode( array_values( (array) $defaults ) ) )
		);
		echo '<ul class="tdt-gallery__list">';
		foreach ( $urls as $url ) {
			printf(
				'<li class="tdt-gallery__item"><img src="%1$s" alt=""><input type="hidden" name="%2$s" value="%1$s"><button type="button" class="tdt-gallery__remove" aria-label="Quitar">&times;</button></li>',
				esc_url( $url ),
				esc_attr( $field . '[]' )
			);
		}
		echo '</ul>';
		echo '<p class="tdt-gallery__empty description">Sin imágenes: se usarán las del tema.</p>';
		echo '<button type="button" class="button tdt-gallery__add">Añadir imágenes</button> ';
		echo '<button type="button" class="button-link tdt-gallery__reset">Restaurar las del tema</button>';
		echo '</div>';
	}

	/**
	 * Editor de slides del hero: una tarjeta por slide (imagen, posición del texto, antetítulo, título y texto con
	 * editor visual, botones y frase lateral). Las filas nuevas salen de una <template> con __KEY__ en los nombres.
	 * Los editores (TinyMCE + pestaña Código) se crean en JS con wp.editor.initialize().
	 */
	public static function render_hero_items_field( $field, $items ) {
		echo '<div class="tdt-hslides" data-name="' . esc_attr( $field ) . '">';
		echo '<ol class="tdt-hslides__list">';
		foreach ( $items as $i => $item ) {
			self::render_hero_item_row( $field, 'k' . $i, $item );
		}
		echo '</ol>';
		echo '<template class="tdt-hslides__template">';
		self::render_hero_item_row( $field, '__KEY__', self::HERO_ITEM );
		echo '</template>';
		echo '<button type="button" class="button tdt-hslides__add">Añadir slide</button>';
		echo '</div>';
	}

	private static function render_hero_item_row( $field, $key, $item ) {
		$name = function ( $sub ) use ( $field, $key ) {
			return esc_attr( $field . '[' . $key . '][' . $sub . ']' );
		};
		$uid  = 'tdt-hs-' . $key;
		$text = function ( $sub, $label, $placeholder = '' ) use ( $name, $item, $uid ) {
			printf(
				'<label class="tdt-hslide__field"><span>%s</span><input type="text" id="%s" name="%s" value="%s" placeholder="%s" class="widefat"></label>',
				esc_html( $label ),
				esc_attr( $uid . '-' . $sub ),
				$name( $sub ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- ya escapado
				esc_attr( $item[ $sub ] ),
				esc_attr( $placeholder )
			);
		};
		?>
		<li class="tdt-hslide">
			<div class="tdt-hslide__bar">
				<span class="tdt-hslide__handle dashicons dashicons-move" title="Arrastrar"></span>
				<strong class="tdt-hslide__num">Slide</strong>
				<span class="tdt-hslide__summary"></span>
				<button type="button" class="button-link tdt-hslide__up" aria-label="Subir">↑</button>
				<button type="button" class="button-link tdt-hslide__down" aria-label="Bajar">↓</button>
				<button type="button" class="button-link tdt-hslide__toggle">Editar</button>
				<button type="button" class="button-link-delete tdt-hslide__remove">Quitar</button>
			</div>
			<div class="tdt-hslide__body">
				<div class="tdt-hslide__media">
					<img class="tdt-hslide__img" src="<?php echo esc_url( $item['image'] ); ?>" alt="">
					<input type="url" class="widefat tdt-hslide__image" id="<?php echo esc_attr( $uid . '-image' ); ?>" name="<?php echo $name( 'image' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" value="<?php echo esc_attr( $item['image'] ); ?>" placeholder="URL de la imagen de fondo">
					<button type="button" class="button tdt-hslide__pick">Elegir imagen</button>
					<label class="tdt-hslide__field"><span>Posición del texto</span>
						<select name="<?php echo $name( 'align' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
							<?php foreach ( self::HERO_ALIGN as $k => $label ) : ?>
								<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $item['align'], $k ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>
				<div class="tdt-hslide__texts">
					<?php $text( 'kicker', 'Antetítulo' ); ?>
					<div class="tdt-hslide__field"><span>Título</span>
						<textarea class="tdt-hslide__editor" data-mode="title" id="<?php echo esc_attr( $uid . '-title' ); ?>" name="<?php echo $name( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" rows="2"><?php echo esc_textarea( $item['title'] ); ?></textarea>
					</div>
					<div class="tdt-hslide__field"><span>Texto</span>
						<textarea class="tdt-hslide__editor" data-mode="text" id="<?php echo esc_attr( $uid . '-text' ); ?>" name="<?php echo $name( 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" rows="4"><?php echo esc_textarea( $item['text'] ); ?></textarea>
					</div>
					<div class="tdt-hslide__row">
						<?php $text( 'btn1_text', 'Botón 1: texto', 'Vacío = sin botón' ); ?>
						<?php $text( 'btn1_link', 'Botón 1: enlace', 'Vacío = {tienda}' ); ?>
					</div>
					<div class="tdt-hslide__row">
						<?php $text( 'btn2_text', 'Botón 2: texto', 'Vacío = sin botón' ); ?>
						<?php $text( 'btn2_link', 'Botón 2: enlace', 'Vacío = whatsapp' ); ?>
					</div>
					<?php $text( 'side', 'Frase lateral (solo computador)', 'Vacío = sin frase' ); ?>
				</div>
			</div>
		</li>
		<?php
	}

	public static function render_settings() {
		wp_enqueue_media();
		wp_enqueue_editor();
		wp_enqueue_script( 'jquery-ui-sortable' );
		$name = self::OPTION;
		self::render_setup();
		?>
		<p>Contenido y estilo de la plantilla <strong>V1</strong>. Se aplica cuando en la pestaña General está elegida la plantilla V1
			(actual: <strong><?php echo esc_html( TeDotamos_Templates::TEMPLATES[ TeDotamos_Templates::current() ] ); ?></strong>).</p>
		<p class="description">Íconos disponibles: <code><?php echo esc_html( self::icon_names() ); ?></code></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'tedotamos_v1' ); ?>
			<?php $first_section = true; ?>
			<?php foreach ( self::schema() as $section => $fields ) : ?>
				<details class="tdt-acc" name="tdt-v1-sections"<?php echo $first_section ? ' open' : ''; ?>>
				<summary class="tdt-acc__title"><?php echo esc_html( $section ); ?></summary>
				<div class="tdt-grid">
					<?php $first_section = false; ?>
					<?php $open_row = ''; $row_help = ''; ?>
					<?php foreach ( $fields as $key => $f ) : ?>
						<?php
						$row = isset( $f['row'] ) ? $f['row'] : '';
						if ( '' !== $open_row && $row !== $open_row ) {
							echo '</div>' . ( $row_help ? '<p class="description">' . esc_html( $row_help ) . '</p>' : '' ) . '</div>';
							$open_row = '';
						}
						if ( '' !== $row && '' === $open_row ) {
							echo '<div class="tdt-row"><div class="tdt-row__title">' . esc_html( isset( $f['row_label'] ) ? $f['row_label'] : $f['label'] ) . '</div><div class="tdt-row__fields">';
							$open_row = $row;
							$row_help = isset( $f['row_help'] ) ? $f['row_help'] : '';
						}
						if ( '' !== $row && isset( $f['short'] ) ) {
							$f['label'] = $f['short'];
						}
						$id    = 'tdt-v1-' . $key;
						$value = self::get( $key );
						$field = $name . '[' . $key . ']';
						?>
						<div class="tdt-f tdt-f--<?php echo esc_attr( $f['type'] ); ?>">
							<label class="tdt-f__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $f['label'] ); ?></label>
							<div class="tdt-f__ctl">
								<?php
								switch ( $f['type'] ) {
									case 'checkbox':
										printf( '<input type="checkbox" id="%s" name="%s" value="1" %s>', esc_attr( $id ), esc_attr( $field ), checked( $value, 1, false ) );
										break;
									case 'textarea':
									case 'lines':
										printf( '<textarea id="%s" name="%s" rows="%d" class="large-text%s">%s</textarea>', esc_attr( $id ), esc_attr( $field ), 'lines' === $f['type'] ? 5 : 3, 'lines' === $f['type'] ? ' code' : '', esc_textarea( $value ) );
										break;
									case 'number':
										printf( '<input type="number" id="%s" name="%s" value="%d" min="%d" max="%d" class="small-text">', esc_attr( $id ), esc_attr( $field ), (int) $value, (int) $f['min'], (int) $f['max'] );
										break;
									case 'color':
										printf( '<input type="color" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $field ), esc_attr( $value ) );
										break;
									case 'select':
										printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $field ) );
										foreach ( $f['choices'] as $k => $label ) {
											printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $value, $k, false ), esc_html( $label ) );
										}
										echo '</select>';
										break;
									case 'terms':
									case 'term':
										self::render_terms_field( $id, $field, $f, $value );
										break;
									case 'brand_items':
										self::render_brands_field( $id, $field, is_array( $value ) ? $value : $f['default'], $f['default'] );
										break;
									case 'hero_items':
										self::render_hero_items_field( $field, self::hero_items() );
										break;
									case 'catsort':
										self::render_catsort_field( $field, (array) $value );
										break;
									case 'gallery':
										self::render_gallery_field( $id, $field, is_array( $value ) ? $value : (array) $f['default'], $f['default'] );
										break;
									case 'page':
										wp_dropdown_pages(
											array(
												'id'                => esc_attr( $id ),
												'name'              => esc_attr( $field ),
												'selected'          => (int) $value,
												'show_option_none'  => '— Automática —',
												'option_none_value' => '0',
												'post_status'       => 'publish',
											)
										);
										break;
									case 'image':
										printf(
											'<input type="url" id="%1$s" name="%2$s" value="%3$s" class="regular-text"> <button type="button" class="button tdt-media" data-target="%1$s">Elegir imagen</button>',
											esc_attr( $id ),
											esc_attr( $field ),
											esc_attr( $value )
										);
										break;
									default:
										printf( '<input type="%s" id="%s" name="%s" value="%s" class="regular-text">', 'url' === $f['type'] ? 'url' : 'text', esc_attr( $id ), esc_attr( $field ), esc_attr( $value ) );
								}
								if ( ! empty( $f['help'] ) ) {
									echo '<p class="description">' . wp_kses( $f['help'], array( 'code' => array() ) ) . '</p>';
								}
								?>
							</div>
						</div>
					<?php endforeach; ?>
					<?php
					if ( '' !== $open_row ) {
						echo '</div>' . ( $row_help ? '<p class="description">' . esc_html( $row_help ) . '</p>' : '' ) . '</div>';
					}
					?>
				</div>
				</details>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
		<script>
			jQuery( function ( $ ) {
				// Acordeón: solo una sección abierta (el atributo name de <details> ya lo hace en los
				// navegadores nuevos; esto cubre los antiguos).
				$( '.tdt-acc' ).on( 'toggle', function () {
					if ( this.open ) {
						$( '.tdt-acc[open]' ).not( this ).prop( 'open', false );
					}
				} );
				$( '.tdt-catsort' ).sortable( { items: '> li', handle: '.tdt-catsort__handle', axis: 'y', cursor: 'move' } );
				// La lista solo se muestra con el orden «Personalizado».
				var $order = $( '#tdt-v1-cats_order' );
				var $custom = $( '.tdt-f--catsort' );
				function toggleCustom() {
					$custom.prop( 'hidden', 'custom' !== $order.val() );
				}
				$order.on( 'change', toggleCustom );
				toggleCustom();
				$( '.tdt-media' ).on( 'click', function ( e ) {
					e.preventDefault();
					var target = $( '#' + $( this ).data( 'target' ) );
					var frame = wp.media( { title: 'Elegir imagen', multiple: false, library: { type: 'image' } } );
					frame.on( 'select', function () {
						target.val( frame.state().get( 'selection' ).first().toJSON().url );
					} );
					frame.open();
				} );

				// Editor de marcas.
				$( '.tdt-brands-editor' ).each( function () {
					var $box = $( this );
					var $list = $box.find( '.tdt-brands-editor__list' );
					var n = 0;
					// Filas nuevas a partir de una <template>: cada una con su propio índice en los
					// nombres de los campos (si se repitiera, al guardar se pisarían entre sí).
					function fresh( html ) {
						var $rows = $( $.parseHTML( $.trim( html ) ) ).filter( 'li' );
						$rows.each( function () {
							n++;
							var key = 'n' + Date.now() + n;
							$( this ).find( '[name]' ).each( function () {
								this.name = this.name.replace( /\[[^\]]+\](\[\w+\])$/, '[' + key + ']$1' );
							} );
						} );
						return $rows;
					}
					function pick( multiple, done ) {
						var frame = wp.media( { title: 'Logo de la marca', button: { text: 'Usar este logo' }, multiple: multiple, library: { type: 'image' } } );
						frame.on( 'select', function () {
							done( frame.state().get( 'selection' ).toJSON() );
						} );
						frame.open();
					}
					$list.sortable( { items: '> li', handle: '.tdt-brand-row__handle', axis: 'y', cursor: 'move' } );
					$box.on( 'change', '.tdt-brand-row__link', function () {
						var $url = $( this ).siblings( '.tdt-brand-row__url' );
						$url.prop( 'hidden', 'url' !== this.value );
						if ( 'url' === this.value ) {
							$url.trigger( 'focus' );
						}
					} );
					$box.on( 'click', '.tdt-brand-row__remove', function () {
						$( this ).closest( 'li' ).remove();
					} );
					$box.on( 'click', '.tdt-brand-row__change', function ( e ) {
						e.preventDefault();
						var $row = $( this ).closest( 'li' );
						pick( false, function ( files ) {
							$row.find( '.tdt-brand-row__img' ).attr( 'src', files[0].url );
							$row.find( '.tdt-brand-row__image' ).val( files[0].url );
						} );
					} );
					$box.on( 'click', '.tdt-brands-editor__add', function ( e ) {
						e.preventDefault();
						pick( true, function ( files ) {
							$.each( files, function ( i, file ) {
								var $row = fresh( $box.find( '.tdt-brands-editor__template' ).html() );
								$row.find( '.tdt-brand-row__img' ).attr( 'src', file.url );
								$row.find( '.tdt-brand-row__image' ).val( file.url );
								$row.find( '.tdt-brand-row__name' ).val( file.title || '' );
								$list.append( $row );
							} );
						} );
					} );
					$box.on( 'click', '.tdt-brands-editor__reset', function ( e ) {
						e.preventDefault();
						if ( window.confirm( '¿Volver a los logos del tema? Se pierden los cambios de esta lista que no hayas guardado.' ) ) {
							$list.empty().append( fresh( $box.find( '.tdt-brands-editor__defaults' ).html() ) );
						}
					} );
				} );

				// Slides del hero: editores visuales (wp.editor), añadir, quitar, ordenar e imagen.
				$( '.tdt-hslides' ).each( function () {
					var $box = $( this );
					var $list = $box.find( '.tdt-hslides__list' );
					var n = 0;
					var TOOLBARS = {
						title: 'bold,italic,underline,strikethrough,forecolor,link,unlink,removeformat,undo,redo',
						text: 'formatselect,bold,italic,underline,forecolor,bullist,numlist,alignleft,aligncenter,alignright,link,unlink,removeformat,undo,redo'
					};
					function editors( $li ) {
						return $li.find( 'textarea.tdt-hslide__editor' );
					}
					function start( $li ) {
						if ( ! window.wp || ! wp.editor ) {
							return;
						}
						editors( $li ).each( function () {
							var title = 'title' === $( this ).data( 'mode' );
							wp.editor.initialize( this.id, {
								tinymce: {
									wpautop: ! title,
									forced_root_block: title ? '' : 'p',
									toolbar1: title ? TOOLBARS.title : TOOLBARS.text,
									toolbar2: '',
									plugins: 'charmap,colorpicker,lists,paste,tabfocus,textcolor,wordpress,wplink,wptextpattern',
									height: title ? 70 : 140,
									content_style: 'body{font-family:Inter,-apple-system,sans-serif;font-size:15px;background:#23262d;color:#fff}a{color:#f57c00}.tdt-accent{color:#f57c00}'
								},
								quicktags: { buttons: 'strong,em,link,ul,li,close' },
								mediaButtons: false
							} );
						} );
					}
					function stop( $li ) {
						if ( ! window.wp || ! wp.editor ) {
							return;
						}
						editors( $li ).each( function () {
							if ( window.tinymce && tinymce.get( this.id ) ) {
								tinymce.get( this.id ).save();
							}
							wp.editor.remove( this.id );
						} );
					}
					function summary( $li ) {
						var title = $li.find( 'textarea[data-mode="title"]' ).val() || '';
						$li.find( '.tdt-hslide__summary' ).text( $( '<div>' ).html( title ).text().slice( 0, 70 ) );
					}
					function renumber() {
						$list.children().each( function ( i ) {
							$( this ).find( '.tdt-hslide__num' ).text( 'Slide ' + ( i + 1 ) + ( 0 === i ? ' · H1' : '' ) );
						} );
					}
					function move( $li, dir ) {
						var $other = dir < 0 ? $li.prev() : $li.next();
						if ( ! $other.length ) {
							return;
						}
						stop( $li );
						stop( $other );
						if ( dir < 0 ) {
							$li.insertBefore( $other );
						} else {
							$li.insertAfter( $other );
						}
						start( $li );
						start( $other );
						renumber();
					}
					$list.children().each( function () {
						start( $( this ) );
						summary( $( this ) );
						$( this ).addClass( 'is-collapsed' );
					} );
					renumber();
					$list.sortable( {
						items: '> li',
						handle: '.tdt-hslide__handle',
						axis: 'y',
						cursor: 'move',
						start: function ( e, ui ) {
							stop( ui.item );
						},
						stop: function ( e, ui ) {
							start( ui.item );
							renumber();
						}
					} );
					$box.on( 'click', '.tdt-hslide__toggle', function () {
						var $li = $( this ).closest( 'li' );
						$li.toggleClass( 'is-collapsed' );
						summary( $li );
					} );
					$box.on( 'click', '.tdt-hslide__up', function () {
						move( $( this ).closest( 'li' ), -1 );
					} );
					$box.on( 'click', '.tdt-hslide__down', function () {
						move( $( this ).closest( 'li' ), 1 );
					} );
					$box.on( 'click', '.tdt-hslide__remove', function () {
						if ( window.confirm( '¿Quitar este slide? Se aplica al guardar.' ) ) {
							var $li = $( this ).closest( 'li' );
							stop( $li );
							$li.remove();
							renumber();
						}
					} );
					$box.on( 'input change', '.tdt-hslide__image', function () {
						$( this ).siblings( '.tdt-hslide__img' ).attr( 'src', this.value );
					} );
					$box.on( 'click', '.tdt-hslide__pick', function ( e ) {
						e.preventDefault();
						var $media = $( this ).closest( '.tdt-hslide__media' );
						var frame = wp.media( { title: 'Imagen de fondo del slide', button: { text: 'Usar esta imagen' }, multiple: false, library: { type: 'image' } } );
						frame.on( 'select', function () {
							var url = frame.state().get( 'selection' ).first().toJSON().url;
							$media.find( '.tdt-hslide__image' ).val( url );
							$media.find( '.tdt-hslide__img' ).attr( 'src', url );
						} );
						frame.open();
					} );
					$box.on( 'click', '.tdt-hslides__add', function ( e ) {
						e.preventDefault();
						n++;
						var key = 'n' + Date.now() + n;
						var html = $box.find( '.tdt-hslides__template' ).html().split( '__KEY__' ).join( key );
						var $li = $( $.parseHTML( $.trim( html ) ) ).filter( 'li' );
						$list.append( $li );
						start( $li );
						renumber();
					} );
					$box.closest( 'form' ).on( 'submit', function () {
						if ( window.tinymce ) {
							tinymce.triggerSave();
						}
					} );
				} );

				// Campo galería (slider del hero).
				$( '.tdt-gallery' ).each( function () {
					var $box = $( this );
					var $list = $box.find( '.tdt-gallery__list' );
					var name = $box.data( 'name' );
					function item( url ) {
						var $li = $( '<li class="tdt-gallery__item"><img alt=""><input type="hidden"><button type="button" class="tdt-gallery__remove" aria-label="Quitar">&times;</button></li>' );
						$li.find( 'img' ).attr( 'src', url );
						$li.find( 'input' ).attr( 'name', name ).val( url );
						return $li;
					}
					function empty() {
						$box.find( '.tdt-gallery__empty' ).toggle( ! $list.children().length );
					}
					$list.sortable( { items: '> li', cursor: 'move', tolerance: 'pointer' } );
					$box.on( 'click', '.tdt-gallery__remove', function () {
						$( this ).closest( 'li' ).remove();
						empty();
					} );
					$box.on( 'click', '.tdt-gallery__add', function ( e ) {
						e.preventDefault();
						var frame = wp.media( { title: 'Imágenes del slider', button: { text: 'Añadir al slider' }, multiple: 'add', library: { type: 'image' } } );
						frame.on( 'select', function () {
							frame.state().get( 'selection' ).each( function ( att ) {
								$list.append( item( att.toJSON().url ) );
							} );
							empty();
						} );
						frame.open();
					} );
					$box.on( 'click', '.tdt-gallery__reset', function ( e ) {
						e.preventDefault();
						$list.empty();
						$.each( $box.data( 'defaults' ) || [], function ( i, url ) {
							$list.append( item( url ) );
						} );
						empty();
					} );
					empty();
				} );
			} );
		</script>
		<style>
			.tdt-acc { max-width: 1600px; margin: 0 0 10px; border: 1px solid #c3c4c7; border-radius: 6px; background: #fff; }
			.tdt-acc__title { padding: 12px 16px; font-size: 15px; font-weight: 600; cursor: pointer; user-select: none; }
			.tdt-acc[open] > .tdt-acc__title { border-bottom: 1px solid #dcdcde; background: #f6f7f7; }
			.tdt-acc__title:hover { color: #2271b1; }
			.tdt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 18px 28px; padding: 18px 16px 20px; }
			.tdt-row { grid-column: 1 / -1; padding: 12px 14px 14px; border: 1px solid #dcdcde; border-radius: 6px; background: #fafafa; }
			.tdt-row__title { margin: 0 0 10px; font-weight: 600; }
			.tdt-row__fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px 20px; }
			.tdt-row .tdt-f__label { font-weight: 400; color: #50575e; }
			.tdt-row > .description { margin: 10px 0 0; }
			.tdt-f { min-width: 0; }
			.tdt-f__label { display: block; margin: 0 0 6px; font-weight: 600; line-height: 1.4; }
			.tdt-f--checkbox { display: grid; grid-template-columns: auto 1fr; align-items: start; gap: 2px 8px; }
			.tdt-f--checkbox .tdt-f__ctl { display: contents; }
			.tdt-f--checkbox .tdt-f__label { grid-column: 2; grid-row: 1; margin: 0; }
			.tdt-f--checkbox input[type=checkbox] { grid-column: 1; grid-row: 1; margin: 2px 0 0; }
			.tdt-f--checkbox .description { grid-column: 2; grid-row: 2; margin: 0; }
			.tdt-f--textarea, .tdt-f--lines, .tdt-f--hero_items, .tdt-f--brand_items, .tdt-f--gallery, .tdt-f--terms, .tdt-f--term { grid-column: 1 / -1; }
			.tdt-f .regular-text, .tdt-f select, .tdt-f input[type=url], .tdt-f input[type=text] { width: 100%; max-width: none; }
			.tdt-f input[type=number] { width: 120px; }
			.tdt-f .description { margin: 6px 0 0; }
			.tdt-f--image .regular-text { width: calc(100% - 130px); }
			.tdt-hslides__list { margin: 0 0 10px; padding: 0; list-style: none; max-width: none; }
			.tdt-hslide { margin: 0 0 12px; border: 1px solid #c3c4c7; border-radius: 6px; background: #fff; }
			.tdt-hslide__bar { display: flex; align-items: center; gap: 10px; padding: 8px 12px; border-bottom: 1px solid #f0f0f1; }
			.tdt-hslide__handle { cursor: move; color: #8c8f94; }
			.tdt-hslide__summary { flex: 1; overflow: hidden; color: #646970; white-space: nowrap; text-overflow: ellipsis; }
			.tdt-hslide__up, .tdt-hslide__down { font-size: 16px; text-decoration: none; }
			.tdt-hslide__body { display: grid; grid-template-columns: 280px 1fr; gap: 16px; padding: 12px; }
			.tdt-hslide.is-collapsed .tdt-hslide__body { display: none; }
			.tdt-hslide.is-collapsed .tdt-hslide__bar { border-bottom: 0; }
			.tdt-hslide__img { display: block; width: 100%; aspect-ratio: 12 / 5; margin: 0 0 8px; object-fit: cover; border-radius: 4px; background: #1b1d22; }
			.tdt-hslide__media .button { margin: 6px 0 10px; }
			.tdt-hslide__field { display: block; margin: 0 0 10px; }
			.tdt-hslide__field > span { display: block; margin: 0 0 4px; font-weight: 600; }
			.tdt-hslide__row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
			.tdt-hslide.ui-sortable-placeholder { visibility: visible !important; height: 48px; border: 2px dashed #2271b1; background: #f0f6fc; }
			@media (max-width: 900px) { .tdt-hslide__body { grid-template-columns: 1fr; } }
			.tdt-f--catsort { grid-column: 1 / -1; }
			.tdt-f--catsort[hidden] { display: none; }
			.tdt-catsort { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 8px 12px; max-width: 1100px; margin: 0; padding: 0; list-style: none; }
			.tdt-catsort li { display: flex; align-items: center; gap: 8px; margin: 0; padding: 8px 10px; border: 1px solid #c3c4c7; border-radius: 4px; background: #fff; cursor: move; }
			.tdt-catsort__handle { color: #8c8f94; }
			.tdt-catsort li.ui-sortable-helper { box-shadow: 0 4px 12px rgba(0,0,0,.15); }
			.tdt-gallery__list { margin: 0 0 10px; padding: 0; list-style: none; font-size: 0; }
			.tdt-gallery__item { position: relative; display: inline-block; vertical-align: top; width: 200px; height: 90px; margin: 0 10px 10px 0; border: 1px solid #c3c4c7; border-radius: 4px; overflow: hidden; background: #1b1d22; cursor: move; }
			.tdt-gallery__item img { width: 100%; height: 100%; object-fit: cover; display: block; }
			.tdt-gallery__remove { position: absolute; top: 4px; right: 4px; width: 24px; height: 24px; padding: 0; border: 0; border-radius: 50%; background: rgba(0,0,0,.7); color: #fff; font-size: 16px; line-height: 24px; cursor: pointer; }
			.tdt-gallery__remove:hover { background: #d63638; }
			.tdt-gallery__item.ui-sortable-placeholder { visibility: visible !important; border: 2px dashed #2271b1; background: #f0f6fc; }
			.tdt-gallery__empty { margin: 0 0 10px; font-style: italic; }
			.tdt-brands-editor__list { margin: 0 0 10px; padding: 0; list-style: none; max-width: 980px; }
			.tdt-brand-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 10px; margin: 0 0 8px; padding: 8px 10px; border: 1px solid #c3c4c7; border-radius: 4px; background: #fff; }
			.tdt-brand-row__handle { cursor: move; color: #8c8f94; }
			.tdt-brand-row__img { width: 96px; height: 44px; object-fit: contain; border: 1px solid #f0f0f1; background: #fff; }
			.tdt-brand-row__name { width: 180px !important; }
			.tdt-brand-row__link { max-width: 280px; }
			.tdt-brand-row__url { width: 260px !important; }
			.tdt-brand-row__remove { margin-left: auto; width: 26px; height: 26px; padding: 0; border: 0; border-radius: 50%; background: #f0f0f1; font-size: 16px; line-height: 26px; cursor: pointer; }
			.tdt-brand-row__remove:hover { background: #d63638; color: #fff; }
			.tdt-brand-row.ui-sortable-placeholder { visibility: visible !important; height: 60px; border: 2px dashed #2271b1; background: #f0f6fc; }
		</style>
		<?php
	}
}
