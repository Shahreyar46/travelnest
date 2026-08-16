<div class="blog-details">
    <div class="blog-title-xl">
        <h3><?php the_title(); ?></h3>
        <div class="blog-info-xl">
            <?php $author_url = get_author_posts_url( get_the_author_meta( "ID" ) );?>
            <a class="blog-writer" href="<?php echo esc_url( $author_url ) ?>"><i class="flaticon-user"></i><?php echo  get_the_author(); ?></a>
            <a class="blog-comment" href="<?php echo esc_url( get_comments_link() ); ?>"><i class="flaticon-comment"></i><?php echo wp_kses_post('('.get_comments_number().')'.' '. __( 'Comment', 'travelnest' ) ); ?></a>
        </div>
    </div>
    <div class="blog-img-xl">
        <?php if ( has_post_thumbnail() ) { ?>
            <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
            <div class="blog-date">
                <a href="<?php echo get_day_link( get_post_time( 'Y' ), get_post_time( 'm' ), get_post_time( 'j' ) ); ?>"><i class="flaticon-calendar"></i><?php echo get_the_date(); ?></a>
            </div>
        <?php }?> 
    </div>
    <div class="blog-texts mt-30">
        <?php the_content(); ?>
        <?php the_category( )?>
    </div>
    <div class="blog-bottom">
        <div class="blog-tags">
            <h5>tags:</h5>
            <?php echo get_the_tag_list(
                $before = '<ul><li>',
                $sep = '</li><li>',
                $after = '</li></ul>',
                ); 
            ?>
        </div>
        <div class="blog-social">
            <ul>
                <li>
                    <a href="http://www.instagram.com/share?url=<?php echo urlencode(get_permalink()); ?>"><i class="bx bxl-instagram"></i></a>
                    <a href="http://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()) ?>"><i class="bx bxl-facebook"></i></a>
                    <a href="http://www.twitter.com/share?url=<?php echo urlencode(get_permalink()); ?>"><i class="bx bxl-twitter"></i></a>
                    <a href="https://www.linkedin.com/cws/share?url=<?php echo urlencode(get_permalink()); ?>"><i class="bx bxl-whatsapp"></i></a>
                </li>
            </ul>
        </div>
    </div>
</div>