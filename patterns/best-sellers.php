<?php
/**
 * Title: Best Sellers
 * Slug: haatbazar/best-sellers
 * Categories: haatbazar-shop
 * Description: Best selling product grid.
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"1.25rem","right":"1.25rem"}},"color":{"background":"var:preset|color|surface"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group has-background" style="background-color:var(--wp--preset--color--surface);padding-top:3rem;padding-right:1.25rem;padding-bottom:3rem;padding-left:1.25rem">
<!-- wp:group {"align":"wide","className":"hb-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide hb-section-head">
<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading"><?php esc_html_e( 'Best sellers', 'haatbazar' ); ?></h2><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} --><p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'What everyone is buying this week.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:paragraph --><p><a class="hb-view-all" href="/shop/?orderby=popularity"><?php esc_html_e( 'View all', 'haatbazar' ); ?> &rarr;</a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:woocommerce/product-collection {"query":{"perPage":4,"postType":"product","order":"desc","orderBy":"date","inherit":false},"collection":"woocommerce/product-collection/best-sellers","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"align":"wide","className":"hb-products-carousel"} -->
<div class="wp-block-woocommerce-product-collection alignwide hb-products-carousel">
<!-- wp:woocommerce/product-template -->
<!-- wp:paragraph {"className":"hb-wishlist-btn"} --><p class="hb-wishlist-btn"><a href="/wishlist/" aria-label="<?php esc_attr_e( 'Add to wishlist', 'haatbazar' ); ?>">&#9829;</a></p><!-- /wp:paragraph -->
<!-- wp:woocommerce/product-image {"showSaleBadge":true,"saleBadgeAlign":"right"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"medium"} /-->
<!-- wp:woocommerce/product-rating /-->
<!-- wp:woocommerce/product-price /-->
<!-- wp:woocommerce/product-button /-->
<!-- /wp:woocommerce/product-template -->
<!-- wp:query-no-results --><!-- wp:paragraph --><p><?php esc_html_e( 'Add products in WooCommerce to show them here.', 'haatbazar' ); ?></p><!-- /wp:paragraph --><!-- /wp:query-no-results -->
</div>
<!-- /wp:woocommerce/product-collection -->
</section>
<!-- /wp:group -->
