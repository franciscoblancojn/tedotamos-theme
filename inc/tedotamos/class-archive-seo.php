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
 * - Título SEO (Rank Math) «<término> | Precio de fábrica en Colombia | <sitio>» si el término no tiene uno propio.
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
		$term = self::term();
		if ( ! $term || self::has_h1( $term ) ) {
			return;
		}
		if ( absint( get_query_var( 'paged' ) ) > 1 ) {
			return; // en la página 2+ basta el título; Martfury también omite la descripción ahí si está configurado
		}
		self::remove_martfury_description();

		echo '<div class="term-description tdt-term-header">';
		echo '<h1 class="tdt-term-header__title">' . esc_html( self::h1_text( $term ) ) . '</h1>';
		if ( '' !== trim( wp_strip_all_tags( $term->description ) ) ) {
			echo '<div class="tdt-term-header__text">' . wc_format_content( wp_kses_post( $term->description ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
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

	public static function seo_title( $title ) {
		$term = self::term();
		if ( ! $term || self::has_custom( $term, 'rank_math_title' ) ) {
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
