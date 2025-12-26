<section class="bestseller-section">
  <div class="container">
    <h2 class="bestseller-heading">Our <span>Products</span></h2>

    <div class="bestseller-grid">
      <?php
      $products = wc_get_products([
        'limit' => -1, // fetch all products
        'status' => 'publish'
      ]);

      foreach ($products as $product) :
        $img = wp_get_attachment_image_src($product->get_image_id(), 'medium')[0] ?? get_template_directory_uri() . '/assets/images/default-product.png';
        $terms = wp_get_post_terms($product->get_id(), 'product_cat');
      ?>

      <div class="bestseller-card">
        <div class="bestseller-categories">
          <div class="bestseller-category">
            <span><?php echo $terms ? esc_html($terms[0]->name) : 'Category'; ?></span>
          </div>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group 1193.png" 
               class="bestseller-heart-btn" 
               data-product-id="<?php echo $product->get_id(); ?>" 
               alt="Add to Favorite">
        </div>

        <div class="bestseller-image">
          <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
        </div>

        <h3 class="bestseller-product-name"><?php echo esc_html($product->get_name()); ?></h3>

        <div class="bestseller-product-price">
          <p class="bestseller-price"><?php echo $product->get_price_html(); ?></p>
          <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="bestseller-cart-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group 1168.png" alt="Add to Cart">
          </a>
        </div>
      </div>

      <?php endforeach; ?>
    </div>
  </div>
</section>
