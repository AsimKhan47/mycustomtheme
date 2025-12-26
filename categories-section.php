<section class="shop-categories container">

    <h2 class="cat-heading">Shop by <span>Categories</span></h2>

    <div class="cat-slider-wrapper">

        <!-- Left/Right buttons at top-right -->
        <div class="slider-controls">
            <button class="slider-btn left-btn"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/leftarrow.png"></button>
            <button class="slider-btn right-btn"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/rightarrow.png"></button>
        </div>

        <div class="cat-slider">
            <div class="cat-slider-inner">

                <!-- Category #1 -->
                <a href="/multivitamins" class="cat-box">
                    <div class="cat-content">
                        <h3>Suppliment</h3>
                        <p>150 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/suppliment.png" alt="Multivitamins" class="cat-img">
                </a>

                <!-- Category #2 -->
                <a href="/hair-care" class="cat-box">
                    <div class="cat-content">
                        <h3>Sport Nutrition</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/creatine.png" alt="Hair Care" class="cat-img">
                </a>

                <!-- Category #3 -->
                <a href="/immunity-boosters" class="cat-box">
                    <div class="cat-content">
                        <h3>Food & Snacks</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cat.png" alt="Immunity Boosters" class="cat-img">
                </a>

                <!-- Category #4 -->
                <a href="/kids-vitamins" class="cat-box">
                    <div class="cat-content">
                        <h3>Personal Care</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/care.png" alt="Kids Vitamins" class="cat-img">
                </a>

                <!-- Category #5 -->
                <a href="/skin-care" class="cat-box">
                    <div class="cat-content">
                        <h3>Sport Nutritions</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/versus.png" alt="Skin Care" class="cat-img">
                </a>

                <!-- Duplicate Categories -->
                <a href="/multivitamins" class="cat-box">
                    <div class="cat-content">
                        <h3>Suppliment</h3>
                        <p>150 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/suppliment.png" alt="Multivitamins" class="cat-img">
                </a>
                <a href="/hair-care" class="cat-box">
                    <div class="cat-content">
                        <h3>Sport Nutritions</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/creatine.png" alt="Hair Care" class="cat-img">
                </a>
                <a href="/immunity-boosters" class="cat-box">
                    <div class="cat-content">
                        <h3>Food & Snacks</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cat.png" alt="Immunity Boosters" class="cat-img">
                </a>
                <a href="/kids-vitamins" class="cat-box">
                    <div class="cat-content">
                        <h3>Personal Care</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/care.png" alt="Kids Vitamins" class="cat-img">
                </a>
                <a href="/skin-care" class="cat-box">
                    <div class="cat-content">
                        <h3>Sport Nutritions</h3>
                        <p>1 Products</p>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/versus.png" alt="Skin Care" class="cat-img">
                </a>

            </div>
        </div>

        <!-- Dots -->
        <div class="slider-dots"></div>

    </div>

</section>




<script>
document.addEventListener('DOMContentLoaded', () => {
    const slider = document.querySelector('.cat-slider-inner');
    const boxes = slider.querySelectorAll('.cat-box');
    const leftBtn = document.querySelector('.left-btn');
    const rightBtn = document.querySelector('.right-btn');
    const dotsContainer = document.querySelector('.slider-dots');

    const visibleCount = 5; // 5 visible
    let currentIndex = 0;
    const totalPages = Math.ceil(boxes.length / visibleCount);

    // Create dots
    for(let i=0; i<totalPages; i++){
        const dot = document.createElement('span');
        if(i===0) dot.classList.add('active');
        dot.addEventListener('click', () => {
            currentIndex = i * visibleCount;
            updateSlider();
        });
        dotsContainer.appendChild(dot);
    }

    const dots = dotsContainer.querySelectorAll('span');
function updateSlider() {
    const containerWidth = document.querySelector('.cat-slider').offsetWidth;
    const scrollAmount = containerWidth / visibleCount;
    slider.style.transform = `translateX(-${currentIndex * scrollAmount}px)`;

    // Update active dot
    const activeDotIndex = Math.floor(currentIndex / visibleCount);
    dots.forEach(d => d.classList.remove('active'));
    if(dots[activeDotIndex]) dots[activeDotIndex].classList.add('active');

    // Optional: rearrange width for all dots dynamically
    dots.forEach((dot, i) => {
        if(dot.classList.contains('active')){
            dot.style.width = '60px'; // active wide
        } else {
            dot.style.width = '12px'; // small
        }
    });
}


    rightBtn.addEventListener('click', () => {
        if (currentIndex < boxes.length - visibleCount) {
            currentIndex += visibleCount;
            updateSlider();
        }
    });

    leftBtn.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex -= visibleCount;
            updateSlider();
        }
    });

    window.addEventListener('resize', updateSlider);
});
</script>
