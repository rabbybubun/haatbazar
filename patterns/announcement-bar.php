<?php
/**
 * Title: Announcement Bar
 * Slug: haatbazar/announcement-bar
 * Categories: haatbazar-sections
 * Description: Top announcement bar with offer text and hotline. Edit the text in the Site Editor.
 * Keywords: shop, ecommerce, haatbazar
 *
 * @package HaatBazar
 */

?>
<!-- wp:group {"align":"full","className":"hb-announce","style":{"color":{"background":"var:preset|color|primary","text":"#FFFFFF"},"spacing":{"padding":{"top":"0.45rem","bottom":"0.45rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hb-announce has-white-color has-text-color has-background" style="color:#FFFFFF;background-color:var(--wp--preset--color--primary);padding-top:0.45rem;padding-right:1.25rem;padding-bottom:0.45rem;padding-left:1.25rem">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph --><p>🚚 <?php esc_html_e( 'Free delivery on orders over ৳2,000', 'haatbazar' ); ?> · <?php esc_html_e( 'Cash on Delivery available', 'haatbazar' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hb-announce-side"} --><p class="hb-announce-side">📞 <?php esc_html_e( 'Hotline', 'haatbazar' ); ?>: <a href="tel:+8801XXXXXXXXX">01XXX-XXXXXX</a> (9am–9pm)</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
