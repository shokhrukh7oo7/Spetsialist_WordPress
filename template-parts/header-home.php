<?php
$lang = pll_current_language();
?>

<div class="container">
    <div class="top-bar">
        <div class="top-bar-left">
            <?php
            $email_image = get_field('email_image', 'options_' . $lang);
            $email_text = get_field('email_text', 'options_' . $lang);

            $phone_image = get_field('phone_image', 'options_' . $lang);
            $phone1 = get_field('top_bar_phone_1', 'options_' . $lang);
            $phone2 = get_field('top_bar_phone_2', 'options_' . $lang);
            ?>
            <div class="contact-item">
                <img src="<?= $email_image ?>" alt="<?= esc_attr(['alt']) ?>" />
                <a href="mailto:<?= esc_attr($email_text) ?>"><?= esc_html($email_text) ?></a>
            </div>
            <div class="divider">|</div>
            <div class="contact-item">
                <img src="<?= $phone_image ?>" alt="<?= esc_attr(['alt']) ?>" />
                <a href="tel:<?= esc_attr($phone1) ?>"><?= esc_html($phone1) ?></a>
            </div>
            <div class="divider">|</div>
            <div class="contact-item">
                <img src="<?= $phone_image ?>" alt="<?= esc_attr(['alt']) ?>" />
                <a href="tel:<?= esc_attr($phone2) ?>"><?= esc_html($phone2) ?></a>
            </div>
        </div>

        <div class="top-bar-right">
            <div class="social-wrapper">
                <p class="social-title"><?= the_field('text_social', 'options_' . $lang); ?></p>
                <ul class="social-list">

                    <?php if (have_rows('social_links', 'options_' . $lang)): ?>
                        <?php while (have_rows('social_links', 'options_' . $lang)):
                            the_row();
                            $link = get_sub_field('link');
                            $image = get_sub_field('image');
                            ?>
                            <li class="social-item">
                                <a href="<?= esc_url($link); ?>" target="_blank">
                                    <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" />
                                </a>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="divider">|</div>

            <div class="language-wrapper">
                <div class="dropdown">
                    <?php
                    $languages = pll_the_languages(array(
                        'hide_if_empty' => 0,
                        'raw' => 1
                    ));

                    if ($languages) {
                        $current_lang = pll_current_language();
                        ?>
                        <a class="btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <?= esc_html($languages[$current_lang]['name']); ?>
                        </a>

                        <ul class="dropdown-menu">
                            <?php foreach ($languages as $slug => $lang_item): ?>
                                <?php if ($slug !== $current_lang): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= esc_url($lang_item['url']); ?>">
                                            <?= esc_html($lang_item['name']); ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<header>
    <div class="container">
        <div class="header-wrapper" style="
            background-image: linear-gradient(
                rgba(0, 0, 0, 0.25),
                rgba(0, 0, 0, 0.25)
              ),
              url('<?= the_field('banner_image'); ?>');
          ">
            <nav class="navbar-wrapper">
                <div class="navbar-logo-wrapper">
                    <?php
                    $logo = get_field('logo_home', 'options');
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?= esc_url($logo['url']); ?>" alt="<?= esc_attr($logo['alt']); ?>" />
                    </a>
                </div>

                <div class="navbar-menu-wrapper" id="nav-menu">

                    <ul class="navbar-menu-list">
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'header-menu', // регистрируем это место
                            'container' => false,
                            'items_wrap' => '%3$s', // убирает лишний <ul>
                            'link_before' => '',
                            'link_after' => '',
                        ])
                            ?>
                    </ul>

                    <div class="navbar-contact-wrapper d-block d-xl-none">
                        <button class="btn contact-btn" id="contact-btn">
                            <?= get_field('modal_btn_title', 'options_' . $lang); ?>
                        </button>
                    </div>
                </div>
                <div class="navbar-contact-wrapper d-none d-xl-block">
                    <button class="btn contact-btn" id="contact-btn">
                        <?= get_field('modal_btn_title', 'options_' . $lang); ?>
                    </button>
                </div>

                <!-- Бургер-кнопка -->
                <button class="navbar-toggler d-xl-none" type="button" id="burger-btn" aria-label="Toggle navigation">
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                </button>
            </nav>

            <div class="header-content">
                <h1 class="header-content-title">
                    <?= the_field('banner_header_title'); ?>
                </h1>

                <p class="header-content-description">
                    <?= the_field('banner_description'); ?>
                </p>

                <?php
                $course_btn = get_field('course_btn_text');
                $video_btn = get_field('video_btn_text');
                $video_url = get_field('video_url');
                ?>
                <div class="course-btn-wrapper">
                    <a href="<?= get_permalink(pll_get_post(20, pll_current_language())) ?>"
                        class="course-btn"><?= esc_html($course_btn); ?></a>

                    <div class="play-btn-wrapper">
                        <button type="button" class="btn btn-primary video-btn" data-toggle="modal"
                            data-src="<?= esc_url($video_url); ?>" data-target="#myModal">
                            <?= esc_html($video_btn); ?> <a class="play-btn" href="#"></a>
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="embed-responsive embed-responsive-16by9">
                                            <iframe class="embed-responsive-item" src="" id="video"
                                                allow="autoplay; encrypted-media" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="social-proof">
                    <div class="avatars">

                        <?php if (have_rows('specialists')): ?>
                            <?php while (have_rows('specialists')):
                                the_row();
                                $avatar = get_sub_field('image');
                                ?>
                                <img src="<?= esc_url($avatar['url']); ?>" alt="<?= esc_attr($avatar['alt']) ?>">
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                    <p><?= the_field('text_extra'); ?></p>
                </div>
            </div>
        </div>
    </div>
</header>