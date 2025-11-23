<?php
/**
 * artisticx functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package artisticx
 */

define('ARTISTICX_THEME_DRI', get_template_directory());
define('ARTISTICX_INC_DRI', get_template_directory() . '/inc/');
define('ARTISTICX_THEME_URI', get_template_directory_uri());
define('ARTISTICX_CSS_PATH', ARTISTICX_THEME_URI . '/assets/css');
define('ARTISTICX_JS_PATH', ARTISTICX_THEME_URI . '/assets/js');
define('ARTISTICX_IMG_PATH', ARTISTICX_THEME_URI . '/assets/images');
define('Artisticx_Admin_DRI', ARTISTICX_THEME_DRI . '/admin');

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function artisticx_setup(){
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on artisticx, use a find and replace
	 * to change 'artisticx' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('artisticx', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');
	add_image_size('artisticx-img-size-1', 435, 323, true);
	add_image_size('artisticx-img-size-2', 733, 465, true);
	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');
	remove_theme_support('widgets-block-editor');
	add_filter( 'big_image_size_threshold', '__return_false' );

	add_theme_support('post-formats', [
		'standard', 'image', 'video', 'gallery'
	]);

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	//Woocommerc
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'artisticx'),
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
			'artisticx_custom_background_args',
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
add_action('after_setup_theme', 'artisticx_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function artisticx_content_width(){
	$GLOBALS['content_width'] = apply_filters('artisticx_content_width', 640);
}
add_action('after_setup_theme', 'artisticx_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function artisticx_widgets_init(){
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'artisticx'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'artisticx'),
			'before_widget' => '<div id="%1$s" class="%2$s art-sidebar-widget ul-li-block headline">',
			'after_widget' => '</div>',
			'before_title' => '<h3 class="widget-title">',
			'after_title' => '</h3>',
		)
	);
	register_sidebar(
		array(
			'name' => esc_html__('Shop Siderbar', 'artisticx'),
			'id' => 'shop-sidebar-1',
			'description' => esc_html__('Add widgets here.', 'artisticx'),
			'before_widget' => '<div id="%1$s" class="widget mt-30 %2$s ul-li-block">',
			'after_widget' => '</div>',
			'before_title' => '<h2 class="widget__title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'artisticx_widgets_init');



/**
 *Google Font Load 
 */
if (!function_exists('artisticx_fonts_url')):

	function artisticx_fonts_url(){
		$fonts_url = '';
		$font_families = array();
		$subsets = 'latin';

		if ('off' !== _x('on', 'Archivo: on or off', 'artisticx')) {
			$font_families[] = 'Archivo:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i';
		}
		
		if ($font_families) {
			$fonts_url = add_query_arg(
				array(
					'family' => urlencode(implode('|', $font_families)),
					'subset' => urlencode($subsets),
				),
				'https://fonts.googleapis.com/css'
			);
		}

		return esc_url_raw($fonts_url);
	}
endif;


/**
 * Enqueue scripts and styles.
 */
function artisticx_scripts(){

	wp_enqueue_style('artisticx-google-fonts', artisticx_fonts_url(), array(), null);
	wp_enqueue_style( 'clash-grotes', 'https://api.fontshare.com/v2/css?f[]=clash-grotesk@200,300,400,500,600,700,1&display=swap', false ); 
	wp_enqueue_style('bootstrap', ARTISTICX_CSS_PATH . '/bootstrap.min.css');
	wp_enqueue_style('fontawesome', ARTISTICX_CSS_PATH . '/fontawesome.min.css');
	wp_enqueue_style('e-animations', ARTISTICX_CSS_PATH . '/animate.css');
	wp_enqueue_style('swiper-artisticx', ARTISTICX_CSS_PATH . '/swiper.min.css');
	wp_enqueue_style('magnific-popup', ARTISTICX_CSS_PATH . '/magnific-popup.css');
	wp_enqueue_style('artisticx-main', ARTISTICX_CSS_PATH . '/style.css');

	if (class_exists('WooCommerce')) {
		wp_enqueue_style('woocommerce-style', get_template_directory_uri() . '/woocommerce/woocommerce.css');
	}

	$your_curnt_lang = apply_filters('wpml_current_language', NULL);
	if (is_rtl() && $your_curnt_lang != 'en') {
		wp_enqueue_style('artisticx-rtl', ARTISTICX_CSS_PATH . '/rtl.css');
	}

	wp_enqueue_style('artisticx-style', get_stylesheet_uri(), array());

	wp_enqueue_script( 'imagesloaded', ['jquery'], false, true );
    wp_enqueue_script( 'jquery-ui-core', ['jquery'], false, true );
	wp_enqueue_script('bootstrap-bundle', ARTISTICX_JS_PATH . '/bootstrap.bundle.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('swiper-bundle', ARTISTICX_JS_PATH . '/swiper-bundle.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('wow', ARTISTICX_JS_PATH . '/wow.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('appear', ARTISTICX_JS_PATH . '/appear.js', array('jquery'), '1.0', true);
	wp_enqueue_script('gsap', ARTISTICX_JS_PATH . '/gsap.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('knob', ARTISTICX_JS_PATH . '/knob.js', array('jquery'), '1.0', true);
	wp_enqueue_script('magnific-popup', ARTISTICX_JS_PATH . '/jquery.magnific-popup.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('magnific-popup', ARTISTICX_JS_PATH . '/jquery.magnific-popup.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('marquee', ARTISTICX_JS_PATH . '/jquery.marquee.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('curtains', ARTISTICX_JS_PATH . '/curtains.umd.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('parallax-scroll', ARTISTICX_JS_PATH . '/parallax-scroll.js', array('jquery'), '1.0', true);
	wp_enqueue_script('inputarrow', ARTISTICX_JS_PATH . '/jquery.inputarrow.js', array('jquery'), '1.0', true);
	wp_enqueue_script('isotope', ARTISTICX_JS_PATH . '/isotope.pkgd.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('counterup', ARTISTICX_JS_PATH . '/jquery.counterup.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('waypoints', ARTISTICX_JS_PATH . '/waypoints.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('service', ARTISTICX_JS_PATH . '/service.js', array('jquery'), '1.0', true);
	wp_enqueue_script('lenis', ARTISTICX_JS_PATH . '/lenis.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('split-type', ARTISTICX_JS_PATH . '/split-type.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('ScrollTrigger', ARTISTICX_JS_PATH . '/ScrollTrigger.min.js', array('jquery'), '1.0', true);
	wp_enqueue_script('matter', ARTISTICX_JS_PATH . '/matter.js', array('jquery'), '1.0', true);
	wp_enqueue_script('throwable', ARTISTICX_JS_PATH . '/throwable.js', array('jquery'), '1.0', true);
	
	wp_enqueue_script('SplitText', ARTISTICX_JS_PATH . '/SplitText.min.js', array('jquery'), '1.0', true);
	
	
	wp_enqueue_script('artisticx-script', ARTISTICX_JS_PATH . '/script.js', array('jquery'), '1.0', true);


	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'artisticx_scripts');

/**
 * Implement the Custom Header feature.
 */
require ARTISTICX_THEME_DRI . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require ARTISTICX_THEME_DRI . '/inc/template-tags.php';

/**
 * Custom template tags for this theme.
 */
require ARTISTICX_THEME_DRI . '/inc/class-wp-artisticx-navwalker.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require ARTISTICX_THEME_DRI . '/inc/template-functions.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require ARTISTICX_THEME_DRI . '/inc/artisticx-functions.php';

/**
 * Cs Fremwork Config
 */
require ARTISTICX_THEME_DRI . '/inc/cs-framework-functions.php';

/**
 * Dynamic Style
 */
require ARTISTICX_THEME_DRI . '/inc/dynamic-style.php';

/**
 * artisticx Core Functions
 */
require ARTISTICX_THEME_DRI . '/inc/artisticx-helper-class.php';

/**
 * artisticx Core Functions
 */
require ARTISTICX_THEME_DRI . '/inc/admin/class-admin-dashboard.php';


/**
 * Customizer additions.
 */
require ARTISTICX_THEME_DRI . '/inc/customizer.php';

/**
 * fladient Core Functions
 */
require ARTISTICX_THEME_DRI . '/inc/admin/demo-import/functions.php';

/**
 * Initial Breadcrumb
 */
require ARTISTICX_THEME_DRI . '/inc/breadcrumb-init.php';


/**
 * artisticx Megamenu
 *
 * @return void
 */
function artisticx_megamenu_enable() {
	return true;
}
add_filter( 'th_enable_megamenu', 'artisticx_megamenu_enable' );


/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require ARTISTICX_THEME_DRI . '/inc/jetpack.php';
}

