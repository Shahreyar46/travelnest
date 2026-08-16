<?php
/**
 * travelnest enqueue scripts
 *
 * @package travelnest
 */


if ( ! function_exists( 'travelnest_scripts' ) ) {

	function travelnest_enqueue_scripts() {
		// Get the theme data.
		$the_theme = wp_get_theme();

		//Fonts
		wp_enqueue_style( 'font-Rubik', '//fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700;800;900&display=swap', array(), $the_theme->get( 'Version' ), 'all' );

		wp_enqueue_style( 'font-Poppins', '//fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap', array(), $the_theme->get( 'Version' ), 'all' );
		
		wp_enqueue_style( 'font-quicksand', '//fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap', array(), $the_theme->get( 'Version' ), 'all' );
		
		wp_enqueue_style( 'font-worksans', '//fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap', array(), $the_theme->get( 'Version' ), 'all' );

		
		//style
		wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), $the_theme->get( 'Version' ), 'all' );
		
		wp_enqueue_style( 'animated', get_template_directory_uri() . '/assets/css/animate.css', array(), $the_theme->get( 'Version' ), 'all' );
		
		//wp_enqueue_style( 'flaticon', get_template_directory_uri() . '/assets/font/flaticon.css', array(), $the_theme->get( 'Version' ), 'all' );

		//wp_enqueue_style( 'boxicons', get_template_directory_uri() . '/assets/css/boxicons.min.css', array(), $the_theme->get( 'Version' ), 'all' );

		wp_enqueue_style( 'owl-carousel', get_template_directory_uri() . '/assets/css/owl.carousel.min.css', array(), $the_theme->get( 'Version' ), 'all' );
		
		wp_enqueue_style( 'magnific-popup', get_template_directory_uri() . '/assets/css/magnific-popup.css', array(), $the_theme->get( 'Version' ), 'all' );

		wp_enqueue_style( 'main', get_template_directory_uri() . '/assets/css/main.css', array(), $the_theme->get( 'Version' ), 'all' );
		
		wp_enqueue_style( 'responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), $the_theme->get( 'Version' ), 'all' );

        wp_enqueue_style( 'travelnest-theme', get_stylesheet_uri());
		

		// Scripts

		wp_enqueue_script( 'wow-min', get_template_directory_uri() . '/assets/js/wow.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
		
		
		wp_enqueue_script( 'jquery.magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
		
		wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
		
		wp_enqueue_script( 'popper', get_template_directory_uri() . '/assets/js/popper.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
		
		wp_enqueue_script( 'jquery-ui', get_template_directory_uri() . '/assets/js/jquery-ui.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
		
		wp_enqueue_script( 'typed', get_template_directory_uri() . '/assets/js/typed.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
		
		wp_enqueue_script( 'wow', get_template_directory_uri() . '/assets/js/wow.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );

		wp_enqueue_script( 'owl-carousel', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );

		wp_enqueue_script( 'jquery-ui', get_template_directory_uri() . '/assets/js/jquery-ui.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );

		wp_enqueue_script( 'travelnest-main', get_template_directory_uri() . '/assets/js/main.js', array(), $the_theme->get( 'Version' ), true );
		

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
} // endif function_exists( 'travelnest_scripts' ).

add_action( 'wp_enqueue_scripts', 'travelnest_enqueue_scripts' );
