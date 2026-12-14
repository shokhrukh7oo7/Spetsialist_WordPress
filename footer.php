<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package specialist
 */

?>
<?php
$lang = pll_current_language();
?>

<footer>
	<div class="footer-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mt-5">
					<div class="footer-item">
						<div class="footer-logo">
							<?php
							$logo_image = get_field('footer_logo', 'options_' . $lang);
							?>
							<img src="<?= esc_url($logo_image['url']) ?>" alt="<?= esc_attr($logo_image['alt']) ?>" />
						</div>
						<ul>
							<?php
							$address_image = get_field('footer_address_image', 'options_' . $lang);
							$email_image = get_field('footer_email_image', 'options_' . $lang);
							$phone_image = get_field('footer_phone_image', 'options_' . $lang);
							?>
							<li>
								<img src="<?= esc_url($address_image['url']); ?>"
									alt="<?= esc_attr($address_image['alt']); ?>" />
								<p><?= the_field('footer_address_text', 'options_' . $lang); ?></p>
							</li>
							<li>
								<img src="<?= esc_url($email_image['url']); ?>"
									alt="<?= esc_attr($email_image['alt']); ?>" />
								<a href="mailto:<?= the_field('footer_email_link', 'options_' . $lang); ?>"><?= the_field('email_text', 'options_' . $lang); ?>
								</a>
							</li>
							<li>
								<img src="<?= esc_url($phone_image['url']); ?>"
									alt="<?= esc_attr($phone_image['alt']) ?>" />
								<a
									href="tel:<?= the_field('footer_phone_number', 'options_' . $lang); ?>"><?= the_field('footer_phone_number', 'options_' . $lang); ?></a>
							</li>
							<li>
								<img src="<?= esc_url($phone_image['url']); ?>"
									alt="<?= esc_attr($phone_image['alt']) ?>" />
								<a
									href="tel:<?= the_field('footer_phone_number_extra', 'options_' . $lang); ?>"><?= the_field('footer_phone_number_extra', 'options_' . $lang); ?></a>
							</li>
						</ul>

						<div class="develop-wrapper">
							<p>Spetsialist • Ташкент © 2025</p>
							<a href="https://webline.uz"><?= the_field('developed', 'options_' . $lang); ?></a>
						</div>
					</div>
				</div>

				<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mt-5">
					<div class="footer-item">
						<h4><?= the_field('footer_header_1', 'options_' . $lang); ?></h4>
						<ul>
							<?php
							wp_nav_menu([
								'theme_location' => 'footer-menu',
								'container' => false,
								'items_wrap' => '%3$s',
								'link_before' => '',
								'link_after' => '',
							])
								?>
							<!-- <li>
								<a href="/assets/pages/about-us.html">О нас</a>
							</li>
							<li>
								<a href="/assets/pages/course.html">Курсы</a>
							</li>
							<li>
								<a href="/assets/pages/sertificates.html">Сертификаты</a>
							</li>
							<li>
								<a href="/assets/pages/testimonials.html">Отзывы</a>
							</li>
							<li>
								<a href="/assets/pages/contacts.html">Контакты</a>
							</li> -->
						</ul>
					</div>
				</div>

				<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mt-5">
					<div class="footer-item">
						<h4><?= the_field('footer_header_2', 'options_' . $lang); ?></h4>
						<ul>

							<?php if (have_rows('footer_socials', 'options_' . $lang)): ?>
								<?php while (have_rows('footer_socials', 'options_' . $lang)):
									the_row();
									$footer_text = get_sub_field('footer_social_text', 'options_' . $lang);
									$footer_link = get_sub_field('footer_social_link', 'options_' . $lang);
									?>
									<li>
										<a href="<?= esc_url($footer_link); ?>"><?= esc_html($footer_text); ?></a>
									</li>
								<?php endwhile; ?>
							<?php endif; ?>

							<!-- <li>
								<a href="#">Telegram</a>
							</li>
							<li>
								<a href="#">Instagram</a>
							</li>
							<li>
								<a href="#">Youtube</a>
							</li>
							<li>
								<a href="#">Facebook</a>
							</li>
							<li>
								<a href="#">Threeds</a>
							</li> -->
						</ul>
					</div>
				</div>

				<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mt-5">
					<div class="footer-item">
						<div class="form-header">
							<h4><?= the_field('footer_header_3', 'options_' . $lang); ?></h4>
							<p><?= the_field('footer_header_description', 'options_' . $lang); ?></p>
						</div>
						<form id="application-form" novalidate>
							<div class="form-group">
								<input type="text" id="name"
									placeholder="<?= the_field('footer_input_name', 'options_' . $lang); ?>" required />
								<div class="error-text" id="name-error"></div>
							</div>

							<div class="form-group phone-group">
								<input type="tel" id="phone" class="phone-input"
									placeholder="<?= the_field('footer_input_phone', 'options_' . $lang); ?>"
									required />
							</div>
							<div class="error-text" id="phone-error"></div>

							<div class="form-group">
								<input type="email" id="email"
									placeholder="<?= the_field('footer_input_email', 'options_' . $lang); ?>"
									required />
								<div class="error-text" id="email-error"></div>
							</div>

							<button type="submit" class="btn contact-btn" id="contact-btn">
								<?= the_field('footer_btn_text', 'options_' . $lang); ?>
							</button>
						</form>
						<div class="develop-wrapper develop-wrapper-mobile">
							<p>Spetsialist • Ташкент © 2025</p>
							<a href="https://webline.uz"><?= the_field('developed', 'options_' . $lang); ?></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>

<?php
$lang = pll_current_language(); // получаем текущий язык
?>

<div class="contact-modal hidden" id="contact-modal">
	<div class="modal-header">
		<div class="modal-header-title">
			<h3><?= get_field('modal_header', 'options_' . $lang); ?></h3>
			<p><?= get_field('modal_description', 'options_' . $lang); ?></p>
		</div>
		<button class="btn close-btn" id="close-btn">
			<?php
			$image = get_field('modal_close_image', 'options_' . $lang);
			if ($image):
				?>
				<img src="<?= esc_url($image['url']) ?>" alt="<?= esc_attr($image['alt']); ?>" />
			<?php endif; ?>
		</button>
	</div>

	<div class="modal-body">
		<form>
			<div class="form-group">
				<input class="form-control" name="last-name" id="last-name" type="text"
					placeholder="<?= get_field('modal_surname', 'options_' . $lang); ?>" />
			</div>
			<div class="form-group">
				<input class="form-control" name="first-name" id="first-name" type="text"
					placeholder="<?= get_field('modal_name', 'options_' . $lang); ?>*" />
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


<div class="overlay hidden" id="overlay"></div>

<?php wp_footer(); ?>

</body>

</html>