<?php
/*
 * Theme Metabox Options
 * @package TravelNest
 * @since 1.0.0
 * */

if ( !defined('ABSPATH') ){
	exit(); // exit if access directly
}

if ( class_exists('CSF') ){

	$prefix = 'travelnest';

	/*-------------------------------------
		TravelNest Package Options
	-------------------------------------*/
	CSF::createMetabox($prefix.'_travelnest_package_info_options',array(
		'title' => esc_html__('Package Info','travelnest'),
		'post_type' => array('travelnest-package'),
	));
	CSF::createSection($prefix.'_travelnest_package_info_options',array(
		'fields' => array(
			array(
				'id' => 'tp_price',
				'type' => 'text',
				'title' => esc_html__('Price','travelnest'),
			),
			array(
				'id' => 'tp_promotion_price',
				'type' => 'text',
				'title' => esc_html__('Promotion Price','travelnest'),
			),
			array(
				'id' => 'tp_price_type',
				'type' => 'text',
				'title' => esc_html__('Price Type','travelnest'),
			),
			array(
				'id' => 'tp_duration',
				'type' => 'text',
				'title' => esc_html__('Duration','travelnest'),
			),
			array(
				'id'     => 'opt-tour-availability',
				'type'   => 'fieldset',
				'title'  => 'Tour Availability ',
				'fields' => array(
					array(
						'id' => 'tp_tour_availability_start',
						'type' => 'date',
						'title' => esc_html__('Start Date','travelnest'),
						'settings' => array(
							'dateFormat' => 'dd/mm/yy'
						)
					),
					array(
						'id' => 'tp_tour_availability_end',
						'type' => 'date',
						'title' => esc_html__('End Date','travelnest'),
						'settings' => array(
							'dateFormat' => 'dd/mm/yy'
						)
					)
				),
			),
			array(
				'id'          => 'travel_type',
				'type'        => 'select',
				'title'       => 'Package Type',
				//'chosen'      => false,
				'placeholder' => 'Select an option',
				'options'     => array(
				  'city_tour'  => 'City Tour',
				  'vacation_tour'  => 'Vacation Tour',
				  'couple_tour'  => 'Couple Tour',
				  'adventure_tour'  => 'Adventure Tour',
				  'group_tour'  => 'Group Tour',
				),
				'default'     => 'city_tour'
			),
			array(
				'id' => 'tp_group_size',
				'type' => 'text',
				'title' => esc_html__('Group Size','travelnest'),
			),
			array(
				'id' => 'tp_languages',
				'type' => 'text',
				'title' => esc_html__('Languages','travelnest'),
			),
			
		)
	));

	// Information Section
	CSF::createMetabox($prefix.'_information_options',array(
		'title' => esc_html__('Information','travelnest'),
		'post_type' => array('travelnest-package'),
	));
	CSF::createSection($prefix.'_information_options',array(
		'fields' => array(
			array(
				'id'    => 'tp_information_description',
				'type'  => 'wp_editor',
				'title' => esc_html__( 'Description','travelnest' ),
			),
		)
	));


	// Travel Plan
	CSF::createMetabox($prefix.'_travel_plan_options',array(
		'title' => esc_html__('Travel Plan','travelnest'),
		'post_type' => array('travelnest-package'),
	));
	CSF::createSection($prefix.'_travel_plan_options',array(
		'fields' => array(
			array(
				'id'    => 'tp_travel_plan_overview',
				'type'  => 'wp_editor',
				'title' => esc_html__( 'Overview','travelnest' ),
			),
			array(
				'id'        => 'opt-travel-plan-repeater-2',
				'type'      => 'repeater',
				'title'     => 'Travel Plan List',
				'fields'    => array(
				  array(
					'id'    => 'travel_plan_title',
					'type'  => 'text',
					'title' => __( 'Title', 'travelnest' ),
				  ),
				  array(
					'id'    => 'travel_plan_time',
					'type'  => 'text',
					'title' => __( 'Time', 'travelnest' ),
				  ),
				  array(
					'id'    => 'travel_plan_description',
					'type'  => 'wp_editor',
					'title' => __( 'Description', 'travelnest' ),
				  ),
				),
				'default'   => array(
				  array(
					'travel_plan_title' => 'DAY 1 : Departure And Small Tour',
					'travel_plan_time' => '10.00 AM to 10.00 PM',
					'travel_plan_description' => 'Pellentesque accumsan magna in augue sagittis, non fringilla eros molestie. Sed feugiat mi nec ex vehicula, nec vestibulum orci semper. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec tristique commodo fringilla.',
				  )
				)
			),
		)
	));

	// Gallery Section
	CSF::createMetabox($prefix.'_gallery_options',array(
		'title' => esc_html__('Gallery','travelnest'),
		'post_type' => array('travelnest-package'),
	));
	CSF::createSection($prefix.'_gallery_options',array(
		'fields' => array(
			array(
				'id'          => 'tp_gallery',
				'type'        => 'gallery',
				'title'       => esc_html__( 'Gallery', 'travelnest' ),
				'add_title'   => esc_html__( 'Add Images', 'travelnest'),
				'edit_title'  => esc_html__( 'Edit Images', 'travelnest'),
				'clear_title' => esc_html__( 'Remove Images', 'travelnest' ),
			  ),
		)
	));

	// Booking Section
	CSF::createMetabox($prefix.'_booking_options',array(
		'title' => esc_html__('Booking Form','travelnest'),
		'post_type' => array('travelnest-package'),
		'context'   => 'side', 
	));
	CSF::createSection($prefix.'_booking_options',array(
		'fields' => array(
			array(
				'id'          => 'tp_booking_form_id',
				'type'        => 'select',
				//'title'       => 'Select with CPT (custom post type) posts',
				'placeholder' => 'Select a Contact Form',
				'chosen'      => false,
				'ajax'        => true,
				'options'     => 'posts',
				'query_args'  => array(
				  'post_type' => 'wpcf7_contact_form'
				)
			  ),
		)
	));


	// Feature Package Section
	CSF::createMetabox($prefix.'_feature_package_options',array(
		'title' => esc_html__('Feature Package','travelnest'),
		'post_type' => array('travelnest-package'),
		'context'   => 'side', 
	));
	CSF::createSection($prefix.'_feature_package_options',array(
		'fields' => array(
			array(
				'id'       => 'feature_package_switcher',
				'type'     => 'switcher',
				'title'    => 'Switcher with Yes/No',
				'default'    => false
			  ), 
		)
	));

	/*-------------------------------------
	  TravelNest Destination Image Upload Option
  	-------------------------------------*/
	CSF::createTaxonomyOptions( $prefix.'_destination_image_options', array(
		'taxonomy'  => 'travelnest-package-destination',
		'data_type' => 'serialize', // The type of the database save options. `serialize` or `unserialize`
	) );
	CSF::createSection( $prefix.'_destination_image_options', array(
		'fields' => array(		
			array(
				'id'      => 'destination_image',
				'type'    => 'media',
				'title'   => __('Destination Image','travelnest'),
				'library' => 'image',
			  ),	
		)
	) );



  

}//endif