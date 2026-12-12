<?php
/**
 * TeDotamos: carga el código propio del tema (todo lo que no viene de Martfury).
 *
 * @package TeDotamos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-updater.php';
require_once __DIR__ . '/class-admin.php';
require_once __DIR__ . '/class-migration.php';
require_once __DIR__ . '/class-legacy-plugins.php';
require_once __DIR__ . '/class-templates.php';
require_once __DIR__ . '/class-template-v1.php';
require_once __DIR__ . '/class-category-icons.php';
require_once __DIR__ . '/class-translations.php';
require_once __DIR__ . '/class-search.php';
require_once __DIR__ . '/class-checkout-terms.php';
require_once __DIR__ . '/class-cookie-notice.php';
require_once __DIR__ . '/class-archive-seo.php';
require_once __DIR__ . '/class-site-seo.php';
require_once __DIR__ . '/class-term-redirects.php';

TeDotamos_Updater::init();
TeDotamos_Legacy_Plugins::init();
TeDotamos_Templates::init();
TeDotamos_Category_Icons::init();
TeDotamos_Archive_SEO::init();
TeDotamos_Site_SEO::init();
TeDotamos_Term_Redirects::init();
TeDotamos_Search::init();
TeDotamos_Translations::init();
// Fuera de is_admin(): "after_switch_theme" puede dispararse en la primera visita al front.
TeDotamos_Migration::init();

if ( is_admin() ) {
	TeDotamos_Admin::init();
}
