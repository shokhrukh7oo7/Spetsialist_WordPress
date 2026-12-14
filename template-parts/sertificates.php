<?php
/*
    Template name: Сертификаты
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
                    <img src="<?= esc_url($banner_image['url']); ?>" alt="<?= esc_attr($banner_image['alt']); ?>">
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="about-us-content">
                <h3>
                    <?= the_field('header'); ?>
                </h3>
            </div>
        </div>
    </section>

    <section>
        <div class="sertificate-image-wrapper">
            <div class="container">
                <div class="row">

                    <?php
                    $paged = get_query_var('paged') ?: 1;

                    $args = [
                        'post_type' => 'sertificates',
                        'posts_per_page' => 12,
                        'paged' => $paged,
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ];
                    $team_query = new WP_Query($args);

                    if ($team_query->have_posts()):
                        while ($team_query->have_posts()):
                            $team_query->the_post();
                            $photo = get_field('photo') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
                            ?>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mt-3">
                                <div class="sertificate-item">
                                    <a data-fancybox="gallery" href="<?= esc_url($photo); ?>">
                                        <img src="<?= esc_url($photo); ?>" alt="<?= esc_attr(get_the_title()); ?>" />
                                    </a>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        ?>
                        <?php
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
                <div class="pagination">
                    <?php
                    echo paginate_links([
                        'total' => $team_query->max_num_pages,
                        'current' => $paged,
                        'prev_text' => '‹',
                        'next_text' => '›'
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
                        <?php if (have_rows('social_media', 'option_' . $lang)): ?>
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