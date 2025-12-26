<section class="top-products">
  <div class="container">
    <h2 class="heading">Top <span>Products</span></h2>

    <div class="product-grid">

      <!-- ===================== -->
      <!-- DUMMY PRODUCTS COMMENTED OUT -->
      <!--
      <div class="product-card">
        ... all your static HTML products here ...
      </div>
      -->

      <!-- ===================== -->
      <!-- DYNAMIC WOOCOMMERCE PRODUCTS -->
      <?php
      $products = wc_get_products([
        'limit' => 8, // number of products to show
        'status' => 'publish'
      ]);

      foreach ($products as $product) :
        $image_id = $product->get_image_id();
        $img = $image_id ? wp_get_attachment_image_src($image_id, 'medium')[0] : get_template_directory_uri() . '/assets/images/default-product.png';
        $terms = wp_get_post_terms($product->get_id(), 'product_cat');
      ?>

      <div class="product-card">

        <div class="categories">
          <div class="category"><span><?php echo $terms ? esc_html($terms[0]->name) : 'Category'; ?></span></div>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group 1193.png" 
               class="heart-btn" 
               data-product-id="<?php echo $product->get_id(); ?>" 
               alt="Add to Favorite">
        </div>

        <div class="image">
          <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
        </div>

        <h3 class="product-name"><?php echo esc_html($product->get_name()); ?></h3>

        <div class="product-price">
          <p class="price"><?php echo $product->get_price_html(); ?></p>
          <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="cart-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group 1168.png" alt="Add to Cart">
          </a>
        </div>

      </div>

      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- ===================== -->
<!-- HEART/FAVORITE SCRIPT -->
<!-- ===================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hearts = document.querySelectorAll('.heart-btn');

    hearts.forEach(heart => {
        const productId = heart.dataset.productId;

        // Highlight if already favorited
        if(localStorage.getItem('fav_' + productId)) {
            heart.classList.add('favorited');
        }

        heart.addEventListener('click', function() {
            if(localStorage.getItem('fav_' + productId)) {
                localStorage.removeItem('fav_' + productId);
                heart.classList.remove('favorited');
            } else {
                localStorage.setItem('fav_' + productId, true);
                heart.classList.add('favorited');
            }
        });
    });
});
</script>

<style>


.heart-btn {
    cursor: pointer;
    transition: transform 0.2s;
}
.heart-btn:hover {
    transform: scale(1.2);
}
.heart-btn.favorited {
    filter: invert(36%) sepia(94%) saturate(6332%) hue-rotate(344deg) brightness(96%) contrast(97%);
}
</style>
