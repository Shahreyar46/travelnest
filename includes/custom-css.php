<?php

function travelnestCustomStyling() {
	$custom_style    = '';
    $travelnest_theme_options = get_option( 'travelnest_theme_options' );
    if ( ! is_array( $travelnest_theme_options ) ) {
        $travelnest_theme_options = array();
    }

    $typography_defaults = array(
        'font-style'  => '',
        'font-size'   => '',
        'unit'        => '',
        'line-height' => '',
        'color'       => '',
        'font-family' => '',
        'font-weight' => '',
    );

    /**** Breadcrumb Color ****/
    $breadcrumb_bg_img = isset( $travelnest_theme_options['breadcrumb_bg'] ) ? $travelnest_theme_options['breadcrumb_bg'] : array();
    $breadcrumb_enable = isset( $travelnest_theme_options['breadcrumb_enable'] ) ? $travelnest_theme_options['breadcrumb_enable'] : '';
    $breadcrumb_typography = wp_parse_args( isset( $travelnest_theme_options['breadcrumb_typography'] ) ? $travelnest_theme_options['breadcrumb_typography'] : array(), $typography_defaults );
    /**** Header Menu Typography ****/
    $header_menu_typography = wp_parse_args( isset( $travelnest_theme_options['header_menu_typography'] ) ? $travelnest_theme_options['header_menu_typography'] : array(), $typography_defaults );
    /**** Newsletter ****/
    $newsletter_enable = isset( $travelnest_theme_options['newsletter_enable'] ) ? $travelnest_theme_options['newsletter_enable'] : '';
    $newsletter_typography = wp_parse_args( isset( $travelnest_theme_options['newsletter_typography'] ) ? $travelnest_theme_options['newsletter_typography'] : array(), $typography_defaults );

    // COlor
    $primary_color = isset( $travelnest_theme_options['primary_color'] ) ? $travelnest_theme_options['primary_color'] : '';
    $secondary_color = isset( $travelnest_theme_options['secondary_color'] ) ? $travelnest_theme_options['secondary_color'] : '';

    /**** Footer ****/
    $copyright_area_spacing = isset( $travelnest_theme_options['copyright_area_spacing'] ) ? $travelnest_theme_options['copyright_area_spacing'] : '';

    $travelnest_theme_options['blog_description_typography'] = wp_parse_args( isset( $travelnest_theme_options['blog_description_typography'] ) ? $travelnest_theme_options['blog_description_typography'] : array(), $typography_defaults );
    $travelnest_theme_options['blog_title_typography'] = wp_parse_args( isset( $travelnest_theme_options['blog_title_typography'] ) ? $travelnest_theme_options['blog_title_typography'] : array(), $typography_defaults );
   


    
    if(!empty( $breadcrumb_bg_img ) && $breadcrumb_enable == 1){
        if(!empty($breadcrumb_bg_img['background-image']['url'])){
            $custom_style .= '.breadcrumb-area {
                background: linear-gradient(rgba(0, 0, 0, 0.65) 100%, rgba(0, 0, 0, 0.65) 100%), url('.$breadcrumb_bg_img['background-image']['url'].') !important;
                background-size: '.$breadcrumb_bg_img['background-size'].' !important;
                background-repeat: '.$breadcrumb_bg_img['background-repeat'].' !important;
                background-position: '.$breadcrumb_bg_img['background-position'].' !important;
                background-attachment: '.$breadcrumb_bg_img['background-attachment'].' !important;
            }';
        }
      
        $custom_style .= '.breadcrumb-area .breadcrumb-wrap h2{
            font-weight: '.$breadcrumb_typography['font-style'].' !important;
            font-size: '.$breadcrumb_typography['font-size'].$breadcrumb_typography['unit'].' !important;
            line-height: '.$breadcrumb_typography['line-height'].'px !important;
            color: '.$breadcrumb_typography['color'].' !important;
            font-family: "'.$breadcrumb_typography['font-family'].'", sans-serif !important;
        }';
    }
   
    $custom_style .= 'header .header-area .main-nav .main-nav-wrapper ul li a{
        color: '.$header_menu_typography['color'].' !important;
        font-size: '.$header_menu_typography['font-size'].$header_menu_typography['unit'].' !important;
        font-weight: '.$header_menu_typography['font-weight'].' !important;
        line-height: '.$header_menu_typography['line-height'].'px !important;
        font-family: "'.$header_menu_typography['font-family'].'", sans-serif !important;
    }';
    $custom_style .= 'header .header-area .main-nav .main-nav-wrapper > ul > li > a{
        padding: '.( $travelnest_theme_options['header_menu_padding'] ?? '' ).'px 0 !important;
    }';  
    
    if($newsletter_enable == 1){
        $custom_style .= '.newsletter-area .newsletter-wrapper h2{
            color: '.$newsletter_typography['color'].' !important;
            font-size: '.$newsletter_typography['font-size'].$newsletter_typography['unit'].' !important;
            font-weight: '.$newsletter_typography['font-weight'].' !important;
            line-height: '.$newsletter_typography['line-height'].'px !important;
            font-family: "'.$newsletter_typography['font-family'].'", sans-serif !important;
        }';
    }
    if($copyright_area_spacing == 1){
        $custom_style .= '.footer-area .copyrigth-area{
            padding: '.( $travelnest_theme_options['copyright_area_top_bottom_spacing'] ?? '' ).'px 0 !important;
        }';
    }
    $custom_style .= '.footer-area{background: '.( $travelnest_theme_options['footer_background_color'] ?? '' ).' !important}';
    
    $custom_style .= '.blog-details p{
        color: '.$travelnest_theme_options['blog_description_typography']['color'].' !important;
        font-size: '.$travelnest_theme_options['blog_description_typography']['font-size'].$travelnest_theme_options['blog_description_typography']['unit'].' !important;
        font-weight: '.$travelnest_theme_options['blog_description_typography']['font-weight'].' !important;
        line-height: '.$travelnest_theme_options['blog_description_typography']['line-height'].'px !important;
        font-family: "'.$travelnest_theme_options['blog_description_typography']['font-family'].'", sans-serif !important;
    }';
    $custom_style .= '.blog-details .blog-title-xl h3, .blog-card-xl .blog-details a.blog-title, .blog-card .blog-details a.blog-title{
        color: '.$travelnest_theme_options['blog_title_typography']['color'].' !important;
        font-size: '.$travelnest_theme_options['blog_title_typography']['font-size'].$travelnest_theme_options['blog_description_typography']['unit'].' !important;
        font-weight: '.$travelnest_theme_options['blog_title_typography']['font-weight'].' !important;
        line-height: '.$travelnest_theme_options['blog_title_typography']['line-height'].'px !important;
        font-family: "'.$travelnest_theme_options['blog_title_typography']['font-family'].'", sans-serif !important;
    }';

    $custom_style .= '.topbar-area{background:'.$secondary_color.' !important}';
    $custom_style .= '.topbar-area .topbar-social ul li a{color:'.$primary_color.' !important}';
    $custom_style .= 'header .header-area .main-nav .navbar-icons .searchbar-open i, header .header-area .main-nav .navbar-icons .user-dropdown-icon i, header .header-area .main-nav .navbar-icons-2 .searchbar-open i, header .header-area .main-nav .navbar-icons-2 .user-dropdown-icon i{color:'.$primary_color.' !important}';
    $custom_style .= '.main-banner .slider-item .slider-content h5{color:'.$primary_color.' !important}';
    $custom_style .= '.guide-card .guide-info ul.guide-links li a:hover{background:'.$primary_color.' !important}';
    $custom_style .= '.package-card .package-details .package-info h5 span{color:'.$primary_color.' !important}';
    $custom_style .= '.main-searchbar .searchbar-icon{background:'.$secondary_color.' !important}';
    $custom_style .= '.achievement-card{background:'.$secondary_color.' !important}';
    $custom_style .= 'a.btn-common{background:'.$secondary_color.' !important}';
    $custom_style .= '.blog-card .blog-details .blog-info a.blog-writer i, .blog-card .blog-details .blog-info a.blog-comment i{color:'.$primary_color.' !important}';
    $custom_style .= 'a.btn-common::before{background:'.$primary_color.' !important}';
    $custom_style .= 'a.btn-second{background:'.$primary_color.' !important}';
    $custom_style .= 'a.btn-common-sm{background:'.$secondary_color.' !important}';
    $custom_style .= 'a.btn-common-sm::before{background:'.$primary_color.' !important}';
    $custom_style .= 'header .header-area .main-nav .main-nav-wrapper ul li a:hover{color:'.$primary_color.' !important}';
    $custom_style .= '.package-card .package-details h3 a{color:'.$primary_color.' !important}';
    $custom_style .= '.owl-dots button.active.owl-dot{background:'.$primary_color.' !important}';
    $custom_style .= '.owl-dots button.owl-dot{background:'.$secondary_color.' !important}';
    $custom_style .= '.section-head h5{color:'.$primary_color.' !important}';
    $custom_style .= 'input[type=submit]{background:'.$primary_color.' !important}';
    $custom_style .= '.blog-card .blog-img .blog-date i{color:'.$primary_color.' !important}';
    $custom_style .= '.blog-card .blog-img .blog-date{background:'.$secondary_color.' !important}';
    $custom_style .= '.package-details .package-tab .nav-pills button.nav-link.active{background:'.$primary_color.' !important}';
    $custom_style .= '.package-details .package-tab .nav-pills button.nav-link{border-color:'.$primary_color.' !important}';
    $custom_style .= 'li.package-card-sm .package-info h3 a{color:'.$primary_color.' !important}';
    $custom_style .= '.package-details .p-short-info .single-info i{color:'.$primary_color.' !important}';
    $custom_style .= '.package-d-sidebar .p-sidebar-organizer .p-ask-btn a{background:'.$secondary_color.' !important}';
    $custom_style .= '.newsletter-area .newsletter-wrapper{background:'.$secondary_color.' !important}';
    $custom_style .= '.blog-details .blog-img-xl .blog-date{background:'.$secondary_color.' !important}';
    $custom_style .= '.blog-details .blog-img-xl .blog-date i{color:'.$primary_color.' !important}';
    $custom_style .= '.blog-details ul.post-categories li a{border-color:'.$primary_color.' !important}';
    $custom_style .= '.blog-details .blog-title-xl .blog-info-xl a i{color:'.$primary_color.' !important}';
    $custom_style .= '.blog-card-xl .blog-img .blog-date{background:'.$secondary_color.' !important}';
    $custom_style .= '.blog-card-xl .blog-img .blog-date i{color:'.$primary_color.' !important}';
    $custom_style .= '.blog-card-xl .blog-details .blog-info a.blog-writer i, .blog-card-xl .blog-details .blog-info a.blog-comment i{color:'.$primary_color.' !important}';
    $custom_style .= '.breadcrumb-area .breadcrumb-wrap .breadcrumb-links ul li span.post.post-post.current-item{color:'.$primary_color.' !important}';
    $custom_style .= '.footer-area .footer-links .contact-box span i{color:'.$primary_color.' !important}';
    $custom_style .= '.footer-area .footer-social-icons ul li a{color:'.$primary_color.' !important}';
    $custom_style .= '.footer-area .copyrigth-area p a{color:'.$primary_color.' !important}';
    $custom_style .= '.package-details .package-tab .p-tab-content .tab-content-2 ul.p-timeline li .timeline-index .index-circle{background:'.$primary_color.' !important}';
    $custom_style .= '.package-details .package-tab .p-tab-content .tab-content-2 ul.p-timeline li .timeline-content strong{color:'.$primary_color.' !important}';



    wp_register_style( 'travelnest-stylesheet', false );
    wp_enqueue_style( 'travelnest-stylesheet', false );
    wp_add_inline_style( 'travelnest-stylesheet', $custom_style, true );
}


add_action( 'wp_enqueue_scripts', 'travelnestCustomStyling' );