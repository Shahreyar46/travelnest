

<?php
/**
 * Theme basic setup.
 *
 * @package travelnest
 */
// Set the content width based on the theme's design and stylesheet.
if ( ! isset( $content_width ) ) {
	$content_width = 1140; /* pixels */
}
if ( ! function_exists( 'travelnest_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
    function travelnest_setup(){
        /*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on travelnest, use a find and replace
		 * to change 'travelnest' to the name of your theme in all the template files
		 */
        load_theme_textdomain( 'travelnest');

        // Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

        /*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

        // This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'primary-menu' => esc_html__( 'Primary Menu', 'travelnest' ),
		) );
       /*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		// Support HTML5, Script & Style
		add_theme_support( 'html5', [ 'script', 'style' ] );
        
        /*
		 * Adding Thumbnail basic support
		 */
		add_theme_support( 'post-thumbnails' );

		add_image_size("package-squre",306,255,true);

        /*
		 * Adding Thumbnail Size
		 */


        // Set up the WordPress Theme logo feature.
	
			$logo_defaults = array(
				'height'      => 40,
				'width'       => 169,
				'flex-height' => false,
				'flex-width'  => true,
			);
		add_theme_support( 'custom-logo', $logo_defaults );

        // Add support for Block Styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );
		//Add search for

		add_theme_support( 'html5', array( 'search-form', 'comment-list' ) );

    }

endif; //travelnest_setup

add_action( 'after_setup_theme', 'travelnest_setup' );



/*
 *  Sticky and Others Pages Custom Logo Setup
 */
function travelnest_customize_register( $wp_customize ) {
    $wp_customize->add_setting(
        'mobile_header_logo',
        array(
            'sanitize_callback' => 'esc_attr',
        )
    );
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'mobile_header_logo', array(
        'label' => __('Mobile Logo', 'travelnest'),
        'section' => 'title_tagline',
        'settings' => 'mobile_header_logo',
        'priority' => 8
    )));
}
add_action( 'customize_register', 'travelnest_customize_register' );

