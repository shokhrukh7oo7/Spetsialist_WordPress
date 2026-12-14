<?php
/*
    Template name: Отзывы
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
                    <?= the_field('header'); ?>
                </h3>
            </div>
        </div>
    </section>

    <section>
        <div class="comment-wrapper">
            <div class="container">
                <div class="comment-item-wrapper">
                    <?php
                    $paged = get_query_var('paged') ?: 1;
                    $testimonials = new WP_Query([
                        'post_type' => 'testimonial',
                        'posts_per_page' => 6,
                        'paged' => $paged,
                    ]);

                    if ($testimonials->have_posts()):
                        while ($testimonials->have_posts()):
                            $testimonials->the_post();
                            $video_url_raw = get_field('video_url');
                            $video_url = get_field('video_url');
                            $company = get_field('company');
                            $header = get_field('header');
                            $testimonial = get_field('testimonial');
                            $client_name = get_field('client_name');
                            $client_image = get_field('client_image');
                            if (strpos($video_url_raw, 'youtube.com/watch') !== false) {
                                parse_str(parse_url($video_url_raw, PHP_URL_QUERY), $query_vars);
                                if (!empty($query_vars['v'])) {
                                    $video_url = 'https://www.youtube.com/embed/' . $query_vars['v'];
                                }
                            } elseif (strpos($video_url_raw, 'youtu.be/') !== false) {
                                $video_id = basename($video_url_raw);
                                $video_url = 'https://www.youtube.com/embed/' . $video_id;
                            } else {
                                $video_url = $video_url_raw;
                            }
                            ?>
                            <div class="comment-item">
                                <div class="glider-item-video">
                                    <?php if (has_post_thumbnail()): ?>
                                        <img class="user-image" src="<?php the_post_thumbnail_url('full'); ?>"
                                            alt="<?= esc_attr($client_name); ?>" />
                                    <?php endif; ?>
                                    <div class="play-btn-wrapper">
                                        <button type="button" class="btn btn-primary video-btn" data-toggle="modal"
                                            data-src="<?= esc_url($video_url); ?>" data-target="#myModal">
                                            <a class="play-btn" href="#"></a>
                                        </button>
                                        <!-- Модальное окно для видео -->
                                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <div class="embed-responsive embed-responsive-16by9">
                                                            <iframe class="embed-responsive-item" id="video" src=""
                                                                allow="autoplay; encrypted-media" allowfullscreen></iframe>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="user-name"><?= esc_html(get_the_title()); ?> • <?= esc_html($company); ?></p>
                                </div>
                                <div class="glider-item-content">
                                    <h3><?= esc_html($header); ?></h3>
                                    <div class="rating">
                                        <?php if (have_rows('rating')): ?>
                                            <?php while (have_rows('rating')):
                                                the_row();
                                                $icon = get_sub_field('icon');
                                                ?>
                                                <img src="<?= esc_url($icon['url']); ?>" alt="<?= esc_attr($icon['alt']); ?>" />
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                    <?= $testimonial ?>
                                    <div class="glider-item-footer">
                                        <div class="glider-item-footer-info">
                                            <h4><?= esc_html($client_name); ?></h4>
                                            <p><?= esc_html($company); ?></p>
                                        </div>
                                        <?php if ($client_image): ?>
                                            <img src="<?= esc_url($client_image['url']); ?>"
                                                alt="<?= esc_attr($client_image['alt']); ?>" />
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>

                        <?php wp_reset_postdata(); ?>
                    <?php else: ?>
                        <p>Отзывов пока нет.</p>
                    <?php endif; ?>
                </div>
                <!-- Пагинация -->
                <div class="pagination">
                    <?php
                    echo paginate_links([
                        'total' => $testimonials->max_num_pages,
                        'current' => $paged,
                        'prev_text' => '«',
                        'next_text' => '»',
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