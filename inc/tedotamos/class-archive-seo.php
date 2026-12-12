<?php
/**
 * TeDotamos: SEO de los archivos de categoría y de marca de productos.
 *
 * El catálogo (layout 10 de Martfury) oculta el título de la página, así que el único H1 era el que se escribía a
 * mano dentro de la descripción del término. Las marcas y las categorías sin esa descripción quedaban sin H1, con
 * el título genérico «<término> - <sitio>» y sin meta description. Además, la descripción que llega por la API
 * REST pasa por kses y pierde el HTML (H1, div, estilos). Aquí, solo cuando falta:
 *
 * - H1 con el nombre del término, en una caja junto a la descripción (si la descripción ya trae un <h1>, no se toca).
 * - Título SEO (Rank Math) «<término> | Precio de fábrica en Colombia | <sitio>» si el término no tiene uno propio
 *   que incluya el nombre del sitio. Los títulos escritos a mano antes de 2026-12 (sin el nombre de la tienda, con
 *   «2026», productos que ya no hay o slugs) se ignoran; para fijar uno propio basta con incluir el nombre del sitio
 *   (o usar el filtro `tedotamos_archive_keep_seo_title`).
 * - Meta description (Rank Math) a partir del nombre y la cantidad de productos si no hay descripción ni una propia.
 *
 * Filtros: `tedotamos_archive_h1`, `tedotamos_archive_seo_title`, `tedotamos_archive_seo_description`.
 *
 * @package TeDotamos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TeDotamos_Archive_SEO {

	const TAXONOMIES = array( 'product_cat', 'product_brand' );

	public static function init() {
		// Antes que la descripción de Martfury (woocommerce_archive_description, prioridad 10).
		add_action( 'woocommerce_archive_description', array( __CLASS__, 'render_header' ), 9 );
		// Tras las migas de pan (martfury_page_header, prioridad 10).
		add_action( 'martfury_after_header', array( __CLASS__, 'render_banner' ), 20 );
		add_filter( 'rank_math/frontend/title', array( __CLASS__, 'seo_title' ), 20 );
		add_filter( 'rank_math/frontend/description', array( __CLASS__, 'seo_description' ), 20 );
	}

	/** Término del archivo actual (categoría o marca de producto), o null. */
	public static function term() {
		if ( ! is_tax( self::TAXONOMIES ) ) {
			return null;
		}
		$term = get_queried_object();

		return $term instanceof WP_Term ? $term : null;
	}

	private static function has_h1( WP_Term $term ) {
		return false !== stripos( (string) $term->description, '<h1' );
	}

	/** Texto del H1: el nombre del término. */
	public static function h1_text( WP_Term $term ) {
		return (string) apply_filters( 'tedotamos_archive_h1', html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ), $term );
	}

	/**
	 * Caja con H1 + descripción. Reemplaza la salida de Martfury solo para este término (que imprimiría la misma
	 * descripción otra vez sin H1).
	 */
	public static function render_header() {
		if ( function_exists( 'is_shop' ) && is_shop() && ! is_search() && absint( get_query_var( 'paged' ) ) < 2 ) {
			$h1 = (string) apply_filters( 'tedotamos_shop_h1', 'Tienda: dotación, calzado de seguridad y EPP para empresas' );
			echo '<div class="term-description tdt-term-header"><h1 class="tdt-term-header__title">' . esc_html( $h1 ) . '</h1></div>';

			return;
		}
		// Categorías y marcas: el encabezado es el banner de ancho completo (render_banner()).
	}

	/**
	 * Primera imagen de «Banners» de la categoría (term meta de Martfury `mf_cat_banners_id`), o ''. Si no tiene y
	 * está marcada la opción «banner_inherit» de Plantilla V1 → Banners, sube por padre, abuelo… hasta encontrar una.
	 */
	private static function banner_image( WP_Term $term ) {
		$ids = array( $term->term_id );
		if ( TeDotamos_Template_V1::get( 'banner_inherit' ) && is_taxonomy_hierarchical( $term->taxonomy ) ) {
			$ids = array_merge( $ids, get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ); // del más cercano al más lejano
		}
		foreach ( $ids as $term_id ) {
			foreach ( array_filter( explode( ',', (string) get_term_meta( $term_id, 'mf_cat_banners_id', true ) ) ) as $id ) {
				$url = wp_get_attachment_image_url( absint( $id ), 'full' );
				if ( $url ) {
					return $url;
				}
			}
		}

		return '';
	}

	/**
	 * Limpia el HTML de la descripción para el banner: sin estilos ni clases en línea (traen caja blanca y colores
	 * oscuros pensados para fondo claro), los <span> pasan a la clase de acento y los títulos menores a párrafos.
	 */
	private static function clean_html( $html ) {
		$html = preg_replace( '#<h[2-6]\b[^>]*>#i', '<p>', (string) $html );
		$html = preg_replace( '#</h[2-6]>#i', '</p>', $html );
		$html = preg_replace( '#\s(?:style|class)=(?:"[^"]*"|\'[^\']*\')#i', '', $html );
		$html = preg_replace( '#<span\b[^>]*>#i', '<span class="tdt-banner__accent">', $html );
		$html = wp_kses(
			$html,
			array(
				'p'      => array(),
				'strong' => array(),
				'b'      => array(),
				'em'     => array(),
				'br'     => array(),
				'ul'     => array(),
				'ol'     => array(),
				'li'     => array(),
				'a'      => array( 'href' => true ),
				'span'   => array( 'class' => true ),
			)
		);

		return trim( preg_replace( '#<p>\s*</p>#i', '', $html ) );
	}

	/**
	 * Banner de ancho completo justo después de las migas de pan (hook `martfury_after_header`), con el aspecto del
	 * hero de la portada pero fijo: imagen de banner de la categoría de fondo (o el degradado oscuro del hero si no
	 * tiene) y texto claro. El título es el H1; si la descripción trae su propio <h1>, se reutiliza (con su acento) y
	 * el resto pasa a texto. Sustituye a la descripción de Martfury, que quedaba en una caja blanca junto al filtro.
	 */
	public static function render_banner() {
		$term = self::term();
		if ( ! $term || absint( get_query_var( 'paged' ) ) > 1 ) {
			return;
		}
		self::remove_martfury_description();

		$title = esc_html( self::h1_text( $term ) );
		$text  = (string) $term->description;
		if ( preg_match( '#<h1\b[^>]*>(.*?)</h1>#is', $text, $m ) ) {
			$title = self::clean_html( $m[1] );
			$text  = preg_replace( '#<h1\b.*?</h1>#is', '', $text, 1 );
		}
		$text  = self::clean_html( $text );
		$image = self::banner_image( $term );

		echo '<section class="tdt-hero tdt-term-banner' . ( $image ? ' tdt-term-banner--image' : '' ) . '">';
		if ( $image ) {
			echo '<img class="tdt-term-banner__bg" src="' . esc_url( $image ) . '" alt="" aria-hidden="true" decoding="async" fetchpriority="high" data-no-lazy="1">';
		}
		echo '<div class="tdt-container tdt-term-banner__inner"><h1 class="tdt-term-banner__title">' . $title . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( '' !== $text ) {
			echo '<div class="tdt-term-banner__text">' . wpautop( $text ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div></section>';
	}

	/** Quita el callback `taxonomy_archive_description` de Martfury (prioridad 10 o tras el contenido). */
	private static function remove_martfury_description() {
		global $wp_filter;
		foreach ( array( 'woocommerce_archive_description', 'woocommerce_after_main_content' ) as $hook ) {
			if ( empty( $wp_filter[ $hook ] ) ) {
				continue;
			}
			foreach ( $wp_filter[ $hook ]->callbacks as $priority => $callbacks ) {
				foreach ( $callbacks as $cb ) {
					if ( is_array( $cb['function'] ) && 'taxonomy_archive_description' === $cb['function'][1] ) {
						remove_action( $hook, $cb['function'], $priority );
					}
				}
			}
		}
	}

	/** ¿El término tiene un valor propio en Rank Math (term meta)? */
	private static function has_custom( WP_Term $term, $key ) {
		return '' !== trim( (string) get_term_meta( $term->term_id, $key, true ) );
	}

	/**
	 * ¿Se respeta el título SEO propio del término? Solo si existe y lleva el nombre del sitio (sin «.com»).
	 */
	public static function keep_custom_title( WP_Term $term ) {
		$custom = trim( (string) get_term_meta( $term->term_id, 'rank_math_title', true ) );
		$site   = preg_replace( '/\.[a-z]{2,}$/i', '', html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ) );
		$keep   = '' !== $custom && '' !== $site && false !== mb_stripos( $custom, $site );

		return (bool) apply_filters( 'tedotamos_archive_keep_seo_title', $keep, $term, $custom );
	}

	public static function seo_title( $title ) {
		$term = self::term();
		if ( ! $term || self::keep_custom_title( $term ) ) {
			return $title;
		}
		$name = html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' );
		$new  = sprintf( '%s | Precio de fábrica en Colombia | %s', $name, get_bloginfo( 'name' ) );

		return (string) apply_filters( 'tedotamos_archive_seo_title', $new, $term, $title );
	}

	public static function seo_description( $description ) {
		$term = self::term();
		if ( ! $term || $term->count < 1 || '' !== trim( (string) $description ) || self::has_custom( $term, 'rank_math_description' ) ) {
			return $description;
		}
		$name  = html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' );
		$count = (int) $term->count;
		$new   = 'product_brand' === $term->taxonomy
			? sprintf( 'Productos %1$s para empresas en Colombia: %2$d referencias con precio de fábrica y despacho a todo el país en %3$s.', $name, $count, get_bloginfo( 'name' ) )
			: sprintf( '%1$s para empresas en Colombia: %2$d referencias con precio de fábrica y despacho a todo el país. Compra en %3$s.', $name, $count, get_bloginfo( 'name' ) );

		return (string) apply_filters( 'tedotamos_archive_seo_description', $new, $term, $description );
	}
}
