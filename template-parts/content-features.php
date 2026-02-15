<section class="topics-section">
    <div class="container">

        <h2 class="section-title">
            Explore key topics across various areas of advanced prostate cancer care
        </h2>

        <?php
        $args = [
            'post_type' => 'topics', 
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

        <div class="topic-row <?php echo ($counter % 2 == 0) ? 'reverse' : ''; ?>">

            <div class="topic-image">
                <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>">
            </div>

            <div class="topic-content">
                <h3><?php the_title(); ?></h3>

                <?php if ($description) : ?>
                    <p><?php echo esc_html($description); ?></p>
                <?php endif; ?>

                <a href="<?php the_permalink(); ?>" class="topic-btn">
                    FIND OUT MORE →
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




<section class="topics-section">
    <div class="topics-container">

        <h2 class="topics-title">
            Explore key topics across various areas of advanced prostate cancer care
        </h2>

        <?php
        $args = [
            'post_type' => 'topics',
            'posts_per_page' => -1,
        ];

        $query = new WP_Query($args);
        $count = 0;

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $count++;
                $description = get_field('description');
        ?>

        <div class="topic-row <?php echo ($count % 2 == 0) ? 'reverse' : ''; ?>">

            <div class="topic-image">
                <?php the_post_thumbnail('large'); ?>
            </div>

            <div class="topic-content">
                <h3><?php the_title(); ?></h3>

                <p><?php echo esc_html($description); ?></p>

                <a href="<?php the_permalink(); ?>" class="topic-btn">
                    FIND OUT MORE →
                </a>
            </div>

        </div>

        <?php endwhile; wp_reset_postdata(); endif; ?>

    </div>
</section>
