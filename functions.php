<?php
/**
 * Studio Marant functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Studio_Marant
 */

if ( ! defined( 'STUDIO_MARANT_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'STUDIO_MARANT_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function studio_marant_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Studio Marant, use a find and replace
		* to change 'studio-marant' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'studio-marant', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'mainMenu' => esc_html__( 'Main Menu', 'studio-marant' ),
			'headerUtilityMenu' => esc_html__( 'Header Utility Menu', 'studio-marant' ),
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
			'studio_marant_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'studio_marant_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function studio_marant_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'studio_marant_content_width', 640 );
}
add_action( 'after_setup_theme', 'studio_marant_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function studio_marant_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'studio-marant' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'studio-marant' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'studio_marant_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function studio_marant_scripts() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style( 'studio-marant-style', get_stylesheet_uri(), array(), STUDIO_MARANT_VERSION );
	wp_style_add_data( 'studio-marant-style', 'rtl', 'replace' );

	$styles = array(
		'studio-marant-fonts'        => 'assets/css/studio-marant-fonts.css',
		'studio-marant-slick'        => 'assets/css/slick.css',
		'studio-marant-theme'        => 'assets/css/studio-marant-theme.css',
		'studio-marant-utilities'    => 'assets/css/utilities.css',
		'studio-marant-spacer'       => 'assets/css/spacer.css',
		'studio-marant-form'         => 'assets/css/studio-marant-form.css',
		'studio-marant-slick-custom' => 'assets/css/studio-marant-slick-custom.css',
		'studio-marant-video'        => 'assets/css/video-behaviors.css',
		'studio-marant-video-popup'  => 'assets/css/video-popup.css',
	);

	foreach ( $styles as $handle => $relative_path ) {
		$file_path = $theme_dir . '/' . $relative_path;

		if ( file_exists( $file_path ) ) {
			wp_enqueue_style( $handle, $theme_uri . '/' . $relative_path, array(), filemtime( $file_path ) );
		}
	}

	$scripts = array(
		'studio-marant-slick'      => array(
			'path' => 'assets/js/slick.js',
			'deps' => array( 'jquery' ),
		),
		'studio-marant-vimeo'      => array(
			'path' => 'assets/js/jquery.mb.vimeo_player.min.js',
			'deps' => array( 'jquery' ),
		),
		'studio-marant-hamburger'  => array(
			'path' => 'assets/js/hamburger-menu.js',
			'deps' => array( 'jquery' ),
		),
		'studio-marant-carousels'  => array(
			'path' => 'assets/js/studio-marant-carousels.js',
			'deps' => array( 'jquery', 'studio-marant-slick' ),
		),
		'studio-marant-video'      => array(
			'path' => 'assets/js/video-behaviors.js',
			'deps' => array(),
		),
		'studio-marant-video-popup' => array(
			'path' => 'assets/js/video-popup.js',
			'deps' => array(),
		),
		'studio-marant-scripts'    => array(
			'path' => 'assets/js/scripts.js',
			'deps' => array( 'jquery', 'studio-marant-slick' ),
		),
	);

	foreach ( $scripts as $handle => $asset ) {
		$file_path = $theme_dir . '/' . $asset['path'];

		if ( file_exists( $file_path ) ) {
			wp_enqueue_script( $handle, $theme_uri . '/' . $asset['path'], $asset['deps'], filemtime( $file_path ), true );
		}
	}

}
add_action( 'wp_enqueue_scripts', 'studio_marant_scripts' );

/**
 * Load theme helper files.
 *
 * Keep theme-only utilities here.
 *
 * @return void
 */
function studio_marant_load_theme_files() {
	$theme_files = array(
		get_template_directory() . '/inc/image-sizes.php',
	);

	foreach ( $theme_files as $theme_file ) {
		if ( file_exists( $theme_file ) ) {
			require_once $theme_file;
		}
	}

	$helper_files = glob( get_template_directory() . '/inc/helper-functions/*.php' );

	if ( empty( $helper_files ) ) {
		return;
	}

	sort( $helper_files );

	foreach ( $helper_files as $helper_file ) {
		if ( ! is_string( $helper_file ) ) {
			continue;
		}

		require_once $helper_file;
	}
}

studio_marant_load_theme_files();

/**
 * Disable the block editor across the site.
 *
 * The current content workflow is based on classic editing plus ACF-driven
 * flexible content.
 *
 * @param bool   $use_block_editor Whether to use the block editor.
 * @param string $post_type        Current post type.
 * @return bool
 */
function studio_marant_disable_gutenberg( $use_block_editor, $post_type ) {
	unset( $use_block_editor, $post_type );

	return false;
}
add_filter( 'use_block_editor_for_post_type', 'studio_marant_disable_gutenberg', 10, 2 );

/**
 * Disable the block widget editor and restore classic widgets.
 *
 * @return void
 */
function studio_marant_disable_block_widgets() {
	remove_theme_support( 'widgets-block-editor' );
}
add_action( 'after_setup_theme', 'studio_marant_disable_block_widgets' );

/**
 * Return frontend block-style handles that should be removed.
 *
 * @return string[]
 */
function studio_marant_get_blocked_style_handles() {
	return array(
		'wp-block-library',
		'wp-block-library-theme',
		'global-styles',
		'classic-theme-styles',
	);
}

/**
 * Remove block-library styles from the frontend.
 *
 * @return void
 */
function studio_marant_disable_block_library_css() {
	foreach ( studio_marant_get_blocked_style_handles() as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'studio_marant_disable_block_library_css', 100 );
add_action( 'wp_print_styles', 'studio_marant_disable_block_library_css', 100 );

/**
 * Remove block-library styles in the admin where they are not needed.
 *
 * @return void
 */
function studio_marant_disable_block_library_css_admin() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
}
add_action( 'admin_enqueue_scripts', 'studio_marant_disable_block_library_css_admin', 100 );
