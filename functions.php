<?php
/**
 * HaatBazar functions.
 *
 * @package HaatBazar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'haatbazar_setup' ) ) {
	/**
	 * Theme setup.
	 */
	function haatbazar_setup() {
		load_theme_textdomain( 'haatbazar', get_template_directory() . '/languages' );
		// Load the bundled translation file for the current locale (e.g. bn_BD)
		// so shipped language files work even before a language pack exists.
		$haatbazar_mo = get_template_directory() . '/languages/haatbazar-' . get_locale() . '.mo';
		if ( file_exists( $haatbazar_mo ) ) {
			load_textdomain( 'haatbazar', $haatbazar_mo );
		}
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'haatbazar_setup' );

/**
 * Built-in Bangla / English language switcher.
 *
 * The header pill links to ?haatbazar_lang=bn or ?haatbazar_lang=en on
 * the current page. Clicking stores the choice in a cookie and redirects
 * back to the same page without the parameter; the determine_locale
 * filter then serves bn_BD (theme + WooCommerce/WordPress strings from
 * their bn_BD language files) or en_US, and the choice persists across
 * pages. The legacy ?lang=bn / ?lang=en links from earlier pattern
 * versions are honoured too, unless a multilingual plugin (Polylang,
 * WPML, TranslatePress) is active — then those plugins own ?lang= and
 * the pill links should be pointed at their language URLs instead.
 */

/**
 * The visitor's chosen language code ('bn' or 'en'), or '' if none.
 *
 * @return string
 */
function haatbazar_chosen_language() {
	if ( isset( $_COOKIE['haatbazar_lang'] ) ) {
		$lang = sanitize_key( wp_unslash( $_COOKIE['haatbazar_lang'] ) );
		if ( in_array( $lang, array( 'bn', 'en' ), true ) ) {
			return $lang;
		}
	}
	return '';
}

/**
 * Serve the chosen locale on the front end.
 *
 * @param string $locale Locale determined by WordPress.
 * @return string
 */
function haatbazar_determine_locale( $locale ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $locale;
	}
	$lang = haatbazar_chosen_language();
	if ( 'bn' === $lang ) {
		return 'bn_BD';
	}
	if ( 'en' === $lang ) {
		return 'en_US';
	}
	return $locale;
}
add_filter( 'determine_locale', 'haatbazar_determine_locale' );
// get_locale() caches its first result (often before the theme loads),
// but applies the 'locale' filter on every call — hook both so theme
// and plugin textdomains load in the chosen language.
add_filter( 'locale', 'haatbazar_determine_locale' );

/**
 * Store the language choice cookies.
 *
 * Besides the preference cookie itself, mirror the choice into
 * LiteSpeed's `_lscache_vary` cookie. LiteSpeed always includes that
 * cookie in its cache key, so the redirect target (e.g. the homepage)
 * cannot be answered with the previously cached other-language copy
 * before PHP runs — each language gets its own cache variant.
 *
 * @param string $lang Language code ('bn' or 'en').
 */
function haatbazar_set_language_cookies( $lang ) {
	$cookie_args = array(
		'expires'  => time() + YEAR_IN_SECONDS,
		'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
		'domain'   => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
		'secure'   => is_ssl(),
		'httponly' => false,
		'samesite' => 'Lax',
	);
	setcookie( 'haatbazar_lang', $lang, $cookie_args );

	$parts = array();
	if ( isset( $_COOKIE['_lscache_vary'] ) ) {
		foreach ( explode( '|', sanitize_text_field( wp_unslash( $_COOKIE['_lscache_vary'] ) ) ) as $part ) {
			if ( '' !== $part && 0 !== strpos( $part, 'haatbazar_lang:' ) ) {
				$parts[] = $part;
			}
		}
	}
	$parts[] = 'haatbazar_lang:' . $lang;
	setcookie( '_lscache_vary', implode( '|', $parts ), $cookie_args );
}

/**
 * Handle a switcher click: set the cookies, redirect to the same page.
 * The redirect response itself is marked no-cache so no cache layer
 * stores or replays it.
 */
