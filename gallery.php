<?php
/**
* Template Name: Gallery Page Template
*
*/
get_header(); 

?>

<?php
	if ( ! is_front_page() ) {
		get_template_part( 'template-parts/breadcrumbs/breadcrumb-page' ); 
	}
?>

    <div class="gallary-wrapper pt-120">
        <div class="container">
            <div class="row">
                <?php
                    $args = array(
                        'post_type'      => 'travelnest-package',
                        'posts_per_page' => 10,
                    );

                    $galleries = new WP_Query($args);

                    while ( $galleries->have_posts() ):
                        $galleries->the_post();

                        $package_gallery = get_post_meta( get_the_ID(), 'travelnest_gallery_options', true );
                       
                ?>
                 <?php if(!empty($package_gallery['tp_gallery'])) : 

                    $galleryExplode = explode(',', $package_gallery['tp_gallery']);

                    foreach($galleryExplode as $value) {
                              $imgUrl = wp_get_attachment_image_url( $value, 'full');
                              if(!empty($imgUrl)) :
                              ?>
                                
                            <div class="col-lg-3">
                                <div class="gallary-colom-one">
                                    <div class="gallary-common-grid">
                                        <a class="img-sm-1 main-gallary" href="<?php echo esc_url( $imgUrl ); ?>">
                                            <img src="<?php echo esc_url($imgUrl); ?>" alt="gallary-img">
                                        </a>              
                                    </div>                 
                                </div>
                            </div>


                              <?php 
                              endif;
                          } 
                 ?>
                
                <?php endif; ?>

                <?php 
                    endwhile; 
                    wp_reset_query(); 
                ?>

               
            </div>
        </div>
    </div>

<?php
get_footer();