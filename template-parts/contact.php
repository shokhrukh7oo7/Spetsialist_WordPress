<?php
/*
    Template name: Контакты
*/
get_header();
?>

<main>
    <section>
        <div class="container">
            <div class="contact-address-wrapper">
                <h3><?= the_field('address_header'); ?> <span><?= the_field('address_description'); ?></span></h3>
                <h3><?= the_field('phone_header'); ?> <a
                        href="tel: <?= the_field('phone_number'); ?>"><?= the_field('phone_number'); ?></a> /
                    <a href="tel: <?= the_field('extra_phone_number'); ?>"><?= the_field('extra_phone_number'); ?></a>
                </h3>
                <h3><?= the_field('email_header'); ?> <a href="mailto:<?= the_field('email_link'); ?>"
                        class="email-link"><?= the_field('email_text'); ?></a>
                </h3>
            </div>

            <div class="map-wrapper">
                <iframe src="<?= esc_url(get_field('map_url')); ?>" width="600" height="450" style="border:0;"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <?php
    $lang = pll_current_language();
    ?>

    <section>
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-form-wrapper">
                    <div class="contact-form">
                        <h3><?= get_field('modal_header', 'options_' . $lang); ?></h3>
                        <p><?= get_field('modal_description', 'options_' . $lang); ?></p>
                        <form>
                            <div class="form-group">
                                <input class="form-control" name="last-name" id="last-name" type="text"
                                    placeholder="<?= get_field('modal_surname', 'options_' . $lang); ?>" />
                            </div>
                            <div class="form-group">
                                <input class="form-control" name="first-name" id="first-name" type="text"
                                    placeholder="<?= get_field('modal_name', 'options_' . $lang); ?>" />
                            </div>
                            <div class="form-group">
                                <input class="form-control" type="tel" name="phone-number" id="phone-number"
                                    placeholder="<?= get_field('modal_phone_number', 'options_' . $lang); ?>" />
                            </div>
                            <div class="form-group">
                                <input class="form-control" type="email" name="email" id="email"
                                    placeholder="<?= get_field('modal_email', 'options_' . $lang); ?>" />
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" name="message" id="message"
                                    placeholder="<?= get_field('modal_textarea', 'options_' . $lang); ?>"></textarea>
                            </div>

                            <button class="btn send-btn">
                                <?= get_field('modal_btn_text', 'options_' . $lang); ?>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="about-social-wrapper">
                    <div class="container">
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

            </div>
        </div>
    </section>
</main>

<?php
get_footer();
?>