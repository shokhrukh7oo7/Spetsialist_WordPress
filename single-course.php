<?php
get_header();
?>

<main>
    <section>
        <div class="container">
            <div class="course-detail-wrapper">
                <div class="course-detail-left">
                    <div class="course-detail-header">
                        <h3><?php the_title(); ?></h3>
                        <div class="course-features">
                            <?php if (have_rows('course_features')): ?>
                                <div class="course-features">
                                    <?php while (have_rows('course_features')):
                                        the_row(); ?>
                                        <span class="feature-badge"><?= esc_html(get_sub_field('feature_text')); ?></span>
                                    <?php endwhile; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mentors-wrapper">
                        <p><?= the_field('text_mentors'); ?></p>
                        <?php if (have_rows('course_instructors')): ?>
                            <div class="course-instructors">
                                <div class="instructor-avatars">
                                    <?php while (have_rows('course_instructors')):
                                        the_row();
                                        $avatar = get_sub_field('instructor_avatar');
                                        if ($avatar): ?>
                                            <img src="<?= esc_url($avatar['url']); ?>" alt="<?= esc_attr($avatar['alt']); ?>" />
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
                    </div>

                    <div class="checkout-btn">
                        <a href="/assets/pages/payment.html"><?= the_field('text_btn_course_detail'); ?></a>
                    </div>
                </div>

                <div class="course-detail-right">
                    <?php
                    $text_over_image = get_field('text_over_image');
                    $image = get_field('image');
                    $image_line = get_field('image_line');
                    ?>
                    <p><?= esc_html($text_over_image); ?></p>
                    <?php if ($image): ?>
                        <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" />
                    <?php endif; ?>
                    <?php if ($image_line): ?>
                        <img src="<?= esc_url($image_line['url']); ?>" alt="<?= esc_attr($image_line['alt']); ?>"
                            class="course-vector" />
                    <?php endif; ?>
                </div>
            </div>

            <div class="course-banner-info-title">
                <h3>
                    <?= the_field('course_detail_description'); ?>
                </h3>
            </div>
        </div>
    </section>

    <section>
        <div class="accordion-box">
            <div class="container">
                <h4 class="accordion-header-title"><?= the_field('accordion_header_title'); ?></h4>
                <div class="accordion-wrapper">
                    <div class="accordion-container">
                        <div class="accordion" id="accordionExample">
                            <?php if (have_rows('accordion')):
                                $i = 1; ?>
                                <?php while (have_rows('accordion')):
                                    the_row();
                                    $title = get_sub_field('title');
                                    ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button <?= $i > 1 ? 'collapsed' : '' ?>" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>"
                                                aria-expanded="<?= $i === 1 ? 'true' : 'false' ?>"
                                                aria-controls="collapse<?= $i ?>">
                                                <?= $i . '. ' . esc_html($title) ?>
                                            </button>
                                        </h2>
                                        <div id="collapse<?= $i ?>"
                                            class="accordion-collapse collapse <?= $i === 1 ? 'show' : '' ?>"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <?php if (have_rows('items')): ?>
                                                    <ul>
                                                        <?php while (have_rows('items')):
                                                            the_row(); ?>
                                                            <li><?= esc_html(get_sub_field('item')) ?></li>
                                                        <?php endwhile; ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $i++; endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="pricee-wrapper">
                        <div class="price-top">
                            <h5><?= the_field('price_top_header'); ?></h5>
                            <?php if (have_rows('price_info')): ?>
                                <div class="price-info">
                                    <?php while (have_rows('price_info')):
                                        the_row();
                                        $label = get_sub_field('label');
                                        $value = get_sub_field('value');
                                        ?>
                                        <div class="item">
                                            <?php if ($label): ?>
                                                <p><?= esc_html($label); ?></p><?php endif; ?>
                                            <?php if ($value): ?><span><?= esc_html($value); ?></span><?php endif; ?>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            <?php endif; ?>

                            <a href="#" class="btn pay-btn"><?= the_field('price_btn_title'); ?>
                            </a>
                        </div>

                        <div class="price-bottom">
                            <h5><?= the_field('price_bottom_header'); ?></h5>
                            <p>
                                <?= the_field('price_bottom_description'); ?>
                            </p>
                            <a href="/assets/pages/contacts.html"
                                class="btn call-back-btn"><?= the_field('price_bottom_btn_title'); ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="course-detail-info-wrapper">
                    <h2><?= the_field('extra_header_title'); ?></h2>
                    <div class="course-detail-info">
                        <?php if (have_rows('course_benefits')): ?>
                            <?php while (have_rows('course_benefits')):
                                the_row();
                                $text = get_sub_field('text');
                                $icon = get_sub_field('icon');
                                ?>
                                <div class="item">
                                    <img src="<?= esc_url($icon ? $icon['url'] : get_template_directory_uri() . '/assets/images/check-circle.svg') ?>"
                                        alt="<?= esc_attr($icon ? $icon['alt'] : 'icon') ?>" />
                                    <p><?= esc_html($text) ?></p>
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
            <div class="course-glider-wrapper">
                <div class="glider-wrapper">
                    <div class="glider-header">
                        <h3><?= the_field('slider_header_title'); ?></h3>
                    </div>

                    <div class="glider-contain">
                        <div class="course-detail glider">
                            <?php if (have_rows('slider')): ?>
                                <?php while (have_rows('slider')):
                                    the_row();
                                    $image = get_sub_field('image');
                                    ?>
                                    <div class="glider-item">
                                        <img src="<?= esc_url($image['url']) ?>" alt="<?= esc_attr($image['alt']) ?>" />
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer(); ?>