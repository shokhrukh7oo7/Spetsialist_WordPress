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
                        <span class="feature-badge"><?= esc_html(get_sub_field('feature_text')); ?></span>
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
                                <img src="<?= esc_url($avatar['url']); ?>" alt="<?= esc_attr($avatar['alt']); ?>" />
                            <?php endif;
                        endwhile; ?>
                    </div>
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
                                // Текст перевода: ещё %d ментор / ещё %d менторов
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

                    <!-- <div class="instructor-names">
                        <?php while (have_rows('course_instructors')):
                            the_row(); ?>
                            <p><?= esc_html(get_sub_field('instructor_name')); ?></p>
                        <?php endwhile; ?>
                    </div> -->
                </div>
            <?php endif; ?>

            <?php
            $text = get_field('course_button_text');
            if ($text): ?>
                <a href="<?= esc_url($link); ?>" class="course-button"><?= esc_html($text); ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>