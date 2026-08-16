<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package travelnest
 */

get_header();
?>
<?php
if ( ! is_front_page() ) {
    get_template_part( 'template-parts/breadcrumbs/breadcrumb-page' );
}
?>
<div class="page-wrapper">
    <!-- <div class="container"> -->
        <?php
            while ( have_posts() ) :
                the_post();
                get_template_part( 'loop-templates/content', 'page' );
            endwhile;
        ?>
    <!-- </div>     -->
</div>
<?php
get_footer();