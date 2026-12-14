<?php
/*
 * Template Name: Главная страница
 */
get_header();
?>

<main>
    <section>
        <div class="courses-wrapper">
            <div class="container">
                <h1>
                    <?= the_field('course_header_title'); ?>
                </h1>

                <div class="course-card-wrapper">
                    <?php
                    $args = [
                        'post_type' => 'course',
                        'posts_per_page' => 6
                    ];
                    $query = new WP_Query($args);
                    if ($query->have_posts()): ?>
                        <div class="row">
                            <?php while ($query->have_posts()):
                                $query->the_post(); ?>
                                <div class="col-12 col-sm-6 col-lg-4 mt-3">
                                    <div class="courses-card">
                                        <div class="course-image">
                                            <?php the_post_thumbnail('full'); ?>
                                        </div>
                                        <div class="course-content">
                                            <h3><?php the_title(); ?></h3>

                                            <?php if (have_rows('course_features')): ?>
                                                <div class="course-features">
                                                    <?php while (have_rows('course_features')):
                                                        the_row(); ?>
                                                        <span
                                                            class="feature-badge"><?= esc_html(get_sub_field('feature_text')); ?></span>
                                                    <?php endwhile; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (have_rows('course_instructors')): ?>
                                                <div class="course-instructors">
                                                    <div class="instructor-avatars">
                                                        <?php while (have_rows('course_instructors')):
                                                            the_row();
                                                            $avatar = get_sub_field('instructor_avatar');
                                                            if ($avatar): ?>
                                                                <img src="<?= esc_url($avatar['url']); ?>"
                                                                    alt="<?= esc_attr($avatar['alt']); ?>" />
                                                            <?php endif;
                                                        endwhile; ?>
                                                    </div>
                                                    <div class="instructor-names">
                                                        <?php
                                                        if (have_rows('course_instructors')):
                                                            $instructors = [];
                                                            while (have_rows('course_instructors')):
                                                                the_row();
                                                                $instructors[] = get_sub_field('instructor_name');
                                                            endwhile;
                                                            $total = count($instructors);
                                                            ?>
                                                            <div class="instructor-names">
                                                                <?php if ($total === 1): ?>
                                                                    <p><?= esc_html($instructors[0]); ?></p>
                                                                <?php elseif ($total === 2): ?>
                                                                    <p><?= esc_html($instructors[0]); ?></p>
                                                                    <p><?= esc_html($instructors[1]); ?></p>
                                                                <?php elseif ($total > 2): ?>
                                                                    <p><?= esc_html($instructors[0]); ?></p>
                                                                    <?php
                                                                    $mentors_text = sprintf(
                                                                        _n(
                                                                            pll__('ещё %d ментор'),
                                                                            pll__('ещё %d менторов'),
                                                                            $total - 1
                                                                        ),
                                                                        $total - 1
                                                                    );
                                                                    ?>
                                                                    <span><?= esc_html($mentors_text); ?></span>


                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>

                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <?php
                                            $text = get_field('course_button_text');
                                            if ($text): ?>
                                                <a href="<?= get_permalink(); ?>" class="course-button"><?= esc_html($text); ?></a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif;
                    wp_reset_postdata(); ?>

                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="special-consultation">
            <div class="container">
                <h2 class="section-title"><?= the_field('feautures_header_title'); ?></h2>
                <p class="section-subtitle"><?= the_field('feautures_description'); ?></p>

                <div class="image-section">
                    <?php
                    $image = get_field('feautures_banner_image');
                    ?>
                    <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" />

                    <div class="features-grid">
                        <?php if (have_rows('features-grid')): ?>
                            <?php while (have_rows('features-grid')):
                                the_row();
                                $title = get_sub_field('title');
                                $description = get_sub_field('description');
                                ?>
                                <div class="feature-item">
                                    <h3><?= esc_html($title); ?></h3>
                                    <p><?= esc_html($description); ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <h2><?= the_field('question_header'); ?></h2>
                    <p>
                        <?= the_field('question_description'); ?>
                    </p>
                    <button class="btn contact-btn" id="contact-btn">
                        <?= the_field('question_btn_title'); ?>
                    </button>
                </div>

                <?php
                $left_vector = get_field('left_vector');
                $right_vector = get_field('right_vector');
                ?>
                <img class="vector-left" src="<?= esc_url($left_vector['url']); ?>"
                    alt="<?= esc_attr($left_vector['alt']); ?>" />
                <img class="vector-right" src="<?= esc_url($right_vector['url']); ?>"
                    alt="<?= esc_attr($right_vector['alt']); ?>" />
            </div>
        </div>
    </section>

    <section>
        <div class="testimonial-wrapper">
            <div class="container">
                <div class="glider-wrapper">
                    <div class="glider-header">
                        <h3><?= the_field('testimonial_header'); ?></h3>
                        <div class="glider-arrow-wrapper">
                            <button aria-label="Next" class="glider-next-testimonial">‹</button>
                            <button aria-label="Previous" class="glider-prev-testimonial">›</button>
                        </div>
                    </div>
                    <div class="glider-contain">
                        <div class="testimonial glider">
                            <?php
                            $testimonials = new WP_Query([
                                'post_type' => 'testimonial',
                                'posts_per_page' => 6,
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
                                    $video_url_raw = get_field('video_url');
                                    $video_url = ''; // обработанная ссылка
                            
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

                                    <div class="glider-item">
                                        <div class="glider-item-video">
                                            <img class="user-image" src="<?php the_post_thumbnail('full'); ?>"
                                                alt="<?= esc_attr($client_name); ?>" />
                                            <div class="play-btn-wrapper">
                                                <?php
                                                $modal_id = 'myModal-' . get_the_ID();
                                                ?>
                                                <button type="button" class="btn btn-primary video-btn" data-toggle="modal"
                                                    data-src="<?= esc_url($video_url); ?>" data-target="#myModal">
                                                    <a class="play-btn" href="#"></a>
                                                </button>
                                                <div class="modal fade" id="myModal" tabindex="-1" role="dialog"
                                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <div class="embed-responsive embed-responsive-16by9">
                                                                    <iframe class="embed-responsive-item" id="video" src=""
                                                                        allow="autoplay; encrypted-media"
                                                                        allowfullscreen></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="user-name"><?= get_the_title(); ?> • <?= esc_html($company); ?></p>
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
                                <?php endwhile;
                                wp_reset_postdata();
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section>
        <div class="our-teacher-wrapper">
            <div class="container">
                <div class="glider-wrapper">
                    <div class="glider-header">
                        <h3><?= the_field('team_header'); ?></h3>

                        <div class="glider-arrow-wrapper">
                            <button aria-label="Previous" class="glider-prev-teacher">‹</button>
                            <button aria-label="Next" class="glider-next-teacher">›</button>
                        </div>
                    </div>

                    <div class="glider-contain">
                        <div class="teacher glider">
                            <?php
                            $args = [
                                'post_type' => 'team',
                                'posts_per_page' => 6,
                                'orderby' => 'date',
                                'order' => 'DESC'
                            ];
                            $team_query = new WP_Query($args);

                            if ($team_query->have_posts()):
                                while ($team_query->have_posts()):
                                    $team_query->the_post();
                                    $experience = get_field('experience');
                                    $photo = get_field('photo') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
                                    ?>
                                    <div class="glider-item">
                                        <img src="<?= esc_url($photo) ?>" alt="<?= esc_attr(get_the_title()) ?>" />
                                        <div class="glider-item-image-wrapper">
                                            <h4><?php the_title(); ?></h4>
                                            <p><?= esc_html($experience) ?></p>
                                        </div>
                                        <div class="hover-content">
                                            <h4><?php the_title(); ?></h4>
                                            <p><?= esc_html($experience) ?></p>
                                            <ul>
                                                <?php if (have_rows('achievements')): ?>
                                                    <?php while (have_rows('achievements')):
                                                        the_row();
                                                        $icon = get_sub_field('photo');
                                                        $text = get_sub_field('achievement');
                                                        ?>
                                                        <li>
                                                            <img src="<?= esc_url($icon['url']); ?>"
                                                                alt="<?= esc_attr($icon['alt']); ?>" />
                                                            <p><?= esc_html($text) ?></p>
                                                        </li>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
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

    <section>
        <div class="tab-wrapper">
            <div class="container">
                <div class="tabs-container">
                    <h3><?= esc_html(get_field('tab_section_title')) ?></h3>

                    <div class="tabs-list">
                        <?php if (have_rows('tabs')):
                            $i = 0;
                            while (have_rows('tabs')):
                                the_row();
                                $tab_title = get_sub_field('tab_title');
                                $active_class = ($i === 0) ? 'active' : '';
                                ?>
                                <button class="tab-trigger <?= $active_class ?>" data-tab="tab-<?= $i ?>">
                                    <?= esc_html($tab_title) ?>
                                </button>
                                <?php
                                $i++;
                            endwhile;
                        endif; ?>
                    </div>

                    <?php if (have_rows('tabs')):
                        $j = 0;
                        while (have_rows('tabs')):
                            the_row();
                            $active_class = ($j === 0) ? 'active' : '';
                            ?>
                            <div class="tab-content <?= $active_class ?>" id="tab-<?= $j ?>">
                                <div class="card">
                                    <?php if (have_rows('tab_steps')):
                                        while (have_rows('tab_steps')):
                                            the_row();
                                            $icon = get_sub_field('step_icon');
                                            $text = get_sub_field('step_text');
                                            ?>
                                            <div class="card-item">
                                                <?php if ($icon): ?>
                                                    <img src="<?= esc_url($icon['url']) ?>" alt="icon" />
                                                <?php endif; ?>
                                                <p><?= esc_html($text) ?></p>
                                            </div>
                                        <?php endwhile; endif; ?>
                                </div>
                            </div>
                            <?php
                            $j++;
                        endwhile;
                    endif; ?>

                    <div class="tab-footer-wrapper">
                        <h3 class="tab-footer-title">
                            <?= esc_html(get_field('tab_footer_text')) ?>
                        </h3>
                        <button class="btn contact-btn" id="contact-btn">
                            <?= esc_html(get_field('tab_footer_button_text')) ?>
                        </button>
                    </div>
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
</main>

<?php
get_footer();
?>