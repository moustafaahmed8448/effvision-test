<?php 
get_header();


if ( is_front_page() ) {

?>
    <main id="main-content" class="main-wrapper container">

        <section class="hero-wrapper">
            <?php get_template_part('template-parts/hero-apc'); ?>
        </section>

        <section class="services-wrapper">
            <?php get_template_part('template-parts/services'); ?>
        </section>

        <section class="testimonials-wrapper">
            <?php get_template_part('template-parts/testimonials'); ?>
        </section>

        <section class="features-wrapper">
            <?php get_template_part('template-parts/content-features'); ?>
        </section>

        <section class="latest-posts-section">
            <?php get_template_part( 'template-parts/archive' ); ?>
        </section>

    </main>

<?php

} elseif ( is_singular() ) {

    if ( is_page() ) {
        get_template_part( 'template-parts/page' ); 
    } else {
        get_template_part( 'template-parts/single' );
    }

} elseif ( is_archive() ) {

    get_template_part( 'template-parts/archive' );

} elseif ( is_search() ) {

    get_template_part( 'template-parts/search' );

} else {

    get_template_part( 'template-parts/404' );
}

get_footer();
