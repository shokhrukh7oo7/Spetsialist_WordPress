<?php
/*
    Template name: Курсы
*/
get_header();
?>

<main>
    <section>
        <div class="container">
            <div class="about-us-banner-wrapper">
                <?php
                $banner_image = get_field('banner');
                if ($banner_image): ?>
                    <img src="<?= esc_url($banner_image['url']); ?>" alt="<?= esc_attr($banner_image['alt']); ?>" />
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="about-us-content">
                <h3>
                    <?= the_field('banner_description'); ?>
                </h3>
            </div>
        </div>
    </section>

    <section>
        <div class="courses-wrapper">
            <div class="container">
                <div class="course-card-wrapper">
                    <div class="row">
                        <?php
                        $paged = get_query_var('paged') ?: 1;
                        $args = [
                            'post_type' => 'course',
                            'posts_per_page' => 6,
                            'paged' => $paged
                        ];
                        $query = new WP_Query($args);
                        if ($query->have_posts()):
                            while ($query->have_posts()):
                                $query->the_post();
                                get_template_part('template-parts/course-card');
                            endwhile;
                        endif;
                        ?>
                    </div>
                </div>

                <div class="pagination">
                    <?php
                    echo paginate_links([
                        'total' => $query->max_num_pages,
                        'prev_text' => '&laquo;', // «
                        'next_text' => '&raquo;', // »
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </section>

    <?php
    $lang = pll_current_language();
    ?>

    <section>
        <div class="about-social-wrapper">
            <div class="container">
                <h3>
                    <?= get_field('social_description_1', 'options_' . $lang); ?>
                </h3>
                <p class="about-social-description">
                    <?= get_field('social_description_2', 'options_' . $lang); ?>
                </p>
                <div class="about-social-box">
                    <p class="about-social-title"><?= get_field('social_header', 'options_' . $lang); ?></p>
                    <div class="about-social">
                        <?php if (have_rows('social_media', 'options_' . $lang)): ?>
                            <?php while (have_rows('social_media', 'options_' . $lang)):
                                the_row();
                                $link = get_sub_field('social_link');
                                $icon = get_sub_field('social_image');
                                ?>
                                <a href="<?= esc_url($link); ?>">
                                    <img src="<?= esc_url($icon['url']); ?>" alt="<?= esc_attr($icon['alt']); ?>" />
                                </a>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
?>