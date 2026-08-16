<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="blog-card-xl">
        <div class="blog-img">
            <?php if ( has_post_thumbnail() ) { ?>
                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid' ) ); ?> </a>
            <?php }?>
            <div class="blog-date">
                <a href="<?php echo get_day_link( get_post_time( 'Y' ), get_post_time( 'm' ), get_post_time( 'j' ) ); ?>"><i class="flaticon-calendar"></i> <?php echo get_the_date(); ?></a>
            </div>
        </div>
        <div class="blog-details">
            <div class="blog-info">
                <?php $author_url = get_author_posts_url( get_the_author_meta( "ID" ) );?>
                <a class="blog-writer" href="<?php echo esc_url( $author_url ) ?>"><i class="flaticon-user"></i><?php echo  get_the_author(); ?></a>
                <a class="blog-comment" href="<?php echo esc_url( get_comments_link() ); ?>"><i
                        class="flaticon-comment"></i><?php echo wp_kses_post('('.get_comments_number().')'.' '. __( 'Comment', 'travelnest' ) ); ?></a>
            </div>
            <a href="<?php echo get_the_permalink(); ?>" class="blog-title"><?php the_title(); ?></a>
            <p class="blog-discription">
                <?php the_excerpt();?>
            </p>
            <div class="blog-btn">
                <a href="<?php echo get_the_permalink(); ?>" class="btn-common-sm"><?php echo esc_html__( 'Read More', 'travelnest' ) ?></a>
            </div>
        </div>
    </div>
</div>