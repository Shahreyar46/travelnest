<?php
    get_header();
?>
<?php
    get_template_part( 'template-parts/breadcrumbs/breadcrumb-single' );
?>
<div class="package-details-wrapper pt-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <?php
                        while ( have_posts() ) :
                            the_post();
                            get_template_part( 'loop-templates/content', 'single-package' );
                        endwhile; // End of the loop.
                    ?>
                </div>
                <div class="col-lg-4">
                    <div class="package-d-sidebar">
                        <div class="row">
                            <div class="col-lg-12 col-md-6">
                                <div class="p-sidebar-form">
                                    <h3 class="package-d-head"><?php echo esc_html__( 'Book This Package', 'travelnest' ); ?></h5>
                                    <?php 
                                        $booking_form = get_post_meta( get_the_ID(), 'travelnest_booking_options', true );
                                        if(!empty($booking_form['tp_booking_form_id'])){
                                            echo do_shortcode( '[contact-form-7 id="'.$booking_form['tp_booking_form_id'].'"]' );
                                        }else{
                                            echo __( '<h5>Please Select a Booking Form</h4>', 'travelnest' );
                                        }
                                        
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6">
                                <?php 
                                    if ( is_active_sidebar( 'tour_package_single' ) ) {
                                        dynamic_sidebar( 'tour_package_single' );
                                    }
                                   
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
get_footer();