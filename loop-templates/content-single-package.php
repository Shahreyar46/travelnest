<?php 
$package_info = get_post_meta( get_the_ID(), 'travelnest_travelnest_package_info_options', true );
$package_information = get_post_meta( get_the_ID(), 'travelnest_information_options', true );
$package_travel_plan = get_post_meta( get_the_ID(), 'travelnest_travel_plan_options', true );
$package_gallery = get_post_meta( get_the_ID(), 'travelnest_gallery_options', true );
$feature_package = get_post_meta( get_the_ID(), 'travelnest_feature_package_options', true );

?>
<div class="package-details">
    <div class="package-thumb">
        <?php if ( has_post_thumbnail() ) { ?>
            <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
        <?php }?> 
    </div>
    <div class="package-header">
        <div class="package-title">
            <h3><?php the_title(); ?></h3>
            <strong><i class="flaticon-arrival"></i>
                <?php 
                    $destination = get_the_terms(get_the_ID( ), 'travelnest-package-destination');
                    if(!empty($destination)){
                        foreach($destination as $value) :
                            echo esc_html( $value->name );
                        endforeach;
                    }
                ?>
            </strong>
        </div>
    </div>
    <div class="p-short-info">
        <div class="single-info">
            <i class="flaticon-clock"></i>
            <div class="info-texts">
                <strong><?php echo esc_html__( 'Duration', 'travelnest' )?></strong>
                <p>
                    <?php 
                        if(!empty($package_info['tp_duration'])) :
                            echo esc_html($package_info['tp_duration']);
                        endif;
                    ?>
                </p>
            </div>
        </div>
        <div class="single-info">
            <i class="flaticon-footprints"></i>
            <div class="info-texts">
            <strong><?php echo esc_html__( 'Tour Type', 'travelnest' )?></strong> 
            <p><?php 
                        if( ! empty( $package_info['travel_type'] ) ) :

                            $travel_type = $package_info['travel_type'];

                            if( 'city_tour' == $travel_type ){
                                echo esc_html( "City Tour");
                            } elseif( 'vacation_tour' == $travel_type ){
                                echo esc_html( "Vacation Tour");
                            }elseif( 'couple_tour' == $travel_type ){
                                echo esc_html( "Couple Tour");
                            }elseif( 'adventure_tour' == $travel_type ){
                                echo esc_html( "Adventure Tour");
                            }elseif( 'group_tour' == $travel_type ){
                                echo esc_html( "Group Tour");
                            }
                            

                        endif;  
                ?></p>
            </div>
        </div>
        <div class="single-info">
            <i class="flaticon-traveller"></i>
            <div class="info-texts">
                <strong><?php echo esc_html__( 'Group Size', 'travelnest' )?> </strong>
                <p>
                    <?php 
                        if(!empty($package_info['tp_group_size'])) :
                            echo esc_html($package_info['tp_group_size']);
                        endif;
                    ?>
                </p>
            </div>
        </div>
        <div class="single-info">
            <i class="flaticon-translate"></i>
            <div class="info-texts">
                <strong><?php echo esc_html__( 'Languages', 'travelnest' )?></strong>
                <p>
                    <?php 
                        if(!empty($package_info['tp_languages'])) :
                            echo esc_html($package_info['tp_languages']);
                        endif;
                    ?>
                </p>
            </div>
        </div>
    </div>
    <div class="package-tab">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <?php if(!empty($package_information['tp_information_description'])) : ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="information-tab" data-bs-toggle="pill" data-bs-target="#information" type="button" role="tab" aria-controls="information" aria-selected="true"><i class="flaticon-info"></i>
                        <?php _e( 'Information', 'travelnest' ); ?>
                </button>
            </li>
            <?php endif; ?>
            <?php if(!empty($package_travel_plan['tp_travel_plan_overview'])) : ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="travel-plan-tab" data-bs-toggle="pill" data-bs-target="#travel-plan" type="button" role="tab" aria-controls="travel-plan" aria-selected="false"><i class="flaticon-clipboard"></i>
                    <?php echo __( 'Travel Plan', 'travelnest' ); ?>
                </button>
            </li>
            <?php endif; ?>
            <?php if(!empty($package_gallery['tp_gallery'])) : ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="our-gallery-tab" data-bs-toggle="pill" data-bs-target="#our-gallery" type="button" role="tab" aria-controls="our-gallery" aria-selected="false"> <i class="flaticon-gallery"></i>
                    <?php echo __( 'Our Gallery', 'travelnest' ); ?>
                </button>
            </li>
            <?php endif; ?>
        </ul>
        <div class="tab-content p-tab-content" id="pills-tabContent">
            <?php if(!empty($package_information['tp_information_description'])) : ?>
            <div class="tab-pane fade show active" id="information" role="tabpanel" aria-labelledby="information-tab">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-content-1">
                            <?php 
                                _e( $package_information['tp_information_description'] );
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if(!empty($package_travel_plan['tp_travel_plan_overview'])) : ?>
            <div class="tab-pane fade" id="travel-plan" role="tabpanel" aria-labelledby="travel-plan-tab">
                <div class="tab-content-2">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="p-timeline-overview">
                                <?php 
                                    if(!empty($package_travel_plan['tp_travel_plan_overview'])){
                                       _e(  $package_travel_plan['tp_travel_plan_overview'] );
                                    }
                                ?>
                            </div>
                            <ul class="p-timeline">
                                <?php 
                                    if(!empty($package_travel_plan['opt-travel-plan-repeater-2'])){
                                        $count = 1;
                                        foreach( $package_travel_plan['opt-travel-plan-repeater-2'] as $value){
                                            ?>
                                                <li>
                                                    <div class="timeline-index">
                                                        <div class="index-circle">
                                                            <h5><?php echo str_pad($count, 2, "0", STR_PAD_LEFT); ?></h5>
                                                        </div>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <h5>
                                                            <?php 
                                                                if(!empty($value['travel_plan_title'])){
                                                                    echo esc_html( $value['travel_plan_title'] );
                                                                }
                                                            ?>
                                                        </h5>
                                                        <strong>
                                                            <?php 
                                                                if(!empty($value['travel_plan_time'])){
                                                                    echo esc_html( $value['travel_plan_time'] );
                                                                }
                                                            ?>
                                                        </strong>
                                                        <br> <br>
                                                        <?php 
                                                            if(!empty($value['travel_plan_description'])){
                                                                _e( $value['travel_plan_description'] );
                                                            }
                                                        ?>
                                                    </div>
                                                </li>
                                            <?php 
                                            $count++;
                                        }
                                    }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if(!empty($package_gallery['tp_gallery'])) : ?>
            <div class="tab-pane fade" id="our-gallery" role="tabpanel" aria-labelledby="our-gallery-tab">
                <div class="tab-contant-3">
                    <div class="row">
                        <?php 
                          $galleryExplode = explode(',', $package_gallery['tp_gallery']);
                          foreach($galleryExplode as $value) {
                              $imgUrl = wp_get_attachment_image_url( $value, 'full');
                              if(!empty($imgUrl)) :
                              ?>
                              <div class="col-md-4">
                                <a class="g-img-sm-1 main-gallary" href="<?php echo esc_url($imgUrl); ?>">
                                    <img class="img-fluid" src="<?php echo esc_url($imgUrl); ?>" alt="">
                                </a>
                                </div>
                              <?php 
                              endif;
                          }  
                        ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
   
    <div class="p-rationg">
        <h5>Rating</h5>
        <div class="rating-card">
            <div class="r-card-avarag">
                <h2>4.9</h2>
                <h5>Excellent</h5>
            </div>
            <div class="r-card-info">
                <ul>
                    <li>
                        <strong>Accommodation</strong>
                        <ul class="r-rating">
                            <li> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                            </li>
                        </ul>
                    </li>
                    <li>
                        <strong>Transport</strong>
                        <ul class="r-rating">
                            <li> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bx-star' ></i>
                                <i class='bx bx-star' ></i>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <strong>Comfort</strong>
                        <ul class="r-rating">
                            <li> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bx-star' ></i> 
                            </li>
                        </ul>
                    </li>
                    <li>
                        <strong>Hospitality</strong>
                        <ul class="r-rating">
                            <li> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bx-star' ></i>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <strong>Food</strong>
                        <ul class="r-rating">
                            <li> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bxs-star' ></i> 
                                <i class='bx bx-star' ></i>
                                <i class='bx bx-star' ></i>
                                <i class='bx bx-star' ></i> 
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <?php 
        // If comments are open or we have at least one comment, load up the comment template.
        if ( comments_open() || get_comments_number() ) :
            comments_template();
           
        endif;
    ?>
</div>