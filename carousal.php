<section class="top-brands">
    <div class="tb-header">
        <h2 class="tb-title">
            Shop by <span>Top Brands</span>
        </h2>

        <div class="tb-btn-group">
            <button class="tb-btn prev"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/leftarrow.png"></button>
            <button class="tb-btn next"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/rightarrow.png"></button>
        </div>
    </div>

    <div class="tb-carousel-wrapper">
        <div class="tb-carousel">
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos1.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos2.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos3.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos4.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos5.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos6.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos7.png"></a>
            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logos8.png"></a>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const carousel = document.querySelector(".tb-carousel");

    // Duplicate items for seamless loop
    const items = carousel.innerHTML;
    carousel.innerHTML += items;

    let x = 0;
    const normalSpeed = 1; // normal scrolling speed
    const hoverSpeed = 0.5;  // speed when hover (0 = stop)
    let currentSpeed = normalSpeed;

    function animate() {
        x -= currentSpeed;
        if (Math.abs(x) >= carousel.scrollWidth / 2) x = 0; // seamless loop
        carousel.style.transform = `translateX(${x}px)`;
        requestAnimationFrame(animate);
    }

    animate();

    // Adjust speed on hover
    carousel.querySelectorAll('a').forEach(item => {
        item.addEventListener('mouseenter', () => currentSpeed = hoverSpeed);
        item.addEventListener('mouseleave', () => currentSpeed = normalSpeed);
    });

    // Optional: Next/Prev buttons
    const next = document.querySelector(".tb-btn.next");
    const prev = document.querySelector(".tb-btn.prev");

    next.onclick = () => { x -= 300; };
    prev.onclick = () => { x += 300; };
});



</script>