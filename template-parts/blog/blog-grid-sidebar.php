<div class="blog-standard-wrapper pt-90">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-7">
                <div class="row">
                    <?php
                        if ( have_posts() ) :

                            /* Start the Loop */
                            while ( have_posts() ) :
                                echo '<div class="col-lg-6 col-md-6 col-sm-6">';
                                    the_post();

                                    /*
                                    * Include the Post-Type-specific template for the content.
                                    * If you want to override this in a child theme, then include a file
                                    * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                                    */
                                    get_template_part( 'loop-templates/content-grid', get_post_type() );
                                echo '</div>';
                            endwhile; 
                        else :
                            get_template_part( 'loop-templates/content', 'none' );
                        endif;
                    ?>
                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-center">
                        <?php get_template_part( 'template-parts/blog/pagination' ); ?>
                    </div>
                </div>
            </div>
            <?php echo get_sidebar(); ?>  
        </div>
    </div>
</div>


    