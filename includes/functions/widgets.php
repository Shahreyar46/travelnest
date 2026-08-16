<?php

function travelnest_widgets_init() {
	register_sidebar( array(
        'name'          => __( 'Tour Package Single ', 'travelnest' ),
        'id'            => 'tour_package_single',
        'before_widget' => '<div id="%1$s" class="p-sidebar-cards mt-40 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
 
    register_sidebar( array(
        'name'          => __( 'Tour Package List', 'travelnest' ),
        'id'            => 'tour_package_list',
        'before_widget' => '<div id="%1$s" class="p-sidebar-cards mt-40 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

	register_sidebar( array(
		'name'          => esc_html__( 'RIGHT SIDEBAR', 'travelnest' ),
		'id'            => 'right_sidebar',
		'description'   => esc_html__( 'Blog index page', 'travelnest' ),
		'before_widget' => '<div class="sidebar-widget-area">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title" >',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Single Page', 'travelnest' ),
		'id'            => 'single_page_sidebar',
		'description'   => esc_html__( 'Blog single page sidebar', 'travelnest' ),
		'before_widget' => '  <div class="sidebar-widget-area">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer 1', 'travelnest' ),
		'id'            => 'footer_1',
		'before_widget' => ' <div class="widget-area">',
		'after_widget'  => '</div>',
		'before_title'  => '',
		'after_title'   => '',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer 2', 'travelnest' ),
		'id'            => 'footer_2',
		'before_widget' => '<div class="widget-area">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer 3', 'travelnest' ),
		'id'            => 'footer_3',
		'before_widget' => '<div class="widget-area-3">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer 4', 'travelnest' ),
		'id'            => 'footer_4',
		'before_widget' => '<div class="widget-area-4">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

}

add_action( 'widgets_init', 'travelnest_widgets_init' );