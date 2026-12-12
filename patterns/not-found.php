<?php
/**
 * Title: 404 Not Found
 * Slug: haatbazar/not-found
 * Categories: haatbazar-sections
 * Description: Professional shop 404 section with illustration, search, category chips and featured products.
 * Keywords: 404, not found, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"className":"hb-404","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"3rem","bottom":"2rem","left":"1.25rem","right":"1.25rem"}}}} -->
<div class="wp-block-group hb-404" style="padding-top:3rem;padding-right:1.25rem;padding-bottom:2rem;padding-left:1.25rem">
<!-- wp:image {"align":"center","sizeSlug":"full","className":"hb-404-img"} --><figure class="wp-block-image aligncenter size-full hb-404-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/404-basket.svg' ); ?>" alt=""/></figure><!-- /wp:image -->
<!-- wp:heading {"textAlign":"center","level":1,"className":"hb-404-code"} --><h1 class="wp-block-heading has-text-align-center hb-404-code">404</h1><!-- /wp:heading -->
<!-- wp:heading {"textAlign":"center","level":2} --><h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Page not found', 'haatbazar' ); ?></h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"muted"} --><p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'The page you are looking for may have moved.', 'haatbazar' ); ?> · <?php esc_html_e( 'দুঃখিত, পেজটি খুঁজে পাওয়া যায়নি।', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
<!-- wp:search {"label":"Search products","showLabel":false,"placeholder":"<?php echo esc_js( __( 'Search for products…', 'haatbazar' ) ); ?>","buttonText":"<?php echo esc_js( __( 'Search', 'haatbazar' ) ); ?>","buttonPosition":"button-inside","className":"hb-search hb-search-form hb-404-search"} /-->
<!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/"><?php esc_html_e( 'Back to Home', 'haatbazar' ); ?></a></div><!-- /wp:button --><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop/"><?php esc_html_e( 'Shop Now', 'haatbazar' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
<!-- wp:paragraph {"align":"center","className":"hb-popular-searches","fontSize":"small"} --><p class="has-text-align-center hb-popular-searches has-small-font-size"><strong><?php esc_html_e( 'Popular categories:', 'haatbazar' ); ?></strong> <a href="/product-category/fashion/"><?php esc_html_e( 'Fashion', 'haatbazar' ); ?></a> <a href="/product-category/gadgets/"><?php esc_html_e( 'Gadgets', 'haatbazar' ); ?></a> <a href="/product-category/home-living/"><?php esc_html_e( 'Home & Living', 'haatbazar' ); ?></a> <a href="/product-category/grocery/"><?php esc_html_e( 'Grocery', 'haatbazar' ); ?></a></p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"align":"wide"} --><h2 class="wp-block-heading alignwide"><?php esc_html_e( 'Featured products', 'haatbazar' ); ?></h2><!-- /wp:heading -->
<!-- wp:woocommerce/product-collection {"query":{"perPage":3,"postType":"product","order":"desc","orderBy":"date","inherit":false,"featured":true},"displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"align":"wide","className":"hb-related"} -->
<div class="wp-block-woocommerce-product-collection alignwide hb-related">
<!-- wp:woocommerce/product-template -->
<!-- wp:paragraph {"className":"hb-wishlist-btn"} --><p class="hb-wishlist-btn"><a href="/wishlist/" aria-label="<?php esc_attr_e( 'Add to wishlist', 'haatbazar' ); ?>">&#9829;</a></p><!-- /wp:paragraph -->
<!-- wp:woocommerce/product-image {"showSaleBadge":true,"saleBadgeAlign":"right"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"medium"} /-->
<!-- wp:woocommerce/product-rating /-->
<!-- wp:woocommerce/product-price /-->
<!-- wp:woocommerce/product-button /-->
<!-- /wp:woocommerce/product-template -->
</div>
<!-- /wp:woocommerce/product-collection -->
</div>
<!-- /wp:group -->
