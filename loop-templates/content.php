<div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="blog-card">
            <figure class="blog-img">
            <?php if ( has_post_thumbnail() ) { ?>
                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?> </a>
            <?php }?>  
                <span><?php
                foreach((get_the_category()) as $category) 
                {
                    echo wp_kses_post($category->cat_name . ' '); 
                }
                ?></span>
            </figure>
            <div class="blog-footer">
                <div class="card-details d-flex justify-content-between">
                    <a href="<?php echo get_day_link( get_post_time( 'Y' ), get_post_time( 'm' ), get_post_time( 'j' ) ); ?>"><i class="flaticon-calendar "></i> <?php echo get_the_date(); ?></a>
                    <a href="<?php echo esc_url( get_comments_link() ); ?>"><i class="flaticon-comment-white-oval-bubble "></i> <?php echo wp_kses_post('('.get_comments_number().')'.' '. 'Comment' ); ?></a>
                </div>
                <a href="<?php the_permalink(); ?>">
                    <h5 class="card-title"><?php echo wp_trim_words( get_the_title(), 15, '...' ); ?></h5>
                </a>
                <a href="<?php the_permalink(); ?>" class="btn btn-link card-btn"><?php echo esc_html__( 'Read More ', 'travelnest' ) ?><i class="bi bi-chevron-double-right"></i></i></a>
            </div>
        </div>
        <?php
            wp_link_pages(
                array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'travelnest' ),
                    'after'  => '</div>',
                )
            );
        ?>
    </article><!-- #post-<?php the_ID(); ?> -->
</div>

