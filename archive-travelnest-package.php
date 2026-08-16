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
    get_template_part( 'template-parts/breadcrumbs/breadcrumb-tour-archive' );
?>
<div class="tour-package-wrapper pt-90 pb-90">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <?php
                        if ( have_posts() ) :

                            /* Start the Loop */
                            while ( have_posts() ) :
                                the_post();

                                /*
                                * Include the Post-Type-specific template for the content.
                                * If you want to override this in a child theme, then include a file
                                * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                                */
                                get_template_part( 'loop-templates/content-archive-package', get_post_type() );

                            endwhile; 
                        else :
                            get_template_part( 'loop-templates/content', 'none' );

                        endif;
                    ?>
                    <div class="col-12 d-flex justify-content-center">
                        <?php get_template_part( 'template-parts/blog/pagination' ); ?>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php
get_footer();
