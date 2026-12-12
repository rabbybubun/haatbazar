<?php
/**
 * Title: Mobile Shop Bar
 * Slug: haatbazar/mobile-shop-bar
 * Categories: haatbazar-shop
 * Description: Mobile bottom dock: Menu, Offer, raised Home button, Cart with count badge, Wishlist. Icons are image blocks — click Replace to upload your own PNG, JPEG or WebP. Edit links in the Site Editor.
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"className":"hb-mobile-bar hb-dock","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group hb-mobile-bar hb-dock">
<!-- wp:group {"className":"hb-dock-item hb-dock-menu","layout":{"type":"constrained"}} --><div class="wp-block-group hb-dock-item hb-dock-menu"><!-- wp:image {"sizeSlug":"full","className":"hb-dock-icon"} --><figure class="wp-block-image size-full hb-dock-icon"><a href="/shop/"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/dock-menu.svg' ); ?>" alt=""/></a></figure><!-- /wp:image --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="/shop/"><?php esc_html_e( 'Menu', 'haatbazar' ); ?></a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"hb-dock-item hb-dock-offer","layout":{"type":"constrained"}} --><div class="wp-block-group hb-dock-item hb-dock-offer"><!-- wp:image {"sizeSlug":"full","className":"hb-dock-icon"} --><figure class="wp-block-image size-full hb-dock-icon"><a href="/product-category/offers/"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/dock-offer.svg' ); ?>" alt=""/></a></figure><!-- /wp:image --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="/product-category/offers/"><?php esc_html_e( 'Offer', 'haatbazar' ); ?></a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"hb-dock-item hb-dock-home","layout":{"type":"constrained"}} --><div class="wp-block-group hb-dock-item hb-dock-home"><!-- wp:image {"sizeSlug":"full","className":"hb-dock-icon"} --><figure class="wp-block-image size-full hb-dock-icon"><a href="/"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/dock-home.svg' ); ?>" alt=""/></a></figure><!-- /wp:image --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="/"><?php esc_html_e( 'Home', 'haatbazar' ); ?></a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"hb-dock-item hb-dock-cart","layout":{"type":"constrained"}} --><div class="wp-block-group hb-dock-item hb-dock-cart"><!-- wp:woocommerce/mini-cart {"className":"hb-dock-minicart"} /--><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="/cart/"><?php esc_html_e( 'Cart', 'haatbazar' ); ?></a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"hb-dock-item ","layout":{"type":"constrained"}} --><div class="wp-block-group hb-dock-item "><!-- wp:image {"sizeSlug":"full","className":"hb-dock-icon"} --><figure class="wp-block-image size-full hb-dock-icon"><a href="/wishlist/"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/dock-wishlist.svg' ); ?>" alt=""/></a></figure><!-- /wp:image --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="/wishlist/"><?php esc_html_e( 'Wishlist', 'haatbazar' ); ?></a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->
