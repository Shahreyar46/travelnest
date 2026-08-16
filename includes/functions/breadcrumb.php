<?php
if ( function_exists( 'bcn_display' ) ) {
	function travelnest_breadcrumb_title_swapper( $title, $type, $id ) {
		if ( in_array( 'home', $type ) ) {
			$title = esc_html__( 'Home', 'travelnest' );
		}
		return $title;
	}
	add_filter( 'bcn_breadcrumb_title', 'travelnest_breadcrumb_title_swapper', 3, 10 );
}