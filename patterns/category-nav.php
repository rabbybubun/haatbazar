<?php
/**
 * Title: Category Menu + Pages Navigation
 * Slug: haatbazar/category-nav
 * Categories: haatbazar-shop
 * Description: All Categories dropdown (your WooCommerce product categories with counts) beside an editable pages menu (About, Terms, Refund, Contact, Track Order). Edit the pages menu in Appearance > Editor > Navigation. The mobile drawer also shows your logo, a Login/Account button, contact info and social icons — edit those blocks in this pattern (List View: hb-drawer-extras-source).
 * Keywords: shop, menu, categories, haatbazar
 *
 * @package HaatBazar
 */

$haatbazar_cat_icons = array(
	'fashion'      => 'fashion.svg',
	'gadgets'      => 'gadgets.svg',
	'home-living'  => 'home.svg',
	'beauty-care'  => 'beauty.svg',
	'baby-kids'    => 'baby.svg',
	'grocery'      => 'grocery.svg',
);
$haatbazar_cats = array();
if ( taxonomy_exists( 'product_cat' ) ) {
	$haatbazar_terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby'    => 'name',
		)
	);
	if ( ! is_wp_error( $haatbazar_terms ) ) {
		foreach ( $haatbazar_terms as $haatbazar_term ) {
			if ( 'uncategorized' === $haatbazar_term->slug ) {
				continue;
			}
			$haatbazar_cats[] = array(
				'name'  => $haatbazar_term->name,
				'url'   => get_term_link( $haatbazar_term ),
				'count' => (int) $haatbazar_term->count,
				'icon'  => isset( $haatbazar_cat_icons[ $haatbazar_term->slug ] ) ? $haatbazar_cat_icons[ $haatbazar_term->slug ] : 'grocery.svg',
			);
		}
	}
}
if ( empty( $haatbazar_cats ) ) {
	foreach ( $haatbazar_cat_icons as $haatbazar_slug => $haatbazar_icon ) {
		$haatbazar_cats[] = array(
			'name'  => ucwords( str_replace( '-', ' ', $haatbazar_slug ) ),
			'url'   => home_url( '/product-category/' . $haatbazar_slug . '/' ),
			'count' => null,
			'icon'  => $haatbazar_icon,
		);
	}
}
?>
<!-- wp:group {"className":"hb-catnav","style":{"spacing":{"padding":{"top":"0.3rem","bottom":"0.3rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group hb-catnav" style="padding-top:0.3rem;padding-right:1.25rem;padding-bottom:0.3rem;padding-left:1.25rem">
<!-- wp:group {"align":"wide","className":"hb-catnav-row","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide hb-catnav-row">
<!-- wp:group {"className":"hb-cat-dropdown","layout":{"type":"constrained"}} -->
<div class="wp-block-group hb-cat-dropdown">
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"hb-cat-toggle"} --><div class="wp-block-button hb-cat-toggle"><a class="wp-block-button__link wp-element-button" href="/shop/">☰ <?php esc_html_e( 'All Categories', 'haatbazar' ); ?> ▾</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
<!-- wp:group {"className":"hb-cat-panel","layout":{"type":"constrained"}} -->
<div class="wp-block-group hb-cat-panel">
<?php foreach ( $haatbazar_cats as $haatbazar_cat ) : ?>
<!-- wp:paragraph {"className":"hb-cat-row"} --><p class="hb-cat-row"><a href="<?php echo esc_url( $haatbazar_cat['url'] ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/' . $haatbazar_cat['icon'] ); ?>" alt=""/><span><?php echo esc_html( $haatbazar_cat['name'] ); ?></span><?php if ( null !== $haatbazar_cat['count'] ) : ?><span class="hb-cat-count"><?php echo esc_html( number_format_i18n( $haatbazar_cat['count'] ) ); ?></span><?php endif; ?></a></p><!-- /wp:paragraph -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:navigation {"className":"hb-pages-nav","overlayMenu":"mobile","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<!-- wp:navigation-link {"label":"About","url":"/about/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Terms","url":"/terms/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Refund","url":"/returns/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Contact","url":"/contact/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Track Order","url":"/my-account/orders/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Documentation","url":"/documentation/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Changelog","url":"/changelog/","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- wp:group {"className":"hb-drawer-extras-source","layout":{"type":"constrained"}} -->
<div class="wp-block-group hb-drawer-extras-source">
<!-- wp:group {"className":"hb-drawer-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group hb-drawer-head">
<!-- wp:group {"className":"hb-drawer-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group hb-drawer-brand"><!-- wp:image {"width":"42px","sizeSlug":"full","className":"hb-drawer-logo"} --><figure class="wp-block-image size-full is-resized hb-drawer-logo"><a href="/"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo/haatbazar-icon.svg' ); ?>" alt="HaatBazar" style="width:42px"/></a></figure><!-- /wp:image --><!-- wp:site-title {"level":0,"className":"hb-drawer-title"} /--></div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"hb-drawer-login"} --><div class="wp-block-buttons hb-drawer-login"><!-- wp:button {"className":"hb-drawer-login-btn"} --><div class="wp-block-button hb-drawer-login-btn"><a class="wp-block-button__link wp-element-button" href="/my-account/"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg> <?php esc_html_e( 'Login / Account', 'haatbazar' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hb-drawer-foot","layout":{"type":"constrained"}} -->
<div class="wp-block-group hb-drawer-foot">
<!-- wp:heading {"level":3,"className":"hb-drawer-foot-title"} --><h3 class="wp-block-heading hb-drawer-foot-title"><?php esc_html_e( 'Contact us', 'haatbazar' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"hb-drawer-contact"} --><p class="hb-drawer-contact">📞 <?php esc_html_e( 'Hotline', 'haatbazar' ); ?>: <a href="tel:+8801XXXXXXXXX">01XXX-XXXXXX</a> (9am–9pm)<br>✉️ <a href="mailto:hello@example.com">hello@example.com</a><br>📍 <?php esc_html_e( 'Your shop address, Dhaka, Bangladesh', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
<!-- wp:social-links {"iconColor":"primary","iconColorValue":"#0B6E4F","size":"has-normal-icon-size","className":"hb-drawer-social","layout":{"type":"flex","justifyContent":"left"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color hb-drawer-social"><!-- wp:social-link {"url":"https://facebook.com/","service":"facebook"} /--><!-- wp:social-link {"url":"https://instagram.com/","service":"instagram"} /--><!-- wp:social-link {"url":"https://youtube.com/","service":"youtube"} /--><!-- wp:social-link {"url":"https://wa.me/8801XXXXXXXXX","service":"whatsapp"} /--></ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
