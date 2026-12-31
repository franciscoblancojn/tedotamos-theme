<?php
/**
 * TeDotamos: SEO general del sitio (complementa a Rank Math, que sigue siendo el plugin de SEO).
 *
 * - Inicio y tienda: título y meta description propios si la página no tiene unos puestos a mano en Rank Math.
 * - Inicio: un solo H1 (el del banner de V1; el logo pasa a <p>). Página de categorías de V1: idem (el título de la
 *   página deja de ser H1 porque el banner ya lo tiene).
 * - Título roto «… - <sitio><texto>»: se quita lo que queda pegado después del nombre del sitio.
 * - Schema de la portada: sin `Article` ni `Person` (la portada no es un artículo); la organización se llama como la
 *   marca (`name` = nombre del sitio) y conserva la razón social en `legalName`.
 * - Schema de productos: `brand` con la marca del producto (WooCommerce Brands) si Rank Math no la pone, y
 *   `hasMerchantReturnPolicy` en la oferta (5 días, según la página de cambios y devoluciones).
 * - `BreadcrumbList` en productos, categorías y marcas (Inicio › categoría padre › subcategoría › página; en productos,
 *   la categoría principal de Rank Math o la más profunda) si Rank Math no la genera, enlazada desde la página.
 * - Categorías de ofertas (slug en NOINDEX_CAT_SLUGS y sus hijas): `noindex, follow` y fuera del sitemap.
 * - Carrito, finalizar compra y mi cuenta fuera del sitemap.
 * - Enlaces de acción de favoritos y comparar (`?add-to-wishlist=`, `?add_to_compare=`, `?remove_compare_item=`):
 *   `Disallow` en robots.txt y `rel="nofollow"` en los botones, para que Google no rastree cientos de copias de
 *   cada página (Search Console las listaba como «Página alternativa con etiqueta canónica adecuada»).
 * - /llms.txt propio (reemplaza al de Rank Math): quiénes somos, categorías y marcas con su descripción y páginas
 *   de información. Filtro `tedotamos_llms_txt` (false = dejar el de Rank Math).
 *
 * @package TeDotamos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TeDotamos_Site_SEO {

	/** Categorías de producto (y sus hijas) que no se indexan: promociones, no temas. */
	const NOINDEX_CAT_SLUGS = array( 'ofertas', 'oferta-10', 'oferta-5' );

	const LLMS_CACHE = 'tedotamos_llms_txt';

	public static function init() {
		add_filter( 'rank_math/frontend/title', array( __CLASS__, 'title' ), 20 );
		add_filter( 'rank_math/frontend/description', array( __CLASS__, 'description' ), 20 );
		add_filter( 'rank_math/frontend/robots', array( __CLASS__, 'robots' ), 20 );
		add_filter( 'rank_math/sitemap/entry', array( __CLASS__, 'sitemap_entry' ), 20, 3 );
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'json_ld' ), 99 );
		add_filter( 'tedotamos_site_title_tag', array( __CLASS__, 'site_title_tag' ) );
		add_filter( 'tedotamos_page_title_tag', array( __CLASS__, 'page_title_tag' ) );
		add_action( 'init', array( __CLASS__, 'serve_llms_txt' ), 1 );
		add_filter( 'robots_txt', array( __CLASS__, 'robots_txt' ), 100, 2 );
		foreach ( array( 'wcboost_wishlist_loop_add_to_wishlist_link', 'wcboost_wishlist_single_add_to_wishlist_link', 'wcboost_products_compare_loop_add_to_compare_link', 'wcboost_products_compare_single_add_to_compare_link' ) as $hook ) {
			add_filter( $hook, array( __CLASS__, 'nofollow_link' ), 20 );
		}
		foreach ( array( 'edited_term', 'created_term', 'delete_term', 'save_post_page' ) as $hook ) {
			add_action( $hook, array( __CLASS__, 'clear_llms_cache' ) );
		}
	}

	// ------------------------------------------------------------------ títulos y descripciones

	private static function site() {
		return html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' );
	}

	/** Valor propio de Rank Math para una página (post meta), vacío si no hay. */
	private static function custom( $post_id, $key ) {
		return $post_id ? trim( (string) get_post_meta( $post_id, $key, true ) ) : '';
	}

	private static function shop_id() {
		return function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	}

	public static function title( $title ) {
		if ( is_front_page() && '' === self::custom( (int) get_option( 'page_on_front' ), 'rank_math_title' ) ) {
			$title = 'Dotación, Calzado de Seguridad y EPP para Empresas | ' . self::site();
		} elseif ( function_exists( 'is_shop' ) && is_shop() && '' === self::custom( self::shop_id(), 'rank_math_title' ) ) {
			$title = 'Tienda: Dotación, Calzado de Seguridad y EPP | ' . self::site();
		}

		return self::fix_glued_site_name( (string) $title );
	}

	/** «Seguridad Industrial - TeDotamos.comSeguridad Industrial» → «Seguridad Industrial - TeDotamos.com». */
	public static function fix_glued_site_name( $title ) {
		$site = self::site();
		if ( '' === $site ) {
			return $title;
		}

		return (string) preg_replace( '/(' . preg_quote( $site, '/' ) . ')(?=\p{L}).*$/iu', '$1', $title );
	}

	public static function description( $description ) {
		if ( is_front_page() && '' === self::custom( (int) get_option( 'page_on_front' ), 'rank_math_description' ) ) {
			return 'Dotación, calzado de seguridad, EPP, impermeables y botiquines para empresas en Colombia: marcas como 3M, Croydon e Insafe, precio de fábrica y despacho nacional.';
		}
		if ( function_exists( 'is_shop' ) && is_shop() && '' === self::custom( self::shop_id(), 'rank_math_description' ) ) {
			$count = (int) wp_count_posts( 'product' )->publish;

			return sprintf( '%d productos para empresas: dotación y vestuario, calzado de seguridad, EPP, ropa impermeable y equipos de emergencia, con precio de fábrica y despacho a todo Colombia.', $count );
		}

		return $description;
	}

	// ------------------------------------------------------------------ noindex y sitemap

	/** ¿El término es una categoría de ofertas (o hija de una)? */
	public static function is_noindex_term( $term ) {
		if ( ! $term instanceof WP_Term || 'product_cat' !== $term->taxonomy ) {
			return false;
		}
		$slugs = (array) apply_filters( 'tedotamos_noindex_cat_slugs', self::NOINDEX_CAT_SLUGS );
		if ( in_array( $term->slug, $slugs, true ) ) {
			return true;
		}
		foreach ( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) as $id ) {
			$parent = get_term( $id, 'product_cat' );
			if ( $parent instanceof WP_Term && in_array( $parent->slug, $slugs, true ) ) {
				return true;
			}
		}

		return false;
	}

	public static function robots( $robots ) {
		if ( is_tax( 'product_cat' ) && self::is_noindex_term( get_queried_object() ) ) {
			$robots          = (array) $robots;
			$robots['index'] = 'noindex';
			$robots['follow'] = 'follow';
		}

		return $robots;
	}

	/** IDs de carrito, finalizar compra y mi cuenta. */
	private static function private_page_ids() {
		if ( ! function_exists( 'wc_get_page_id' ) ) {
			return array();
		}

		return array_filter( array_map( 'intval', array( wc_get_page_id( 'cart' ), wc_get_page_id( 'checkout' ), wc_get_page_id( 'myaccount' ) ) ) );
	}

	public static function sitemap_entry( $url, $type = '', $object = null ) {
		if ( 'term' === $type && self::is_noindex_term( $object ) ) {
			return false;
		}
		// Rank Math pasa las entradas como objetos de su propia consulta (stdClass), no como WP_Post.
		if ( 'post' === $type && is_object( $object ) && isset( $object->ID ) && in_array( (int) $object->ID, self::private_page_ids(), true ) ) {
			return false;
		}

		return $url;
	}

	// ------------------------------------------------------------------ enlaces de acción (favoritos y comparar)

	/** Parámetros de acción que no deben rastrearse (cambian la sesión, no el contenido). */
	const ACTION_PARAMS = array( 'add-to-wishlist', 'remove-from-wishlist', 'add_to_compare', 'add-to-compare', 'remove_compare_item' );

	public static function robots_txt( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$params = (array) apply_filters( 'tedotamos_robots_action_params', self::ACTION_PARAMS );
		$lines  = array();
		foreach ( $params as $param ) {
			$line = 'Disallow: /*?*' . $param . '=';
			if ( false === strpos( $output, $line ) ) {
				$lines[] = $line;
			}
		}
		if ( ! $lines ) {
			return $output;
		}
		$block = "# TeDotamos: botones de favoritos y comparar\n" . implode( "\n", $lines ) . "\n";
		// Dentro del grupo «User-agent: *» (antes de la primera línea Sitemap, si la hay).
		$pos = strpos( $output, 'Sitemap:' );
		return false === $pos ? rtrim( $output ) . "\n" . $block : substr( $output, 0, $pos ) . $block . "\n" . substr( $output, $pos );
	}

	public static function nofollow_link( $html ) {
		if ( ! is_string( $html ) || false !== strpos( $html, 'rel="nofollow' ) ) {
			return $html;
		}

		return preg_replace( '/<a\s/', '<a rel="nofollow" ', $html, 1 );
	}

	// ------------------------------------------------------------------ H1 únicos

	public static function site_title_tag( $tag ) {
		return ( class_exists( 'TeDotamos_Template_V1' ) && TeDotamos_Template_V1::is_v1_front_page() ) ? 'p' : $tag;
	}

	public static function page_title_tag( $tag ) {
		if ( class_exists( 'TeDotamos_Template_V1' ) && is_page() && TeDotamos_Template_V1::CATEGORIES_TEMPLATE === get_page_template_slug() ) {
			return 'p';
		}

		return $tag;
	}

	// ------------------------------------------------------------------ schema

	public static function json_ld( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		foreach ( $data as $key => $entity ) {
			if ( ! is_array( $entity ) ) {
				continue;
			}
			$types = (array) ( $entity['@type'] ?? array() );
			if ( is_front_page() && array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle', 'Person' ) ) ) {
				unset( $data[ $key ] );
				continue;
			}
			if ( isset( $entity['@id'] ) && '#organization' === substr( (string) $entity['@id'], -13 ) && ! empty( $entity['legalName'] ) ) {
				$data[ $key ]['name'] = self::site();
			}
			if ( is_singular( 'product' ) && array_intersect( $types, array( 'Product', 'ProductGroup' ) ) && empty( $entity['brand'] ) ) {
				$brand = self::product_brand( get_queried_object_id() );
				if ( $brand ) {
					$data[ $key ]['brand'] = array( '@type' => 'Brand', 'name' => $brand );
				}
			}
			if ( is_singular( 'product' ) && array_intersect( $types, array( 'Product', 'ProductGroup' ) ) && ! empty( $entity['offers'] ) ) {
				$data[ $key ]['offers'] = self::add_return_policy( $entity['offers'] );
			}
		}

		$has_breadcrumb = false;
		foreach ( $data as $entity ) {
			if ( is_array( $entity ) && in_array( 'BreadcrumbList', (array) ( $entity['@type'] ?? array() ), true ) ) {
				$has_breadcrumb = true;
			}
		}
		if ( ! $has_breadcrumb ) {
			$items = self::breadcrumb_items();
			if ( count( $items ) > 1 ) {
				$list = array();
				foreach ( $items as $i => $item ) {
					$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'item' => $item[1] );
				}
				$id                     = self::current_url() . '#breadcrumb';
				$data['BreadcrumbList'] = array( '@type' => 'BreadcrumbList', '@id' => $id, 'itemListElement' => $list );
				foreach ( $data as $key => $entity ) {
					if ( is_array( $entity ) && array_intersect( (array) ( $entity['@type'] ?? array() ), array( 'WebPage', 'ItemPage', 'CollectionPage' ) ) && empty( $entity['breadcrumb'] ) ) {
						$data[ $key ]['breadcrumb'] = array( '@id' => $id );
					}
				}
			}
		}

		return $data;
	}

	// ------------------------------------------------------------------ schema: marca, devoluciones y migas de pan

	/**
	 * Política de devoluciones (MerchantReturnPolicy) según la página de cambios y devoluciones del sitio: 5 días
	 * hábiles, por correo/transportadora, envío a cargo del comprador en cambios voluntarios. Filtro
	 * `tedotamos_return_policy` (array; vacío = no publicar).
	 */
	private static function return_policy() {
		$page   = get_page_by_path( 'reembolso_devoluciones' );
		$policy = array(
			'@type'                => 'MerchantReturnPolicy',
			'applicableCountry'    => 'CO',
			'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
			'merchantReturnDays'   => 5,
			'returnMethod'         => 'https://schema.org/ReturnByMail',
			'returnFees'           => 'https://schema.org/ReturnFeesCustomerResponsibility',
		);
		if ( $page ) {
			$policy['merchantReturnLink'] = get_permalink( $page );
		}

		return apply_filters( 'tedotamos_return_policy', $policy );
	}

	private static function add_return_policy( $offers ) {
		$policy = self::return_policy();
		if ( empty( $policy ) || ! is_array( $offers ) ) {
			return $offers;
		}
		if ( isset( $offers['@type'] ) ) {
			if ( empty( $offers['hasMerchantReturnPolicy'] ) ) {
				$offers['hasMerchantReturnPolicy'] = $policy;
			}

			return $offers;
		}
		foreach ( $offers as $i => $offer ) {
			if ( is_array( $offer ) && empty( $offer['hasMerchantReturnPolicy'] ) ) {
				$offers[ $i ]['hasMerchantReturnPolicy'] = $policy;
			}
		}

		return $offers;
	}

	/** Nombre de la marca del producto (WooCommerce Brands), vacío si no tiene. */
	private static function product_brand( $product_id ) {
		if ( ! taxonomy_exists( 'product_brand' ) ) {
			return '';
		}
		$terms = get_the_terms( $product_id, 'product_brand' );
		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}

		return html_entity_decode( $terms[0]->name, ENT_QUOTES, 'UTF-8' );
	}

	private static function current_url() {
		if ( is_singular() ) {
			return get_permalink( get_queried_object_id() );
		}
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );

			return is_string( $link ) ? $link : home_url( '/' );
		}

		return home_url( '/' );
	}

	/** Cadena de un término con sus padres: [[nombre, url], …] desde la raíz. */
	private static function term_chain( $term ) {
		$chain = array();
		while ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( is_string( $link ) ) {
				array_unshift( $chain, array( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ), $link ) );
			}
			$term = $term->parent ? get_term( $term->parent, $term->taxonomy ) : null;
		}

		return $chain;
	}

	/** Categoría que se muestra para un producto: la principal de Rank Math o la más profunda. */
	private static function product_category( $product_id ) {
		$primary = (int) get_post_meta( $product_id, 'rank_math_primary_product_cat', true );
		if ( $primary ) {
			$term = get_term( $primary, 'product_cat' );
			if ( $term instanceof WP_Term ) {
				return $term;
			}
		}
		$terms = get_the_terms( $product_id, 'product_cat' );
		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return null;
		}
		$best = null;
		$best_depth = -1;
		foreach ( $terms as $term ) {
			$depth = count( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
			if ( $depth > $best_depth ) {
				$best = $term;
				$best_depth = $depth;
			}
		}

		return $best;
	}

	/**
	 * Migas de pan para el schema (BreadcrumbList) en productos, categorías y marcas: Inicio › categoría padre ›
	 * subcategoría › página. Las mismas que se ven en la página (sin la tienda, que no aporta).
	 */
	private static function breadcrumb_items() {
		$items = array( array( __( 'Inicio', 'martfury' ), home_url( '/' ) ) );
		if ( is_singular( 'product' ) ) {
			$id   = get_queried_object_id();
			$cat  = self::product_category( $id );
			$items = array_merge( $items, $cat ? self::term_chain( $cat ) : array() );
			$items[] = array( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), get_permalink( $id ) );
		} elseif ( is_tax( array( 'product_cat', 'product_brand' ) ) ) {
			$items = array_merge( $items, self::term_chain( get_queried_object() ) );
		} else {
			return array();
		}

		return $items;
	}

	// ------------------------------------------------------------------ llms.txt

	public static function serve_llms_txt() {
		$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$home = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
		if ( $home . '/llms.txt' !== $path || ! apply_filters( 'tedotamos_llms_txt', true ) ) {
			return;
		}
		$body = get_transient( self::LLMS_CACHE );
		if ( false === $body ) {
			$body = self::llms_txt();
			set_transient( self::LLMS_CACHE, $body, 6 * HOUR_IN_SECONDS );
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto plano
		exit;
	}

	public static function clear_llms_cache() {
		delete_transient( self::LLMS_CACHE );
	}

	private static function plain( $html, $max = 220 ) {
		$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' ) ) );
		if ( function_exists( 'mb_strlen' ) && mb_strlen( $text ) > $max ) {
			$text = rtrim( mb_substr( $text, 0, $max - 1 ) ) . '…';
		}

		return $text;
	}

	private static function line( $name, $url, $text = '' ) {
		if ( ! is_string( $url ) || '' === $url ) {
			return ''; // get_term_link() puede devolver WP_Error
		}
		$name = self::plain( $name, 120 );

		return '- [' . $name . '](' . $url . ')' . ( '' !== $text ? ': ' . $text : '' ) . "\n";
	}

	/** Contenido de /llms.txt (Markdown, formato llmstxt.org). */
	public static function llms_txt() {
		$site  = self::site();
		$out   = '# ' . $site . "\n\n";
		$tag   = self::plain( get_bloginfo( 'description' ), 300 );
		$out  .= '> ' . ( '' !== $tag ? $tag . ' ' : '' ) . 'Tienda en línea para empresas en Colombia: dotación y vestuario de trabajo, calzado de seguridad, elementos de protección personal (EPP), ropa impermeable, señalización y equipos de emergencia, con despacho a todo el país.' . "\n\n";
		$count = (int) wp_count_posts( 'product' )->publish;
		$out  .= sprintf( "Catálogo: %d productos. Tienda: %s\n\n", $count, function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) );

		// Categorías principales con sus subcategorías.
		$top = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true ) );
		$lines = '';
		foreach ( is_wp_error( $top ) ? array() : $top as $cat ) {
			if ( self::is_noindex_term( $cat ) || in_array( $cat->slug, array( 'uncategorized', 'sin-categorizar' ), true ) ) {
				continue;
			}
			$lines   .= self::line( $cat->name, get_term_link( $cat ), self::plain( $cat->description ) );
			$children = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $cat->term_id, 'hide_empty' => true ) );
			foreach ( is_wp_error( $children ) ? array() : $children as $child ) {
				$lines .= '  ' . self::line( $child->name, get_term_link( $child ), self::plain( $child->description, 160 ) );
			}
		}
		if ( '' !== $lines ) {
			$out .= "## Categorías\n\n" . $lines . "\n";
		}

		// Marcas con productos y descripción.
		if ( taxonomy_exists( 'product_brand' ) ) {
			$brands = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => true ) );
			$lines  = '';
			if ( ! is_wp_error( $brands ) ) {
				foreach ( $brands as $brand ) {
					$desc = self::plain( $brand->description );
					if ( '' !== $desc ) {
						$lines .= self::line( $brand->name, get_term_link( $brand ), $desc );
					}
				}
			}
			if ( '' !== $lines ) {
				$out .= "## Marcas\n\n" . $lines . "\n";
			}
		}

		// Páginas de información: publicadas, indexables, sin carrito / finalizar compra / mi cuenta ni portada.
		$skip  = array_merge( self::private_page_ids(), array( (int) get_option( 'page_on_front' ), self::shop_id() ) );
		$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'title', 'order' => 'ASC' ) );
		$lines = '';
		foreach ( $pages as $page ) {
			$robots = (array) get_post_meta( $page->ID, 'rank_math_robots', true );
			if ( in_array( (int) $page->ID, $skip, true ) || in_array( 'noindex', $robots, true ) ) {
				continue;
			}
			$lines .= self::line( get_the_title( $page ), get_permalink( $page ) );
		}
		if ( '' !== $lines ) {
			$out .= "## Información\n\n" . $lines . "\n";
		}

		$out .= "## Opcional\n\n" . self::line( 'Mapa del sitio', home_url( '/sitemap_index.xml' ) );

		return (string) apply_filters( 'tedotamos_llms_txt_content', $out );
	}
}
