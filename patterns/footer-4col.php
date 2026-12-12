<?php
/**
 * Title: Footer: 4 Columns
 * Slug: haatbazar/footer-4col
 * Categories: haatbazar-shop
 * Description: Rich 4-column shop footer with contact info, social icons and payment badges centered in the bottom bar. Edit social links and replace payment logo images in the Site Editor.
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"tagName":"footer","className":"hb-footer","style":{"color":{"background":"var:preset|color|dark","text":"#FFFFFF"},"spacing":{"padding":{"top":"3rem","bottom":"1.5rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<footer class="wp-block-group hb-footer has-white-color has-text-color has-background" style="color:#FFFFFF;background-color:var(--wp--preset--color--dark);padding-top:3rem;padding-right:1.25rem;padding-bottom:1.5rem;padding-left:1.25rem">
<!-- wp:columns {"align":"wide","className":"hb-footer-cols"} -->
<div class="wp-block-columns alignwide hb-footer-cols">
<!-- wp:column {"className":"hb-footer-brand"} --><div class="wp-block-column hb-footer-brand"><!-- wp:site-title {"level":0,"textColor":"white"} /-->
<!-- wp:paragraph {"textColor":"white","fontSize":"small"} --><p class="has-white-color has-text-color has-small-font-size"><?php esc_html_e( 'Quality products, honest prices, cash on delivery across Bangladesh.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"white","fontSize":"small"} --><p class="has-white-color has-text-color has-small-font-size">📍 <?php esc_html_e( 'Your shop address, Dhaka, Bangladesh', 'haatbazar' ); ?><br>📞 <a href="tel:+8801XXXXXXXXX">01XXX-XXXXXX</a><br>✉️ <a href="mailto:hello@example.com">hello@example.com</a></p><!-- /wp:paragraph -->
<!-- wp:social-links {"iconColor":"white","iconColorValue":"#FFFFFF","size":"has-normal-icon-size","className":"hb-footer-social","layout":{"type":"flex","justifyContent":"left"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color hb-footer-social"><!-- wp:social-link {"url":"https://facebook.com/","service":"facebook"} /--><!-- wp:social-link {"url":"https://instagram.com/","service":"instagram"} /--><!-- wp:social-link {"url":"https://youtube.com/","service":"youtube"} /--><!-- wp:social-link {"url":"https://wa.me/8801XXXXXXXXX","service":"whatsapp"} /--></ul>
<!-- /wp:social-links -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"hb-footer-menu"} --><div class="wp-block-column hb-footer-menu"><!-- wp:heading {"level":3,"textColor":"white","fontSize":"medium"} --><h3 class="wp-block-heading has-white-color has-text-color has-medium-font-size"><?php esc_html_e( 'Shop', 'haatbazar' ); ?></h3><!-- /wp:heading -->
<!-- wp:navigation {"textColor":"white","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"All Products","url":"/shop/","kind":"custom"} /--><!-- wp:navigation-link {"label":"New Arrivals","url":"/shop/?orderby=date","kind":"custom"} /--><!-- wp:navigation-link {"label":"Best Sellers","url":"/shop/?orderby=popularity","kind":"custom"} /--><!-- wp:navigation-link {"label":"Offers","url":"/shop/","kind":"custom"} /-->
<!-- /wp:navigation --></div><!-- /wp:column -->
<!-- wp:column {"className":"hb-footer-menu"} --><div class="wp-block-column hb-footer-menu"><!-- wp:heading {"level":3,"textColor":"white","fontSize":"medium"} --><h3 class="wp-block-heading has-white-color has-text-color has-medium-font-size"><?php esc_html_e( 'Customer Care', 'haatbazar' ); ?></h3><!-- /wp:heading -->
<!-- wp:navigation {"textColor":"white","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"My Account","url":"/my-account/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Track Order","url":"/my-account/orders/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Cart","url":"/cart/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Checkout","url":"/checkout/","kind":"custom"} /-->
<!-- /wp:navigation --></div><!-- /wp:column -->
<!-- wp:column {"className":"hb-footer-menu"} --><div class="wp-block-column hb-footer-menu"><!-- wp:heading {"level":3,"textColor":"white","fontSize":"medium"} --><h3 class="wp-block-heading has-white-color has-text-color has-medium-font-size"><?php esc_html_e( 'Help & Info', 'haatbazar' ); ?></h3><!-- /wp:heading -->
<!-- wp:navigation {"textColor":"white","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"Delivery Charges","url":"/delivery/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Returns & Refunds","url":"/returns/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Privacy Policy","url":"/privacy-policy/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Terms & Conditions","url":"/terms/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Contact Us","url":"/contact/","kind":"custom"} /-->
<!-- /wp:navigation --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"align":"wide","className":"hb-footer-bottom","style":{"spacing":{"padding":{"top":"1rem","bottom":"0.5rem"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide hb-footer-bottom" style="padding-top:1rem;padding-bottom:0.5rem">
<!-- wp:paragraph {"textColor":"white","fontSize":"small"} --><p class="has-white-color has-text-color has-small-font-size">© 2026 <?php esc_html_e( 'Your Shop', 'haatbazar' ); ?>. <?php esc_html_e( 'All rights reserved.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
<!-- wp:group {"className":"hb-pay-badges","layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group hb-pay-badges"><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-bkash.svg' ); ?>" alt="<?php echo esc_attr__( 'bKash payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-nagad.svg' ); ?>" alt="<?php echo esc_attr__( 'Nagad payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-rocket.svg' ); ?>" alt="<?php echo esc_attr__( 'Rocket payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-brac.svg' ); ?>" alt="<?php echo esc_attr__( 'BRAC Bank payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"hb-pay-badge"} --><figure class="wp-block-image size-full hb-pay-badge"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/pay-cod.svg' ); ?>" alt="<?php echo esc_attr__( 'Cash on Delivery payment logo', 'haatbazar' ); ?>"/></figure><!-- /wp:image --></div><!-- /wp:group -->
<!-- wp:paragraph {"textColor":"white","fontSize":"small"} --><p class="has-white-color has-text-color has-small-font-size"><?php esc_html_e( 'Powered by HaatBazar theme.', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</footer>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"mobile-bar","theme":"haatbazar"} /-->
