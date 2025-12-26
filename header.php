<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <?php wp_head(); ?> 
</head>

<body <?php body_class(); ?>>

<header class="site-header">

    <!-- TOP MOVING BAR -->
   <div class="header-top-bar">
    <div class="top-bar-content marquee">
        <span>Pakistan's No.1 Vitamin Brand. Free Home Delivery <img src="<?php echo get_template_directory_uri(); ?>/assets/images/air.png" class="icon" alt=""></span>
        <span>Pakistan's No.1 Vitamin Brand. Free Home Delivery<img src="<?php echo get_template_directory_uri(); ?>/assets/images/air.png" class="icon" alt=""> </span>
        <span>Pakistan's No.1 Vitamin Brand. Free Home Delivery <img src="<?php echo get_template_directory_uri(); ?>/assets/images/air.png" class="icon" alt=""></span>
        <span>Pakistan's No.1 Vitamin Brand. Free Home Delivery <img src="<?php echo get_template_directory_uri(); ?>/assets/images/air.png" class="icon" alt=""></span>
    </div>
</div>

    <!-- MAIN HEADER (ONE LINE) -->
    <div class="header-main">
        <div class="container header-flex">

            <!-- LOGO -->
            <div class="header-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" 
                         alt="Site Logo" class="main-logo">
                </a>
            </div>      <!-- USER + CART ICONS -->
            <div class="header-icons">

                <!-- Login -->
                <a href="<?php echo wp_login_url(); ?>" class="icon user-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22" viewBox="0 0 20 22" fill="none">
<path d="M9.71594 9.72833C6.9048 9.72833 6.33514 5.46827 6.33514 5.46827C6.00077 3.25155 7.01625 0.75 9.67879 0.75C12.3537 0.75 13.3692 3.25155 13.0348 5.46827C13.0348 5.46827 12.5271 9.72833 9.71594 9.72833ZM9.71594 12.911L13.0844 10.6571C16.0441 10.6571 18.6819 13.5426 18.6819 16.267V19.3506C18.6819 19.3506 14.1618 20.75 9.71594 20.75C5.19582 20.75 0.75 19.3506 0.75 19.3506V16.267C0.75 13.4806 3.15248 10.719 6.2856 10.719L9.71594 12.911Z" stroke="#3F8C53" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
                </a>

                <!-- Cart -->
                <a href="<?php echo wc_get_cart_url(); ?>" class="icon cart-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22" viewBox="0 0 20 22" fill="none">
<path d="M13.125 9.89286C13.125 11.7865 11.614 13.3214 9.75 13.3214C7.88599 13.3214 6.375 11.7865 6.375 9.89286M0.75 5.32143H18.75M0.75 5.32143V12.1786C0.75 19.4549 2.01897 20.75 9.75 20.75C17.481 20.75 18.75 19.4549 18.75 12.1786V5.32143M0.75 5.32143L2.37811 2.01351C2.75925 1.23914 3.53834 0.75 4.39058 0.75H15.1094C15.9617 0.75 16.7407 1.23914 17.1219 2.01351L18.75 5.32143" stroke="#3F8C53" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
                </a>
     <!-- SEARCH BAR -->
            <form class="header-search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="search" name="s" class="search-input" placeholder="Search the store…" />
<div class="search-dropdown">

    <button class="search-drop-btn">
        Category
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/drop.png" class="drop-icon" alt="">
    </button>

    <ul class="search-drop-list">
        <?php 
        foreach ($cats as $cat) {
            echo '<li data-value="' . $cat->slug . '">' . $cat->name . '</li>';
        }
        ?>
    </ul>

    <input type="hidden" name="product_cat" id="selectedCat">

</div>


                <button type="submit" class="search-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
<path d="M10.393 10.4047L14.3152 14.3152M12.0543 6.40217C12.0543 9.52376 9.52376 12.0543 6.40217 12.0543C3.28056 12.0543 0.75 9.52376 0.75 6.40217C0.75 3.28056 3.28056 0.75 6.40217 0.75C9.52376 0.75 12.0543 3.28056 12.0543 6.40217Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
                </button>
            </form>
            </div>

       

      
        </div>
    </div>

    <!-- CUSTOM MAIN NAVIGATION -->
    <nav class="main-navigation">
        <div class="container nav-container">

            <ul class="nav-menu">
                <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
      <li class="menu-dropdown">
    <button class="menu-drop-btn">
        Categories
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/drop.png" class="drop-icon" alt="">
    </button>

    <ul class="dropdown-list">
        <li><a href="<?php echo home_url('/category/homepathy-herbal'); ?>">Homepathy / Herbal</a></li>
        <li><a href="<?php echo home_url('/category/health-wellness'); ?>">Health & Wellness</a></li>

        <!-- Baby with submenu -->
        <li class="submenu-dropdown">
            <button class="submenu-drop-btn">
                Baby
          
            </button>
            <ul class="submenu-list">
                <li><a href="<?php echo home_url('/category/baby-food'); ?>">Baby Food</a></li>
                <li><a href="<?php echo home_url('/category/baby-toys'); ?>">Baby Toys</a></li>
                <li><a href="<?php echo home_url('/category/baby-care'); ?>">Baby Care</a></li>
            </ul>
        </li>

        <!-- Personal Care with submenu -->
        <li class="submenu-dropdown">
            <button class="submenu-drop-btn">
                Personal Care
              
            </button>
            <ul class="submenu-list">
                <li><a href="<?php echo home_url('/category/skin-care'); ?>">Skin Care</a></li>
                <li><a href="<?php echo home_url('/category/hair-care'); ?>">Hair Care</a></li>
                <li><a href="<?php echo home_url('/category/oral-care'); ?>">Baby Care</a></li>
                <li><a href="<?php echo home_url('/category/Deodrants & Perfumes'); ?>">Deodrants & Perfumes</a></li>

                <li><a href="<?php echo home_url('/categoryHairCombs & Brushes'); ?>">HairCombs & Brushes</a></li>

            </ul>
        </li>

        <li><a href="<?php echo home_url('/category/food-snacks'); ?>">Food & Snacks</a></li>
        <li><a href="<?php echo home_url('/category/pet-food'); ?>">Pet Food</a></li>
        <li><a href="<?php echo home_url('/category/home-sense'); ?>">Home Sense</a></li>
    </ul>
</li>


                <li><a href="<?php echo home_url('/products'); ?>">Products</a></li>
                <li><a href="<?php echo home_url('/shop'); ?>">Shop</a></li>
                <li><a href="<?php echo home_url('/about-us'); ?>">About Us</a></li>
                <li><a href="<?php echo home_url('/contact-us'); ?>">Contact Us</a></li>
            </ul>

        </div>
    </nav>

</header>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainDropdown = document.querySelector('.menu-dropdown');
    const submenuDropdowns = document.querySelectorAll('.submenu-dropdown');

    // Close all menus when clicking outside
    document.addEventListener('click', function(e) {
        if (!mainDropdown.contains(e.target)) {
            mainDropdown.classList.remove('active');
            submenuDropdowns.forEach(sub => sub.classList.remove('active'));
        }
    });

    // Optional: Toggle active class on click for mobile touch support
    const mainBtn = document.querySelector('.menu-drop-btn');
    mainBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainDropdown.classList.toggle('active');
    });

    submenuDropdowns.forEach(sub => {
        const btn = sub.querySelector('.submenu-drop-btn');
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            sub.classList.toggle('active');
        });
    });
});
</script>

