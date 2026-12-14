<?php
/**
 * specialist functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package specialist
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function specialist_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on specialist, use a find and replace
	 * to change 'specialist' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('specialist', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'header-menu' => esc_html__('Меню в шапке', 'specialist'),
			'footer-menu' => esc_html__('Меню в подвале', 'specialist'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'specialist_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'specialist_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function specialist_content_width()
{
	$GLOBALS['content_width'] = apply_filters('specialist_content_width', 640);
}
add_action('after_setup_theme', 'specialist_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function specialist_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'specialist'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'specialist'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'specialist_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function specialist_scripts()
{
	wp_enqueue_style('specialist-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_enqueue_style('intltelinput', "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css", array(), _S_VERSION);
	wp_enqueue_style('fancybox', "https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css", array(), _S_VERSION);
	wp_enqueue_style('bootstrap', "https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css", array(), _S_VERSION);
	wp_enqueue_style('glider-min-css', get_template_directory_uri() . '/assets/css/glider.min.css', array(), _S_VERSION);
	wp_enqueue_style('styles', get_template_directory_uri() . '/assets/css/styles.css', array(), _S_VERSION);
	wp_enqueue_style('responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), _S_VERSION);


	wp_style_add_data('specialist-style', 'rtl', 'replace');

	wp_enqueue_script('specialist-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);
	wp_enqueue_script('fansybox-js', "https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js", array(), _S_VERSION, true);
	wp_enqueue_script('intltelinput-min-js', "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js", array(), _S_VERSION, true);
	wp_enqueue_script('intltelinput-utils', "https://cdn.jsdelivr.net/npm/sweetalert2@11", array(), _S_VERSION, true);
	wp_enqueue_script('glider-js', get_template_directory_uri() . '/assets/js/glider.js', array(), _S_VERSION, true);
	wp_enqueue_script('bootstrap-min', "https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js", array(), _S_VERSION, true);
	wp_enqueue_script('jquery-slim', "https://code.jquery.com/jquery-3.1.1.slim.min.js", array(), _S_VERSION, true);
	wp_enqueue_script('bootstrap-4-latest-min-js', "https://cdn.rawgit.com/JacobLett/bootstrap4-latest/master/bootstrap-4-latest.min.js", array(), _S_VERSION, true);
	wp_enqueue_script('script', get_template_directory_uri() . '/assets/js/script.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'specialist_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

// ------------------------------------------------------------------------
// Разрешить загрузку SVG
function allow_svg_upload($mimes)
{
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');

// Фильтр для безопасности SVG
function fix_svg_mime_type($data, $file, $filename, $mimes)
{
	$ext = isset($data['ext']) ? $data['ext'] : '';
	if ('svg' === $ext) {
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}
add_filter('wp_check_filetype_and_ext', 'fix_svg_mime_type', 10, 4);
// ------------------------------------------------------------------------
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Настройки верхней шапки',
		'menu_title' => 'Настройки верхней шапки',
		'menu_slug' => 'header-settings',
		'capability' => 'edit_posts',
		'redirect' => false,
		'post_id' => 'options_' . pll_current_language()
	));
}
// ------------------------------------------------------------------------
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Настройки подвала',
		'menu_title' => 'Настройки подвала',
		'menu_slug' => 'footer-settings',
		'capability' => 'edit_posts',
		'redirect' => false,
		'post_id' => 'options_' . pll_current_language()
	));
}
// ------------------------------------------------------------------------
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Соц.сети',
		'menu_title' => 'Соц.сети',
		'menu_slug' => 'social-settings',
		'capability' => 'edit_posts',
		'redirect' => false,
		'post_id' => 'options_' . pll_current_language()
	));
}
// ------------------------------------------------------------------------
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Модальная окна',
		'menu_title' => 'Модальная окна',
		'menu_slug' => 'modal-settings',
		'capability' => 'edit_posts',
		'redirect' => false,
		'post_id' => 'options_' . pll_current_language()
	));
}
// ------------------------------------------------------------------------
function register_course_strings_for_polylang()
{
	if (function_exists('pll_register_string')) {
		pll_register_string('course_more_mentor_singular', 'ещё %d ментор', 'Courses');
		pll_register_string('course_more_mentor_plural', 'ещё %d менторов', 'Courses');
	}
}
add_action('init', 'register_course_strings_for_polylang');

// ------------------------------------------------------------------------
function register_course_post_type()
{
	register_post_type('course', array(
		'labels' => array(
			'name' => 'Курсы',
			'singular_name' => 'Курс',
		),
		'public' => true,
		'has_archive' => true,
		'rewrite' => array('slug' => 'courses'),
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
		'menu_icon' => 'dashicons-welcome-learn-more',
	));
	// Зарегистрировать тип записи для Polylang
	if (function_exists('pll_register_post_type')) {
		pll_register_post_type('course');
	}

}
add_action('init', 'register_course_post_type');
// ------------------------------------------------------------------------
function register_testimonial_post_type()
{
	register_post_type('testimonial', [
		'labels' => [
			'name' => 'Отзывы',
			'singular_name' => 'Отзыв',
			'add_new' => 'Добавить отзыв',
			'edit_item' => 'Редактировать отзыв',
			'new_item' => 'Новый отзыв',
			'view_item' => 'Просмотреть отзыв',
			'search_items' => 'Поиск отзыва',
		],
		'public' => true,
		'has_archive' => true,
		'menu_icon' => 'dashicons-testimonial',
		'supports' => ['title', 'editor', 'thumbnail'],
	]);
}
add_action('init', 'register_testimonial_post_type');
// ------------------------------------------------------------------------
function register_team_post_type()
{
	register_post_type('team', [
		'labels' => [
			'name' => 'Команда',
			'singular_name' => 'Член команды',
			'add_new' => 'Добавить члена команды',
			'edit_item' => 'Редактировать члена команды',
			'new_item' => 'Новый член команды',
			'view_item' => 'Просмотреть члена команды',
			'search_items' => 'Поиск члена команды',
		],
		'public' => true,
		'has_archive' => true,
		'menu_icon' => 'dashicons-groups',
		'supports' => ['title', 'editor', 'thumbnail'],
	]);
}
add_action('init', 'register_team_post_type');
// ------------------------------------------------------------------------

function register_sertificates_post_type()
{
	register_post_type('sertificates', [
		'labels' => [
			'name' => 'Сертификаты',
			'singular_name' => 'Сертификат',
			'add_new' => 'Добавить сертификат',
			'edit_item' => 'Редактировать сертификат',
			'new_item' => 'Новый сертификат',
			'view_item' => 'Просмотреть сертификат',
			'search_items' => 'Поиск сертификатов',
		],
		'public' => true,
		'has_archive' => true,
		'menu_icon' => 'dashicons-awards',
		'supports' => ['title', 'editor', 'thumbnail'],
	]);
}
add_action('init', 'register_sertificates_post_type');
// ------------------------------------------------------------------------
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Логотип',
		'menu_title' => 'Логотип', 
		'menu_slug' => 'logo-settings',
		'capability' => 'edit_posts',
		'redirect' => false,
	));
}
// ------------------------------------------------------------------------
function add_menu_list_class($classes, $item, $args)
{
	if ($args->theme_location === 'header-menu') {
		$classes[] = 'navbar-menu-item';
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'add_menu_list_class', 10, 3);
