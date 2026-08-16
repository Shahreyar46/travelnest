<?php
    get_header();
?>
<?php
    get_template_part( 'template-parts/breadcrumbs/breadcrumb-single' );
?>

<div class="blog-details-wrapper pt-90">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'loop-templates/content', 'single' );

                    endwhile; // End of the loop.
                ?>
                <?php 
                    // If comments are open or we have at least one comment, load up the comment template.
                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                ?>
            </div>
            <?php echo get_sidebar(); ?>
        </div>
        
    </div>
</div>
<?php
get_footer();