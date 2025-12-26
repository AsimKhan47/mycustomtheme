<?php
defined( 'ABSPATH' ) || exit;
global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>

<li <?php wc_product_class( 'rv-product-card', $product ); ?>>

    <!-- Product Image -->
    <a href="<?php the_permalink(); ?>" class="rv-product-image">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('medium'); ?>
        <?php endif; ?>
    </a>

    <!-- Product Info -->
    <div class="rv-product-info">
        <h3 class="rv-product-title"><?php the_title(); ?></h3>

        <!-- Short Description -->
        <p class="rv-product-desc">
            <?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
        </p>

        <!-- Price -->
        <span class="rv-price">
            <?php echo $product->get_price_html(); ?>
        </span>

        <!-- Add to Cart -->
        <?php
        echo apply_filters( 'woocommerce_loop_add_to_cart_link',
            sprintf(
                '<a href="%s" data-quantity="1" class="rv-cart-btn button %s" %s>%s</a>',
                esc_url( $product->add_to_cart_url() ),
                esc_attr( isset( $class ) ? $class : 'button' ),
                wc_implode_html_attributes( array(
                    'data-product_id'  => $product->get_id(),
                    'data-product_sku' => $product->get_sku(),
                    'aria-label'       => $product->add_to_cart_description(),
                    'rel'              => 'nofollow',
                ) ),
                esc_html( $product->add_to_cart_text() )
            ),
        $product );
        ?>
    </div>

</li>
