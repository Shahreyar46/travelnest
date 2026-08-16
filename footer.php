<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package travelnest
 */
$travelnest_theme_options = get_option( 'travelnest_theme_options' );
?>
 <!-- ===============  Newsletter area start =============== -->
<?php if($travelnest_theme_options['newsletter_enable'] == 1) : ?>
    <div class="newsletter-area pt-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="newsletter-wrapper">
                        <h2><?php echo esc_html( $travelnest_theme_options['newsletter_text'] ); ?></h2>
                        <?php
                            echo do_shortcode($travelnest_theme_options['newsletter_shortcode']);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
     <!-- ===============  Newsletter area end =============== -->

    <!-- ==============  Footer area start================= -->
    <div class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="footer-info">
                        <?php
                            if ( is_active_sidebar( 'footer_1' ) ) :
                            dynamic_sidebar( 'footer_1' );
                            endif;
						?>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="row">
                        <div class="col-lg-5 col-md-5 col-sm-7">
                            <div class="footer-links">
                            <?php
                                if ( is_active_sidebar( 'footer_2' ) ) :
                                dynamic_sidebar( 'footer_2' );
                                endif;
                            ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-5">
                            <div class="footer-links">
                            <?php
                                if ( is_active_sidebar( 'footer_3' ) ) :
                                dynamic_sidebar( 'footer_3' );
                                endif;
                            ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="footer-links payment-links">
                            <?php
                                if ( is_active_sidebar( 'footer_4' ) ) :
                                dynamic_sidebar( 'footer_4' );
                                endif;
                            ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                <div class="copyrigth-area">
                    <?php 
                        if(!empty($travelnest_theme_options['copyright_text'])){
                            echo '<p>'.$travelnest_theme_options['copyright_text'].'</p>';
                        }
                    ?>
                </div>
               </div>
            </div>
            
        </div>
    </div>
    <!-- ==============  Footer area end================= -->
<?php wp_footer();?>
</body>
</html>
