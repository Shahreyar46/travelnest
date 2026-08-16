<?php
/**
 * The template for displaying 404 page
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
$travelnest_theme_options = get_option( 'travelnest_theme_options' );
?>

<div class="error-wrapper pt-120">
    <div class="row">
        <div class="col-lg-12">
            
            <h1>
                <?php 
                    if(!empty($travelnest_theme_options['404_title'])){
                        echo esc_html( $travelnest_theme_options['404_title'] );
                    }
                ?>
            </h1>
            <div class="error-img">
                <?php 
                    if(!empty($travelnest_theme_options['404_image'])){
                        ?>
                        <img src="<?php echo esc_url( $travelnest_theme_options['404_image']['url']);?>" alt="" class="img-fluid">
                        <?php 
                    }else{
                        ?>
                        <img src="<?php echo get_template_directory_uri(  );?>/assets/images/404.png" alt="" class="img-fluid">
                        <?php 
                    }
                ?>
                
            </div>
            <h2>
                <?php 
                    if(!empty($travelnest_theme_options['404_subtitle'])){
                        echo esc_html( $travelnest_theme_options['404_subtitle'] );
                    }
                ?>
            </h2>
            <div class="error-btn">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php 
                        if(!empty($travelnest_theme_options['404_button_text'])){
                            echo esc_html( $travelnest_theme_options['404_button_text'] );
                        }
                    ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php 
get_footer();    