function haatbazar_handle_language_switch() {
	if ( is_admin() ) {
		return;
	}
	$lang = '';
	$param = '';
	if ( isset( $_GET['haatbazar_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public language choice, no state change beyond a preference cookie.
		$lang = sanitize_key( wp_unslash( $_GET['haatbazar_lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$param = 'haatbazar_lang';
	} elseif ( isset( $_GET['lang'] ) && ! function_exists( 'pll_current_language' ) && ! defined( 'ICL_SITEPRESS_VERSION' ) && ! class_exists( 'TRP_Translate_Press' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$lang = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$param = 'lang';
	}
	if ( ! in_array( $lang, array( 'bn', 'en' ), true ) ) {
		return;
	}
	haatbazar_set_language_cookies( $lang );
	nocache_headers();
	if ( ! headers_sent() ) {
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
		header( 'X-LiteSpeed-Vary: cookie=haatbazar_lang' );
	}
	$target = remove_query_arg( $param );
	wp_safe_redirect( $target ? $target : home_url( '/' ) );
	exit;
}
add_action( 'template_redirect', 'haatbazar_handle_language_switch' );

/**
 * Pages in a visitor-chosen language must not be served from a shared
 * page cache (which would hand the cached English page to a Bangla
 * visitor and vice versa):
 *
 * - DONOTCACHEPAGE (honoured by LiteSpeed Cache, WP Rocket, W3 Total
 *   Cache and friends) stops the chosen-language response being stored
 *   in the shared cache, and is defined as early as the theme loads.
 * - `X-LiteSpeed-Vary: cookie=haatbazar_lang` is sent on every front-end
 *   response (chosen language or not) so LiteSpeed learns to keep a
 *   separate cache variant per language-cookie value.
 * - No-cache headers are sent whenever the cookie is present.
 *
 * For LiteSpeed Cache, also add `haatbazar_lang` under LiteSpeed
 * Cache > Cache > Advanced > Vary Cookies (documented in readme.txt),
 * which makes the server vary on the cookie before PHP runs.
 */
function haatbazar_language_no_cache() {
	if ( ! is_admin() && '' !== haatbazar_chosen_language() && ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- standard cache-plugin constant.
	}
}
haatbazar_language_no_cache();
add_action( 'init', 'haatbazar_language_no_cache' );

/**
 * Send the cache-vary / no-cache headers for the language cookie.
 */
function haatbazar_language_cache_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-LiteSpeed-Vary: cookie=haatbazar_lang' );
	if ( '' !== haatbazar_chosen_language() ) {
		nocache_headers();
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
	}
}
add_action( 'send_headers', 'haatbazar_language_cache_headers' );

/**
 * Register the language cookie with LiteSpeed Cache's vary system so
 * the plugin keeps `_lscache_vary` in step with the chosen language.
 *
 * @param array $vary Vary list (key => value).
 * @return array
 */
function haatbazar_litespeed_vary( $vary ) {
	$lang = haatbazar_chosen_language();
	if ( '' !== $lang && is_array( $vary ) ) {
		$vary['haatbazar_lang'] = $lang;
	}
	return $vary;
}
add_filter( 'litespeed_vary', 'haatbazar_litespeed_vary' );

/**
 * Cache-busting version for a theme asset: file modification time, so an
 * updated theme file is never served stale by page/asset caches.
 *
 * @param string $relative_path Path relative to the theme directory.
 * @return string
 */
function haatbazar_asset_version( $relative_path ) {
	$file = get_template_directory() . '/' . $relative_path;
	$mtime = file_exists( $file ) ? filemtime( $file ) : false;
	return $mtime ? (string) $mtime : wp_get_theme()->get( 'Version' );
}

/**
 * Enqueue front-end styles.
 */
function haatbazar_enqueue_styles() {
	wp_enqueue_style(
		'haatbazar-style',
		get_stylesheet_uri(),
		array(),
		haatbazar_asset_version( 'style.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'haatbazar_enqueue_styles' );

/**
 * Enqueue front-end script (discount badges, wishlist heart, carousels).
 */
function haatbazar_enqueue_scripts() {
	wp_enqueue_script(
		'haatbazar-script',
		get_template_directory_uri() . '/assets/js/haatbazar.js',
		array(),
		haatbazar_asset_version( 'assets/js/haatbazar.js' ),
		true
	);
	wp_localize_script(
		'haatbazar-script',
		'haatbazarI18n',
		array(
			'prev' => __( 'Previous', 'haatbazar' ),
			'next' => __( 'Next', 'haatbazar' ),
			'results' => __( 'Showing %d products', 'haatbazar' ),
			'resultsOne' => __( 'Showing 1 product', 'haatbazar' ),
			'reviewsCount' => __( '%d reviews', 'haatbazar' ),
			'save' => __( 'Save %s', 'haatbazar' ),
			'menu' => __( 'Menu', 'haatbazar' ),
			'categories' => __( 'Categories', 'haatbazar' ),
			'buyNow' => __( 'Buy Now', 'haatbazar' ),
			'cart' => __( 'Cart', 'haatbazar' ),
			'wishlistEmpty' => __( 'Your wishlist is empty. Tap the heart on any product to save it here.', 'haatbazar' ),
			'continueShopping' => __( 'Continue shopping', 'haatbazar' ),
			'remove' => __( 'Remove', 'haatbazar' ),
			'loading' => __( 'Loading…', 'haatbazar' ),
			'selectOptions' => __( 'Select options', 'haatbazar' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'haatbazar_enqueue_scripts' );

/**
 * Keep the theme script out of cache-plugin JS optimisation.
 *
 * LiteSpeed Cache (and similar) "Delay JS" / combine features can defer
 * this small script until user interaction or merge it into a bundle,
 * which makes Buy Now buttons, variation pills and badges appear late
 * or not at all. The data-no-optimize / data-no-defer attributes are
 * LiteSpeed's documented per-tag opt-outs; other plugins ignore them.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 * @return string
 */
function haatbazar_script_no_optimize( $tag, $handle ) {
	if ( 'haatbazar-script' !== $handle ) {
		return $tag;
	}
	if ( false === strpos( $tag, 'data-no-optimize' ) ) {
		$tag = str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'haatbazar_script_no_optimize', 10, 2 );

/**
 * Same opt-out for the inline i18n data printed before the script, so
 * translated labels (e.g. Buy Now in Bangla) are defined before it runs.
 *
 * @param array $attributes Inline script attributes.
 * @return array
 */
function haatbazar_inline_script_no_optimize( $attributes ) {
	if ( isset( $attributes['id'] ) && 'haatbazar-script-js-extra' === $attributes['id'] ) {
		$attributes['data-no-optimize'] = '1';
		$attributes['data-no-defer'] = '1';
	}
	return $attributes;
}
add_filter( 'wp_inline_script_attributes', 'haatbazar_inline_script_no_optimize' );

/**
 * Keep the theme stylesheet out of cache-plugin CSS combine/delay, for
 * the same reason as the script above (drawer padding, Save pill and
 * other layout rules must apply on first paint).
 *
 * @param string $tag    Style tag HTML.
 * @param string $handle Style handle.
 * @return string
 */
function haatbazar_style_no_optimize( $tag, $handle ) {
	if ( 'haatbazar-style' !== $handle ) {
		return $tag;
	}
	if ( false === strpos( $tag, 'data-no-optimize' ) ) {
		$tag = str_replace( '<link ', '<link data-no-optimize="1" data-no-defer="1" ', $tag );
	}
	return $tag;
}
add_filter( 'style_loader_tag', 'haatbazar_style_no_optimize', 10, 2 );

/**
 * Register pattern categories.
 */
function haatbazar_pattern_categories() {
	register_block_pattern_category(
		'haatbazar-shop',
		array( 'label' => __( 'HaatBazar Shop', 'haatbazar' ) )
	);
	register_block_pattern_category(
		'haatbazar-sections',
		array( 'label' => __( 'HaatBazar Sections', 'haatbazar' ) )
	);
}
add_action( 'init', 'haatbazar_pattern_categories' );

/**
 * Keep the mobile-drawer extras source block hidden in rendered HTML.
 *
 * The category-nav pattern carries an editable source block
 * (.hb-drawer-extras-source: logo, Login/Account, contact, socials) that
 * JS clones into the mobile drawer. It must never show in the header.
 * CSS alone is not enough: cache/optimisation plugins can strip the
 * hiding rule from guest pages, and saving the pattern in the Site
 * Editor can drop the inline style. Force hidden + inline display:none
 * server-side on every render (front end only; the editor canvas is
 * unaffected, so owners can still edit the blocks via List View).
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function haatbazar_hide_drawer_extras_source( $block_content, $block ) {
	if ( is_admin() || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'hb-drawer-extras-source' ) ) {
		return $block_content;
	}
	if ( false !== strpos( $block_content, 'hb-drawer-extras-source' ) && false === strpos( $block_content, 'display:none' ) ) {
		$block_content = preg_replace(
			'/(<div[^>]*class="[^"]*hb-drawer-extras-source[^"]*")/',
			'$1 hidden aria-hidden="true" style="display:none!important"',
			$block_content,
			1
		);
	}
	return $block_content;
}
add_filter( 'render_block', 'haatbazar_hide_drawer_extras_source', 10, 2 );
