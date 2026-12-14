<?php
$lang = pll_current_language();
?>


<div class="container-bg">
    <div class="container">
        <div class="top-bar-wrapper">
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
                    <a href="<?= esc_attr($email_text) ?>"><?= esc_html($email_text) ?></a>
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
</div>

<header>
    <div class="container">
        <div class="header-wrapper-default">
            <nav class="navbar-wrapper">
                <div class="navbar-logo-wrapper">
                    <?php
                    $logo = get_field('logo_other', 'options');
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?= esc_url($logo['url']); ?>" alt="<?= esc_attr($logo['alt']); ?>" />
                    </a>
                </div>

                <div class="navbar-menu-wrapper" id="nav-menu">
                    <ul class="navbar-menu-list">
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'header-menu',
                            'container' => false,
                            'items_wrap' => '%3$s',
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
        </div>
    </div>
</header>