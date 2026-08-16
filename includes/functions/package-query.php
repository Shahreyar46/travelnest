<?php 
function add_query_vars_filter( $vars ) {
    // add custom query vars that will be public
    // https://codex.wordpress.org/WordPress_Query_Vars
    $vars[] .= 'destination';
	$vars[] .= 'tour_availability';
	$vars[] .= 'travel_type';
    return $vars;
}
add_filter( 'query_vars', 'add_query_vars_filter' );

/**
 * Override Tour Package Archive Query
 * https://codex.wordpress.org/Plugin_API/Action_Reference/pre_get_posts
 */
function travelnest_package_archive( $query ) {

    if ( empty( $query->query_vars['destination'] ) )
        return $query;

    if ( $query->is_archive('travelnest-package') && $query->is_main_query() && !is_admin() ) {

        $destination = get_query_var( 'destination', FALSE );
        $tour_availability = get_query_var( 'tour_availability', FALSE );
        $travel_type = get_query_var( 'travel_type', FALSE );
        if(!empty($tour_availability)){
            $ta_date = date_create($tour_availability);
            $tour_availability_date = date_format(   $ta_date, 'd/m/Y' );
        }
       
    
       
        $meta_query_array = array('relation' => 'AND');
        $tour_availability ? array_push($meta_query_array, array('key' => 'travelnest_travelnest_package_info_options', 'value' => $tour_availability_date, 'compare' => 'LIKE') ) : null ;
        $travel_type ? array_push($meta_query_array, array('key' => 'travelnest_travelnest_package_info_options', 'value' => $travel_type, 'compare' => 'LIKE') ) : null ;
       
        // final meta_query
        $query->set( 'meta_query', $meta_query_array );
      
       
        $tax_query_array = array('relation' => 'AND');
        $destination ? array_push($tax_query_array, array('taxonomy' => 'travelnest-package-destination', 'field' => 'term_id', 'terms' => $destination) ) : null ;
        
        // final tax_query
        $query->set( 'tax_query', $tax_query_array);
 
     
    }
}
add_action( 'pre_get_posts', 'travelnest_package_archive' );