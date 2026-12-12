<?php
/**
 * Title: Flash Sale
 * Slug: haatbazar/flash-sale
 * Categories: haatbazar-shop
 * Description: Flash sale banner with live countdown to end of day and sale products. Set a custom end time with a data-target attribute on the countdown group in the Site Editor (Code editor).
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"align":"full","gradient":"offer","style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-offer-gradient-background has-background" style="padding-top:2.5rem;padding-right:1.25rem;padding-bottom:2.5rem;padding-left:1.25rem">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group">
<!-- wp:heading {"level":2,"fontSize":"x-large"} --><h2 class="wp-block-heading has-x-large-font-size">⚡ <?php esc_html_e( 'Flash Sale — today only!', 'haatbazar' ); ?></h2><!-- /wp:heading -->
<!-- wp:paragraph --><p><?php esc_html_e( 'Extra 10% off with coupon code', 'haatbazar' ); ?> <strong>HAAT10</strong>. <?php esc_html_e( 'Ends tonight at 12:00 AM.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:paragraph {"className":"hb-countdown"} --><p class="hb-countdown"><span class="hb-count"><strong>08</strong><small><?php esc_html_e( 'Hours', 'haatbazar' ); ?></small></span><span class="hb-count"><strong>24</strong><small><?php esc_html_e( 'Minutes', 'haatbazar' ); ?></small></span><span class="hb-count"><strong>36</strong><small><?php esc_html_e( 'Seconds', 'haatbazar' ); ?></small></span></p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"","style":{"color":{"background":"#10201A","text":"#FFFFFF"}}} --><div class="wp-block-button "><a class="wp-block-button__link wp-element-button" href="/product-category/offers/" style="background-color:#10201A;color:#FFFFFF"><?php esc_html_e( 'Grab the deal', 'haatbazar' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group" style="padding-top:2rem;padding-right:1.25rem;padding-bottom:2rem;padding-left:1.25rem">
<!-- wp:woocommerce/product-collection {"query":{"perPage":4,"postType":"product","order":"desc","orderBy":"date","inherit":false,"onSale":true},"displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"align":"wide","className":"hb-products-carousel"} -->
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
