<?php 
	$package_info = get_post_meta( get_the_ID(), 'travelnest_travelnest_package_info_options', true );
?>
<div class="col-lg-4 col-md-6 col-sm-6">
    <div class="package-card">
        <div class="package-thumb">
        <?php
            if ( has_post_thumbnail() ):
        ?>
                <?php the_post_thumbnail( 'full',array( 'class' => 'img-fluid' ) ); ?>
        <?php endif; ?>
        </div>
        <div class="package-details">
            <div class="package-info">
                <h5>
                    <?php 
                        if(!empty($package_info['tp_price']) && !empty($package_info['tp_promotion_price'])){
                            ?>
                                <del><span><bdi><?php echo esc_html( $package_info['tp_price'] )?></bdi></span></del> 
                                <ins><span><bdi><?php echo esc_html( $package_info['tp_promotion_price'] )?></bdi></span></ins>
                            <?php 
                        }elseif(!empty($package_info['tp_price'])){
                            ?>
                                <ins><span><bdi><?php echo esc_html( $package_info['tp_price'] )?></bdi></span></ins>
                            <?php 
                        }
                    ?>
                     <?php 
                        if(!empty($package_info['tp_price_type'])) :
                            echo esc_html($package_info['tp_price_type']);
                        endif;
                    ?>
                </h5>
                <h5><i class="flaticon-calendar"></i>
                    <?php 
                        if(!empty($package_info['tp_duration'])) :
                            echo esc_html($package_info['tp_duration']);
                        endif;
                    ?>
                </h5>
            </div>
            <h3><i class="flaticon-arrival"></i>
                <a href="<?php the_permalink()?>"><?php the_title();?></a>
            </h3>
            <div class="package-rating">
                <strong><i class="bx bxs-star"></i><span>8K+</span> Rating</strong>
            </div>
        </div>
    </div>
</div>