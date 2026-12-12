<?php
/**
 * Title: Header: Search Focused
 * Slug: haatbazar/header-search
 * Categories: haatbazar-shop
 * Description: Professional shop header: announcement bar, logo, prominent search, account and cart, category navigation.
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:pattern {"slug":"haatbazar/announcement-bar"} /-->
<!-- wp:group {"tagName":"header","className":"hb-header","style":{"spacing":{"padding":{"top":"0.85rem","bottom":"0.85rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<header class="wp-block-group hb-header" style="padding-top:0.85rem;padding-right:1.25rem;padding-bottom:0.85rem;padding-left:1.25rem">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"44px","sizeSlug":"full","className":"hb-default-logo"} --><figure class="wp-block-image size-full is-resized hb-default-logo"><a href="/"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo/haatbazar-icon.svg' ); ?>" alt="HaatBazar" style="width:44px"/></a></figure><!-- /wp:image --><!-- wp:site-logo {"width":44} /--><!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->
<!-- wp:search {"label":"Search products","showLabel":false,"placeholder":"<?php echo esc_js( __( 'Search for products, brands and more…', 'haatbazar' ) ); ?>","buttonText":"<?php echo esc_js( __( 'Search', 'haatbazar' ) ); ?>","buttonPosition":"button-inside","className":"hb-search"} /-->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group hb-header-actions"><!-- wp:pattern {"slug":"haatbazar/language-switcher"} /--><!-- wp:paragraph --><p><a class="hb-account-link" href="/my-account/">👤 <?php esc_html_e( 'Account', 'haatbazar' ); ?></a></p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"hb-header-wishlist"} --><p class="hb-header-wishlist"><a href="/wishlist/" aria-label="<?php esc_attr_e( 'Wishlist', 'haatbazar' ); ?>"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M12 20.7C6.4 16.9 3 13.6 3 9.9 3 7.2 5 5 7.6 5c1.7 0 3.4.9 4.4 2.4C13 5.9 14.7 5 16.4 5 19 5 21 7.2 21 9.9c0 3.7-3.4 7-9 10.8z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg><span class="hb-wishlist-count" style="display:none">0</span></a></p><!-- /wp:paragraph --><!-- wp:woocommerce/mini-cart /--></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</header>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"haatbazar/category-nav"} /-->
