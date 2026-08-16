<?php
/**
 * The sidebar containing the widget area.
 *
 * @package travelnest
 */
?>
<div class="col-lg-4 col-md-5">
    <div class="blog-sidebar mt-30">
        <?php
            if ( is_active_sidebar( 'right_sidebar' ) ) {
                dynamic_sidebar( 'right_sidebar' );
            }
        ?>
    </div>
</div>