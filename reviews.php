<section class="reviews-section">
  <div class="reviews">

    <div class="top-bar">
      <h2 class="main-title">Review from <span>Real People</span></h2>

      <div class="nav-arrows">
        <button class="arrow-btn">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/leftarrow.png">
        </button>
        <button class="arrow-btn">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/rightarrow.png">
        </button>
      </div>
    </div>

    <div class="trust-row">
      <div class="rating">4.5/5</div>
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/star.png" class="trust-logo" />
      <span>Trustpilot</span>
      <div class="based">Based on 9842 Reviews</div>
    </div>
<div class="reviews-wrapper">

  <div class="review-item">
    <div class="review-card">
      <p class="review-text">
        “Really impressed with the quality! The material feels premium, and it looks exactly 
        like the pictures. Definitely worth the price.”
      </p>

<div class="stars">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
</div>

    </div>

    <div class="profile">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/person.png" class="avatar" alt="">
      <div>
        <h4>Evelyn</h4>
        <span>1 Day ago</span>
      </div>
    </div>
  </div>
    <div class="review-item">
    <div class="review-card">
      <p class="review-text">
        “Really impressed with the quality! The material feels premium, and it looks exactly 
        like the pictures. Definitely worth the price.”
      </p>

   <div class="stars">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
</div>

    </div>

    <div class="profile">
 <img src="<?php echo get_template_directory_uri(); ?>/assets/images/person.png" class="avatar" alt="">
      <div>
        <h4>Evelyn</h4>
        <span>1 Day ago</span>
      </div>
    </div>
  </div>
    <div class="review-item">
    <div class="review-card">
      <p class="review-text">
        “Really impressed with the quality! The material feels premium, and it looks exactly 
        like the pictures. Definitely worth the price.”
      </p>

<div class="stars">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
</div>

    </div>

    <div class="profile">
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/person.png" class="avatar" alt="">
      <div>
        <h4>Evelyn</h4>
        <span>1 Day ago</span>
      </div>
    </div>
  </div>

    <div class="review-item">
    <div class="review-card">
      <p class="review-text">
        “Really impressed with the quality! The material feels premium, and it looks exactly 
        like the pictures. Definitely worth the price.”
      </p>

    <div class="stars">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group-1754.png" alt="">
</div>

    </div>

    <div class="profile">
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/person.png" class="avatar" alt="">
      <div>
        <h4>Evelyn</h4>
        <span>1 Day ago</span>
      </div>
    </div>
  </div>

</div>


  </div>
</section>

<script>
  const wrapper = document.querySelector('.reviews-wrapper');
  const leftBtn = document.querySelector('.arrow-btn:first-child');
  const rightBtn = document.querySelector('.arrow-btn:last-child');

  const scrollAmount = 350;

  leftBtn.onclick = () => wrapper.scrollLeft -= scrollAmount;
  rightBtn.onclick = () => wrapper.scrollLeft += scrollAmount;
</script>
