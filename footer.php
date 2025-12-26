<footer id="royal-footer">

<div class="rf-overlay">
    <div class="rf-container">

        <!-- Left Brand Section -->
        <div class="rf-col brand">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group1694.png" 
                 alt="Royal Vitamins Logo" class="rf-logo">

            <p>Royal Vitamin Store — Your trusted source for high-quality vitamins, 
                supplements & wellness essentials in Pakistan.
                We believe in empowering health through science-backed nutrition.</p>

            <div class="rf-rating">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group1704.png" class="stars-img">
                <span>9842 Reviews</span>
            </div>

            <div class="rf-social brand-social">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Navigation Columns -->
        <div class="rf-col">
            <h4>Shop</h4>
            <ul>
                <li><a href="<?php echo wc_get_page_permalink('shop'); ?>">Vitamins</a></li>
                <li><a href="#">Supplements</a></li>
                <li><a href="#">Wellness Bundles</a></li>
                <li><a href="<?php echo wc_get_page_permalink('shop'); ?>">New Arrivals</a></li>
            </ul>
        </div>

        <div class="rf-col">
            <h4>Campaigns</h4>
            <ul>
                <li><a href="#">Campaign of the week</a></li>
                <li><a href="#">50% sale</a></li>
                <li><a href="#">Pre sale</a></li>
                <li><a href="#">Outlet</a></li>
            </ul>
        </div>

        <div class="rf-col">
            <h4>Company</h4>
            <ul>
                <li><a href="<?php echo site_url('/about-us'); ?>">About Us</a></li>
                <li><a href="<?php echo site_url('/our-values'); ?>">Our Values</a></li>
                <li><a href="<?php echo site_url('/careers'); ?>">Careers</a></li>
                <li><a href="<?php echo site_url('/new-arrivals'); ?>">New Arrivals</a></li>
            </ul>
        </div>

        <div class="rf-col">
            <h4>Legal</h4>
            <ul>
                <li><a href="<?php echo site_url('/privacy-policy'); ?>">Privacy Policy</a></li>
                <li><a href="<?php echo wc_get_page_permalink('terms'); ?>">Terms of Service</a></li>
                <li><a href="<?php echo site_url('/refund-disclaimer'); ?>">Disclaimer</a></li>
            </ul>
        </div>

        <div class="rf-col">
            <h4>Customer Service</h4>
            <ul>
                <li><a href="<?php echo site_url('/faqs'); ?>">FAQs</a></li>
                <li><a href="<?php echo wc_get_page_permalink('cart'); ?>">Shipping & Delivery</a></li>
                <li><a href="<?php echo wc_get_page_permalink('myaccount'); ?>">Returns & Refunds</a></li>
                <li><a href="<?php echo wc_get_page_permalink('myaccount'); ?>">Order Tracking</a></li>
            </ul>
        </div>

    </div>

    <!-- Social + Newsletter Section -->
    <div class="rf-social-news">
        
        <div class="rf-social">
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/facebook.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/insta.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/tik.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/x.png"></a>
        </div>

        <div class="rf-newsletter">
            <form>
                <div class="newsletter-wrapper">
                    <input type="email" placeholder="Join our newsletter for exclusive discounts">
                    <button type="submit">
                       Subscribe <img src="<?php echo get_template_directory_uri(); ?>/assets/images/air.png" alt="">
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Bottom Bar -->
    <div class="rf-bottom">
        <p>© <?php echo date('Y'); ?> <span>Royal Vitamin Store</span>. All rights reserved.</p>

        <div class="rf-payments">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/american.png">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/visa.png">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/google.png">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/citi.png">
        </div>
    </div>

</div>
</footer>
