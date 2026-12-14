<?php
/*
    Template Name: О нас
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
                <!-- <img src="<?= get_template_directory_uri() . '/assets/images/banner/about-us.png' ?>" alt="image" /> -->
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="about-us-content">
                <h3>
                    <?= the_field('description'); ?>
                </h3>

                <div class="about-us-intro-content">
                    <h3><?= the_field('header_top'); ?></h3>
                    <p>
                        <?= the_field('description_top'); ?>
                    </p>
                </div>

                <div class="about-us-list-wrapper">
                    <h3><?= the_field('header_bottom'); ?></h3>
                    <div class="about-us-list">
                        <?php if (have_rows('informations')): ?>
                            <div class="about-us-list">
                                <?php while (have_rows('informations')):
                                    the_row();
                                    $number = get_sub_field('number');
                                    $title = get_sub_field('header');
                                    $description = get_sub_field('description');
                                    $link_text = get_sub_field('btn_text');
                                    $arrow_icon = get_sub_field('image'); // массив с url, alt
                                    ?>
                                    <div class="about-us-list-item">
                                        <h3><?= esc_html($number); ?></h3>
                                        <div class="about-us-list-content">
                                            <h4><?= esc_html($title); ?></h4>
                                            <p><?= esc_html($description); ?></p>
                                            <div class="about-us-list-btn-wrapper">
                                                <p><?= esc_html($link_text); ?></p>
                                                <a href="<?= get_permalink(20) ?>">
                                                    <?php if (!empty($arrow_icon['url'])): ?>
                                                        <img src="<?= esc_url($arrow_icon['url']); ?>"
                                                            alt="<?= esc_attr($arrow_icon['alt']); ?>" />
                                                    <?php endif; ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="about-info-wrapper">
            <div class="container">
                <h1><?= the_field('header'); ?></h1>
                <p>
                    <?= the_field('about_description'); ?>
                </p>

                <div class="about-info-container">
                    <?php if (have_rows('info')): ?>
                        <?php while (have_rows('info')):
                            the_row();
                            $image = get_sub_field('image');
                            $description = get_sub_field('description');
                            ?>
                            <div class="about-info-item">
                                <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>">
                                <p><?= esc_html($description); ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="sertificate-wrapper">
            <div class="container">
                <div class="glider-wrapper">
                    <div class="glider-header">
                        <h3><?= the_field('sertificate_header'); ?></h3>

                        <div class="glider-arrow-wrapper">
                            <button aria-label="Previous" class="glider-prev-sertificate">‹</button>
                            <button aria-label="Next" class="glider-next-sertificate">›</button>
                        </div>
                    </div>

                    <div class="glider-contain">
                        <div class="sertificate glider">

                            <?php
                            $args = [
                                'post_type' => 'sertificates',
                                'posts_per_page' => 6,
                                'orderby' => 'date',
                                'order' => 'DESC'
                            ];
                            $team_query = new WP_Query($args);

                            if ($team_query->have_posts()):
                                while ($team_query->have_posts()):
                                    $team_query->the_post();
                                    $photo = get_field('photo') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
                                    ?>
                                    <div class="glider-item">
                                        <a data-fancybox="gallery" href="<?= esc_url($photo); ?>">
                                            <img src="<?= esc_url($photo); ?>" alt="<?= esc_attr(get_the_title()); ?>" />
                                        </a>
                                    </div>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </div>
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