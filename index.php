<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package travelnest
 */

get_header(); ?>
<?php
	if ( ! is_front_page() ) {
		get_template_part( 'template-parts/breadcrumbs/breadcrumb-noTitle' ); 
	}
?>
<?php
$travelnest_theme_options = get_option( 'travelnest_theme_options' );
if ( have_posts() ) :
	$blog_layout = $travelnest_theme_options['blog_layout_options'];
	if ( ! empty( $travelnest_theme_options['blog_layout_options'] ) ) :
		if ( $blog_layout == 'default' ) :
			get_template_part( 'template-parts/blog/blog-grid' );
		elseif ( $blog_layout == 'layout-01' ) :
		get_template_part( 'template-parts/blog/blog-grid-sidebar' );
		elseif ( $blog_layout == 'layout-02' ) :
			get_template_part( 'template-parts/blog/blog-standard' );
		endif;
	 else :
		get_template_part( 'template-parts/blog/blog-standard' );
	 endif;
endif;
?>
<?php
get_footer();
