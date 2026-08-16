<?php

/**
 * Theme Options
 * @Packange TravelNest
 * @since 1.0.0
 */
if (!defined('ABSPATH')) {
	exit(); // exit if access directly
}
// Control core classes for avoid errors
if (class_exists('CSF')) {

	$allowed_html = wp_kses_allowed_html('post');
	$prefix       = 'travelnest';
	// Create options
	CSF::createOptions($prefix . '_theme_options', array(
		'menu_title'         => esc_html__('Theme Options', 'travelnest'),
		'menu_slug'  => 'csf-demo',
		'footer_credit'      => ' ',
		'menu_icon'          => 'dashicons-image-filter',
		'show_footer'        => false,
		'enqueue_webfont'    => false,
		'show_search'        => false,
		'show_reset_all'     => true,
		'show_reset_section' => false,
		'show_all_options'   => false,
		'theme'              => 'dark',
		'framework_title'    => 'TravelNest'
	));

	/*-------------------------------------------------------
		** General  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'title'  => esc_html__('General', 'travelnest'),
		'id'     => 'general_options',
		'icon'   => 'fa fa-wrench',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Preloader Options', 'travelnest') . '</h3>'
			),
			array(
				'id'      => 'preloader_enable',
				'title'   => esc_html__('Preloader', 'travelnest'),
				'type'    => 'switcher',
				'desc'    => wp_kses(__('you can set <mark>Yes / No</mark> to enable/disable preloader', 'travelnest'), $allowed_html),
				'default' => true,
			),
			array(
				'id'         => 'preloader_bg_color',
				'title'      => esc_html__('Color', 'travelnest'),
				'type'       => 'color',
				'default'    => '#ffffff',
				'desc'       => wp_kses(__('you can set <mark>overlay color</mark> for breadcrumb background image', 'travelnest'), $allowed_html),
				'dependency' => array('preloader_enable', '==', 'true')
			),
		)
	));


	/*-------------------------------------------------------
	   ** Header  Options
   --------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'    => 'header_options',
		'title' => esc_html__('Header Options', 'travelnest'),
		'icon'  => 'fa fa-rss'
	));
	CSF::createSection($prefix . '_theme_options', array(
		'parent' => 'header_options',
		'title'  => esc_html__('Top Bar Options', 'travelnest'),
		'id'     => 'theme_top_bar_options',
		'icon'   => 'fa fa-id-card-o',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Top Bar Options', 'travelnest') . '</h3>'
			),

			array(
				'id'      => 'top_bar_phone_number_text',
				'title'   => esc_html__('Top Bar Phone Number', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>phone number</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('+1 763-227-5032', 'travelnest'),
			),
			array(
				'id'      => 'top_bar_email_address',
				'title'   => esc_html__('Top Bar Email Address', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>email address</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('info@example.com', 'travelnest'),
			),
			array(
				'id'      => 'top_bar_social_facebook',
				'title'   => esc_html__('Facebook', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>facebbok icon</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('#', 'travelnest'),
			),
			array(
				'id'      => 'top_bar_social_twitter',
				'title'   => esc_html__('Twitter', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>twitter icon</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('#', 'travelnest'),
			),
			array(
				'id'      => 'top_bar_social_instagram',
				'title'   => esc_html__('Instagram', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>instagram icon</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('#', 'travelnest'),
			),
			array(
				'id'      => 'top_bar_social_youtube',
				'title'   => esc_html__('Youtube', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>youtube icon</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('#', 'travelnest'),
			),
			array(
				'id'      => 'top_bar_social_whatsapp',
				'title'   => esc_html__('Whatsapp', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>whatsapp icon</mark> for top bar area', 'travelnest'), $allowed_html),
				'default' => esc_html__('#', 'travelnest'),
			),

		)
	));
	CSF::createSection($prefix . '_theme_options', array(
		'parent' => 'header_options',
		'title'  => esc_html__('Header Options', 'travelnest'),
		'id'     => 'theme_header_options',
		'icon'   => 'fa fa-id-card-o',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Header Options', 'travelnest') . '</h3>'
			),
			array(
				'id'      => 'header_search_icon',
				'title'   => esc_html__('Search', 'travelnest'),
				'type'    => 'switcher',
				'desc'    => wp_kses(__('you can set <mark>Yes / No</mark> to show/hide Search Icon', 'travelnest'), $allowed_html),
				'default' => true,
			),
			array(
				'id'      => 'header_logo',
				'type'    => 'media',
				'title'   => esc_html__('Logo', 'travelnest'),
				'library' => 'image',
				'desc'    => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'travelnest'), $allowed_html),
			),
			array(
				'id'      => 'header_menu_typography',
				'type'    => 'typography',
				'title'   => 'Header Menu Typography',
				'default' => array(
					'color'       => '#262339',
					'font-family' => 'Work Sans',
					'font-size'   => '16',
					'line-height' => '24',
					'font-style' => '500',
					'unit'        => 'px',
					'type'        => 'google',
				),
			),
			array(
				'id'      => 'header_menu_padding',
				'title'   => esc_html__('Menu Padding', 'travelnest'),
				'type'    => 'slider',
				'desc'    => wp_kses(__('you can set <mark>Menu Padding Top Bottom</mark> for page content area.', 'travelnest'), $allowed_html),
				'min'     => 0,
				'max'     => 500,
				'step'    => 1,
				'unit'    => 'px',
				'default' => 20,
			),
		)
	));




	/* Breadcrumb */
	CSF::createSection($prefix . '_theme_options', array(
		'title'  => esc_html__('Breadcrumb', 'travelnest'),
		'id'     => 'breadcrumb_options',
		'icon'   => 'fa fa-ellipsis-h',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Breadcrumb Options', 'travelnest') . '</h3>'
			),
			array(
				'id'      => 'breadcrumb_enable',
				'title'   => esc_html__('Breadcrumb', 'travelnest'),
				'type'    => 'switcher',
				'desc'    => wp_kses(__('you can set <mark>Yes / No</mark> to show/hide breadcrumb', 'travelnest'), $allowed_html),
				'default' => true,
			),
			array(
				'id'               => 'breadcrumb_bg',
				'title'            => esc_html__('Background Image', 'travelnest'),
				'type'             => 'background',
				'desc'             => wp_kses(__('you can set <mark>background</mark> for breadcrumb', 'travelnest'), $allowed_html),
				'default'          => array(
					'background-size'     => 'cover',
					'background-position' => 'center bottom',
					'background-repeat'   => 'no-repeat',
				),
				'background_color' => false,
				'dependency'       => array('breadcrumb_enable', '==', 'true')
			),
			array(
				'id'      => 'breadcrumb_typography',
				'type'    => 'typography',
				'title'   => 'Typography',
				'default' => array(
					'color'       => '#FFFFFF',
					'font-family' => 'Quicksand',
					'font-size'   => '40',
					'line-height' => '50',
					'font-style' => '700',
					'unit'        => 'px',
					'type'        => 'google',
				),
			),
		)
	));

	/*-------------------------------------------------------
		  ** Blog  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'    => 'blog_settings',
		'title' => esc_html__('Blog Settings', 'travelnest'),
		'icon'  => 'fa fa-rss'
	));
	CSF::createSection($prefix . '_theme_options', array(
		'parent' => 'blog_settings',
		'id'     => 'blog_post_options',
		'title'  => esc_html__('Blog Post', 'travelnest'),
		'icon'   => 'fa fa-list-ul',
		'fields' => array(
			array(
				'id'         => 'blog_layout_options',
				'title'      => esc_html__('Blog Layout', 'travelnest'),
				'type'       => 'image_select',
				'options'    => array(
					'default'  => TRAVELNEST_THEME_SETTINGS_IMAGES . '/blog/grid.png',
					'layout-01' => TRAVELNEST_THEME_SETTINGS_IMAGES . '/blog/grid_side.jpg',
					'layout-02' => TRAVELNEST_THEME_SETTINGS_IMAGES . '/blog/standard.png',
				),
				'default'    => 'layout-02',
				'desc'       => wp_kses(__('you can set <mark>blog layout design</mark> from blog page', 'travelnest'), $allowed_html),
			),
			array(
				'id'      => 'blog_title_typography',
				'type'    => 'typography',
				'title'   => 'Blog Title',
				'default' => array(
					'color'       => '#262339',
					'font-family' => 'Quicksand',
					'font-size'   => '23',
					'line-height' => '30',
					'font-style' => '700',
					'unit'        => 'px',
					'type'        => 'google',
				),
			),
			array(
				'id'      => 'blog_description_typography',
				'type'    => 'typography',
				'title'   => 'Blog Description',
				'default' => array(
					'color'       => '#737679',
					'font-family' => 'Work Sans',
					'font-size'   => '16',
					'line-height' => '27',
					'font-style' => '400',
					'unit'        => 'px',
					'type'        => 'google',
				),
			),
		),

	));
	CSF::createSection($prefix . '_theme_options', array(
		'parent' => 'blog_settings',
		'id'     => 'blog_single_post_options',
		'title'  => esc_html__('Single Post', 'travelnest'),
		'icon'   => 'fa fa-list-alt',
		//'fields' => TRAVELNEST_Group_Fields::post_meta( 'blog_single_post', esc_html__( 'Blog Single Page', 'travelnest' ) )
	));


	/*-------------------------------------------------------
		   ** Newsletter  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'     => 'newsletter_options',
		'title'  => esc_html__('Newsletter', 'travelnest'),
		'icon'   => 'fa fa-list-ul',
		'fields' => array(
			array(
				'id'      => 'newsletter_enable',
				'title'   => esc_html__('Newsletter', 'travelnest'),
				'type'    => 'switcher',
				'desc'    => wp_kses(__('you can set <mark>Yes / No</mark> to show/hide newsletter', 'travelnest'), $allowed_html),
				'default' => true,

			),
			array(
				'id'      => 'newsletter_text',
				'title'   => esc_html__('Text', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>Title</mark> for footer newsletter area', 'travelnest'), $allowed_html),
				'default' => esc_html__('Subscribe To Our Newsletter For Latest Update', 'travelnest'),
				'dependency'       => array('newsletter_enable', '==', 'true')
			),
			array(
				'id'      => 'newsletter_shortcode',
				'title'   => esc_html__('Shortcode', 'travelnest'),
				'type'    => 'text',
				'desc'    => wp_kses(__('you can set <mark>Shortcode</mark> for footer newsletter area', 'travelnest'), $allowed_html),
				'default' => "[mc4wp_form id='119']",
				'dependency'       => array('newsletter_enable', '==', 'true')
			),
			array(
				'id'      => 'newsletter_typography',
				'type'    => 'typography',
				'title'   => 'Typography',
				'default' => array(
					'color'       => '#FFFFFF',
					'font-family' => 'Quicksand',
					'font-size'   => '42',
					'line-height' => '54',
					'font-style' => '700',
					'unit'        => 'px',
					'type'        => 'google',
				),
			),
		),

	));


	/*-------------------------------------------------------
		   ** 404 page options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'     => '404_page',
		'title'  => esc_html__('404 Page', 'travelnest'),
		'icon'   => 'fa fa-exclamation-triangle',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('404 Page Options', 'travelnest') . '</h3>',
			),

			array(
				'id'         => '404_title',
				'title'      => esc_html__('Title', 'travelnest'),
				'type'       => 'text',
				'info'       => wp_kses(__('you can change <mark>title</mark> of 404 page', 'travelnest'), $allowed_html),
				'default'	 => esc_html__('Oops!', 'travelnest')
			),
			array(
				'id'      => '404_image',
				'type'    => 'media',
				'title'   => esc_html__('Image', 'travelnest'),
				'library' => 'image',
			),
			array(
				'id'         => '404_subtitle',
				'title'      => esc_html__('Sub Title', 'travelnest'),
				'type'       => 'text',
				'info'       => wp_kses(__('you can change <mark>sub title</mark> of 404 page', 'travelnest'), $allowed_html),
				'default'	 => esc_html__('That Page Is Not Found.', 'travelnest')
			),
			array(
				'id'         => '404_button_text',
				'title'      => esc_html__('Button Text', 'travelnest'),
				'type'       => 'text',
				'info'       => wp_kses(__('you can change <mark>button text</mark> of 404 page', 'travelnest'), $allowed_html),
				'default'	 => esc_html__('Go To Home', 'travelnest')
			),

		)
	));

	/*-------------------------------------------------------
		   ** Color  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'     => 'color_options',
		'title'  => esc_html__('Color Options', 'travelnest'),
		'icon'   => 'fa fa-design',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Color Options', 'travelnest') . '</h3>',
			),

			array(
				'id'      => 'primary_color',
				'type'    => 'color',
				'title'      => esc_html__('Primary Color', 'travelnest'),
				'default' => '#ff7f47'
			),
			array(
				'id'      => 'secondary_color',
				'type'    => 'color',
				'title'      => esc_html__('Secondary Color', 'travelnest'),
				'default' => '#304f47'
			),
		)
	));

	/*-------------------------------------------------------
		   ** Typography  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'     => 'typography',
		'title'  => esc_html__('Typography', 'travelnest'),
		'icon'   => 'fa fa-text-width',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Body Font Options', 'travelnest') . '</h3>',
			),
			array(
				'type'           => 'typography',
				'title'          => esc_html__('Typography', 'travelnest'),
				'id'             => '_body_font',
				'default'        => array(
					'font-family' => 'Poppins',
					'font-size'   => '16',
					//					'line-height' => '1.3',
					'unit'        => '%',
					'type'        => 'google',
				),
				'color'          => false,
				'subset'         => false,
				'text_align'     => false,
				'text_transform' => false,
				'letter_spacing' => false,
				'line_height'    => false,
				'desc'           => wp_kses(__('you can set <mark>font</mark> for all html tags (if not use different heading font)', 'travelnest'), $allowed_html),
			),
			array(
				'id'       => 'body_font_variant',
				'type'     => 'select',
				'title'    => esc_html__('Load Font Variant', 'travelnest'),
				'multiple' => true,
				'chosen'   => true,
				'options'  => array(
					'300' => esc_html__('Light 300', 'travelnest'),
					'400' => esc_html__('Regular 400', 'travelnest'),
					'500' => esc_html__('Medium 500', 'travelnest'),
					'600' => esc_html__('Semi Bold 600', 'travelnest'),
					'700' => esc_html__('Bold 700', 'travelnest'),
					'800' => esc_html__('Extra Bold 800', 'travelnest'),
				),
				'default'  => array('400', '700')
			),
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Heading Font Options', 'travelnest') . '</h3>',
			),
			array(
				'type'    => 'switcher',
				'id'      => 'heading_font_enable',
				'title'   => esc_html__('Heading Font', 'travelnest'),
				'desc'    => wp_kses(__('you can set <mark>yes</mark> to select different heading font', 'travelnest'), $allowed_html),
				'default' => false
			),
			array(
				'type'           => 'typography',
				'title'          => esc_html__('Typography', 'travelnest'),
				'id'             => 'heading_font',
				'default'        => array(
					'font-family' => 'Poppins',
					'type'        => 'google',
				),
				'color'          => false,
				'subset'         => false,
				'text_align'     => false,
				'text_transform' => false,
				'letter_spacing' => false,
				'font_size'      => false,
				'line_height'    => false,
				'desc'           => wp_kses(__('you can set <mark>font</mark> for  for heading tag .eg: h1,h2mh3,h4,h5,h6', 'travelnest'), $allowed_html),
				'dependency'     => array('heading_font_enable', '==', 'true')
			),
			array(
				'id'         => 'heading_font_variant',
				'type'       => 'select',
				'title'      => esc_html__('Load Font Variant', 'travelnest'),
				'multiple'   => true,
				'chosen'     => true,
				'options'    => array(
					'300' => esc_html__('Light 300', 'travelnest'),
					'400' => esc_html__('Regular 400', 'travelnest'),
					'500' => esc_html__('Medium 500', 'travelnest'),
					'600' => esc_html__('Semi Bold 600', 'travelnest'),
					'700' => esc_html__('Bold 700', 'travelnest'),
					'800' => esc_html__('Extra Bold 800', 'travelnest'),
				),
				'default'    => array('400', '500', '600', '700', '800'),
				'dependency' => array('heading_font_enable', '==', 'true')
			),
		)
	));
	/*-------------------------------------------------------
		   ** Footer  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'title'  => esc_html__('Footer', 'travelnest'),
		'id'     => 'footer_options',
		'icon'   => 'fa fa-copyright',
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Footer Options', 'travelnest') . '</h3>'
			),
			array(
				'id'      => 'footer_background_color',
				'type'    => 'color',
				'title'   => 'Background Color',
				'default' => '#262339'
			),
			array(
				'type'    => 'subheading',
				'content' => '<h3>' . esc_html__('Copyright Area Options', 'travelnest') . '</h3>'
			),
			array(
				'id'      => 'copyright_area_spacing',
				'title'   => esc_html__('Copyright Area Spacing', 'travelnest'),
				'type'    => 'switcher',
				'desc'    => wp_kses(__('you can set <mark>Yes / No</mark> to set copyright area spacing', 'travelnest'), $allowed_html),
				'default' => true,
			),
			array(
				'id'    => 'copyright_text',
				'title' => esc_html__('Copyright Area Text', 'travelnest'),
				'type'  => 'textarea',
				'default' => wp_kses(__('Copyright 2026 <a href="#">TravelNest</a> | Design By <a rel="nofollow" href="#">Shahreyar Shimul</a>', 'travelnest'), $allowed_html),
				'desc'  => wp_kses(__('use  <mark>{copy}</mark> for copyright symbol, use <mark>{year}</mark> for current year, ', 'travelnest'), $allowed_html)
			),
			array(
				'id'         => 'copyright_area_top_bottom_spacing',
				'title'      => esc_html__('Copyright Area Top/bottom Spacing', 'travelnest'),
				'type'       => 'slider',
				'desc'       => wp_kses(__('you can set <mark>padding</mark> for copyright area top/bottom', 'travelnest'), $allowed_html),
				'min'        => 0,
				'max'        => 500,
				'step'       => 1,
				'unit'       => 'px',
				'default'    => 30,
				'dependency' => array('copyright_area_spacing', '==', 'true')
			),
		)
	));





	/*-------------------------------------------------------
		   ** Backup  Options
	--------------------------------------------------------*/
	CSF::createSection($prefix . '_theme_options', array(
		'id'     => 'backup',
		'title'  => esc_html__('Import / Export', 'travelnest'),
		'icon'   => 'fa fa-upload',
		'fields' => array(
			array(
				'type'    => 'notice',
				'style'   => 'warning',
				'content' => esc_html__('You can save your current options. Download a Backup and Import.', 'travelnest'),
			),
			array(
				'type'  => 'backup',
				'title' => esc_html__('Backup & Import', 'travelnest')
			)
		)
	));
}
