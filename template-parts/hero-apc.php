<section class="hero-section hero-slide">
    <div class="impact-banner container">
        <div class="impact-card">
            <!-- Left: "The impact of aPC" -->
            <div class="impact-label">
                <span class="label-l">The impact of</span>
                <span class="label-xl">aPC<span class="arrow">→</span></span>
            </div>

            <!-- Right: The Stats -->
            <div class="impact-stats">
                <div class="stats-number">313,780</div>
                <p>
                  <p class="stats-text">  new instances of prostate cancer  </p>(PCa) in 2025 in the United States<sup>1</sup>
                </p>
            </div>
        </div>
    </div>
            <!-- Content Side -->
        <div class="hero-content">
            <h1 class="hero-title">
                aPC Central: Comprehensive care information for advanced prostate cancer (aPC)
            </h1>
            <p class="hero-subtitle">
                Arming healthcare professionals with knowledge, guidance, and support to care for aPC patients
            </p>
            <p class="hero-description">
                Effective management and care of patients with advanced prostate cancer is critical for better outcomes. aPC Central is a resource that includes helpful, up-to-date information...
            </p>
        </div>

         <!-- Image Side -->
        <div class="hero-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero.png" alt="Healthcare professionals">
        </div>
</section>







<section class="topics-section">
    <div class="container">

        <h2 class="section-title">
            Explore key topics across various areas of advanced prostate cancer care
        </h2>

        <?php
        $args = [
            'post_type' => 'prostate-cancer-care',
            'posts_per_page' => -1,
        ];

        $query = new WP_Query($args);
        $counter = 0;

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $counter++;
                $description = get_field('description');
                $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        ?>

        <div class="topic-row reveal<?php echo ($counter % 2 == 0) ? '' : ''; ?>">

            <div class="topic-image">
                <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>">
            </div>

            <div class="topic-content">
                <h3><?php the_title(); ?></h3>

                <?php if ($description) : ?>
                    <p><?php echo esc_html($description); ?></p>
                <?php endif; ?>
<?php $button_texts = [
    'FIND OUT MORE',
    'DISCOVER MORE',
    'EXPLORE NOW'
];
?>
<?php
$btn_text = $button_texts[ ($counter - 1) % count($button_texts) ];
?>

<a href="<?php the_permalink(); ?>" class="topic-btn">
    <?php echo esc_html($btn_text); ?> →
</a>

            </div>

        </div>

        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>

    </div>
</section>
