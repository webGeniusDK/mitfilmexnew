<?php
/**
 * mitfilmex functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package mitfilmex
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.1' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function mitfilmex_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on mitfilmex, use a find and replace
		* to change 'mitfilmex' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'mitfilmex', get_template_directory() . '/languages' );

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
            'logged-in'              => esc_html__( 'Primary - Logged In', 'mitfilmex' ),
            'logged-out'             => esc_html__( 'Primary - Logged Out', 'mitfilmex' ),
            'account-menu-logged-in' => esc_html__( 'My Account Menu - Logged In', 'mitfilmex' ),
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
			'mitfilmex_custom_background_args',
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
    $bp_xs = '480px';
    $bp_sm = '768px';
    $bp_xl = '2560px';
    $bp_xxl = '3000px';


    add_image_size('smallest', $bp_xs, 9999);
    add_image_size('small', $bp_sm, 9999);
    add_image_size('larger', $bp_xl, 9999);
    add_image_size('largest', $bp_xxl, 9999);

    /**
     * User roles configuration
     */

    $roles_set = get_option('my_roles_are_set');
    if(!$roles_set){
        remove_role( 'subscriber' );
        remove_role( 'editor' );
        remove_role( 'contributor' );
        remove_role( 'author' );
        remove_role( 'medlem' );

        add_role('rights-holder', 'Rettighedshaver', array(
            'read' => true,
            'create_posts' => true,
            'edit_posts' => true,
            'edit_others_posts' => false,
            'publish_posts' => false,
            'manage_categories' => false,
        ));
        update_option('my_roles_are_set',true);
    }
}
add_action( 'after_setup_theme', 'mitfilmex_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function mitfilmex_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'mitfilmex_content_width', 1260 );
}
add_action( 'after_setup_theme', 'mitfilmex_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function mitfilmex_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'mitfilmex' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'mitfilmex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'mitfilmex_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function mitfilmex_scripts() {

    function choose_file_type(): string {
        if (in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'))) {
            $file_type = '';
        } else {
            $file_type = '.min';
        }
        return $file_type;
    }
    wp_enqueue_style( 'mitfilmex-styles', get_template_directory_uri() . '/style' . choose_file_type() . '.css', array(), _S_VERSION );


	wp_enqueue_style( 'mitfilmex-google-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap', array(), _S_VERSION );
    wp_style_add_data( 'mitfilmex-google-fonts', 'rtl', 'replace' );

	wp_enqueue_script( 'mitfilmex-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
    wp_localize_script('mitfilmex-navigation', 'mitFilmexScreenReaderText', array(
        $christiania_l10n['expand']         = __( 'Expand child menu', 'mitfilmex' ),
        $christiania_l10n['collapse']       = __( 'Collapse child menu', 'mitfilmex' )
    ));

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
    $jtime = filemtime(get_stylesheet_directory() . '/js/custom.min.js');
    wp_enqueue_script('mitfilmex-custom-scripts', get_template_directory_uri() . '/js/custom' . choose_file_type() . '.js', array('jquery'), $jtime, true);
    $site_parameters = array(
        'site_url' => get_site_url(),
        'theme_directory' => get_template_directory_uri()
    );
    wp_localize_script('mitfilmex-custom-scripts', 'SiteParameters', $site_parameters);

    wp_enqueue_script( 'mitfilmex-modal', get_template_directory_uri() . '/js/lity.min.js', array( 'jquery' ), '20221209', true );
    wp_enqueue_script('jquery-form');

    wp_enqueue_script('jquery-ui-datepicker');
    wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
}
add_action( 'wp_enqueue_scripts', 'mitfilmex_scripts' );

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
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}
/**
 * MitFilmex Custom Post Types
 */
require get_template_directory() . '/inc/mitfilmex-custom-post-types.php';

/**
 * API Functions
 */
require get_template_directory() . '/inc/api-functions.php';


/**
 * Temp function to import users from old site and their contracts
 * THIS FUNCTION SHOULD BE REMOVED ONCE THE SITE IS LIVE
 */
 require get_template_directory() . '/inc/import-users-and-contracts-functions.php';

/**
 * Remove admin bar for all users except administrators
 */
add_action('after_setup_theme', 'remove_admin_bar');
function remove_admin_bar() {
    if (!current_user_can('administrator') && !is_admin()) {
        show_admin_bar(false);
    }
}

add_action('init', 'lock_down_login_access');
function lock_down_login_access(): void {

	if ( ! ADMIN_ACCESS ) {
		if ( in_array( $_SERVER['PHP_SELF'], array( '/wp-login.php', '/wp-register.php' ) ) ){
            global $wp;
            header('Location: ' . home_url());
        }
	}
}
// Disabling emails on local environment
if (in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'))) {
    add_filter('wp_mail','disabling_emails', 10, 1);
    function disabling_emails( $args ){
        error_log('Emails are disabled on local environment - in functions.php');
        unset($args['to']);
        return $args;
    }
}

function prefix_env_settings() {

    // If settings have already been updated, return early
    if ( 1 == get_transient( 'dev-settings-updated' ) ) {
        return;
    }

    include_once( ABSPATH . 'wp-admin/includes/plugin.php' );

    // Define test environments
    $test_envs = array(
        'https://mitfilmex.local', // Local
        'https://mitfilmexdev.wpengine.com', // Development
        'https://mitfilmexstg.wpengine.com',
    );

    // If site is a test environment
    if ( in_array( site_url(), $test_envs ) ) {
        // Disable outbound emails
        activate_plugins( '/disable-emails/disable-emails.php' );

        // Transient is set for 24 hours
        set_transient( 'dev-settings-updated', 1, ( 60 * 60 * 24 ) );
        error_log( 'dev-settings-updated' );
    }

}
add_action( 'init', 'prefix_env_settings' );