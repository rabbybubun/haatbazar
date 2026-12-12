<?php
/**
 * Title: Footer: Minimal
 * Slug: haatbazar/footer-minimal
 * Categories: haatbazar-shop
 * Description: Minimal centered footer variant.
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"tagName":"footer","className":"hb-footer","style":{"color":{"background":"var:preset|color|dark","text":"#FFFFFF"},"spacing":{"padding":{"top":"2.5rem","bottom":"1.5rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<footer class="wp-block-group hb-footer has-white-color has-text-color has-background" style="color:#FFFFFF;background-color:var(--wp--preset--color--dark);padding-top:2.5rem;padding-right:1.25rem;padding-bottom:1.5rem;padding-left:1.25rem">
<!-- wp:site-title {"level":0,"textAlign":"center","textColor":"white"} /-->
<!-- wp:paragraph {"align":"center","textColor":"white","fontSize":"small"} --><p class="has-text-align-center has-white-color has-text-color has-small-font-size"><?php esc_html_e( 'Quality products, honest prices, cash on delivery across Bangladesh.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
<!-- wp:navigation {"align":"wide","textColor":"white","overlayMenu":"never","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Shop","url":"/shop/","kind":"custom"} /--><!-- wp:navigation-link {"label":"My Account","url":"/my-account/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Delivery","url":"/delivery/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Returns","url":"/returns/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Contact","url":"/contact/","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- wp:group {"className":"hb-pay-badges","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} --><div class="wp-block-group hb-pay-badges"><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-bkash.svg' ); ?>" alt="<?php echo esc_attr__( 'bKash payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-nagad.svg' ); ?>" alt="<?php echo esc_attr__( 'Nagad payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-rocket.svg' ); ?>" alt="<?php echo esc_attr__( 'Rocket payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-cod.svg' ); ?>" alt="<?php echo esc_attr__( 'Cash on Delivery payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --></div><!-- /wp:group -->
<!-- wp:paragraph {"align":"center","textColor":"white","fontSize":"small"} --><p class="has-text-align-center has-white-color has-text-color has-small-font-size">© 2026 <?php esc_html_e( 'Your Shop', 'haatbazar' ); ?>. <?php esc_html_e( 'Powered by HaatBazar theme.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
</footer>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"mobile-bar","theme":"haatbazar"} /-->
