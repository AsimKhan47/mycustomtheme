<?php get_header(); ?>

<?php if ( is_front_page() ) : ?>
    <?php get_template_part('hero'); ?>
    <?php get_template_part('categories-section'); ?>
        <?php get_template_part('top-product'); ?>
        <?php get_template_part('carousal'); ?>

          <?php get_template_part('specialoffer'); ?>
          <?php get_template_part('bestsellersection'); ?>
          <?php get_template_part('reviews'); ?>
          <?php get_template_part('trust'); ?>
<?php endif; ?>

<main>

    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            the_title('<h2>', '</h2>');
            the_content();
        endwhile;
    else :
        echo '';
    endif;
    ?>
</main>

<?php get_footer(); ?>
