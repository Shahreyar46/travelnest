 <!-- header area start -->
 <?php 
    $travelnest_theme_options = get_option( 'travelnest_theme_options' );
 ?>
<header>
    <div class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12">
                    <div class="navbar-wrap">
                    <div class="logo d-flex justify-content-between">
                        <?php
                            if ( has_custom_logo() ) :
                                the_custom_logo();
                            else :
                                ?>
                                <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"
                                    title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">

                                    <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png"
                                            alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>"></a>
                            <?php
                            endif;
                        ?>
                    </div>
                    <div class="navbar-icons">
                      
                        <?php  if($travelnest_theme_options['header_search_icon'] == 1) : ?>
                        <div class="searchbar-open">
                            <i class="flaticon-magnifier"></i>
                        </div>
                        <?php endif; ?>
                        <div class="mobile-menu d-flex ">
                            <div class="top-search-bar m-0 d-block d-xl-none">
                            </div>
                
                            <a href="javascript:void(0)" class="hamburger d-block d-xl-none">
                                <span class="h-top"></span>
                                <span class="h-middle"></span>
                                <span class="h-bottom"></span>
                            </a>
                        </div>
                    </div>
                    </div>
                </div>
                
                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                    <nav class="main-nav">
                        <div class="navber-logo-sm">
                            <?php
                                if ( has_custom_logo() ) :
                                    the_custom_logo();
                                else :
                                    ?>
                                    <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"
                                        title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">

                                        <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png"
                                                alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>"></a>
                                <?php
                                endif;
                            ?>
                        </div>
                        <?php
                            if ( has_nav_menu( 'primary-menu' ) ) {
                                wp_nav_menu(
                                    array(
                                        'theme_location'  => 'primary-menu',
                                        'container_class' => 'main-nav-wrapper',
                                        'link_before'     => '',
                                        'link_after'      => '',
                                        'after'           => '<i class="fl flaticon-plus">+</i>',
                                        'container_id'    => '',
                                        'menu_class'      => 'ul',
                                        'fallback_cb'     => '',
                                        'menu_id'         => '',
                                        'depth'           => 4
                                    )
                                );
                            }
                        ?>
                         <?php  if($travelnest_theme_options['header_search_icon'] == 1) : ?>
                        <div class="navbar-icons-2">
                            <div class="searchbar-open">
                                <i class="flaticon-magnifier"></i>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="sidebar-contact">
                            <ul>
                                <?php if(!empty($travelnest_theme_options['top_bar_phone_number_text'])) : ?>
                                <li class="sidebar-single-contact"><i class='bx bxs-phone'></i><a href="tel:<?php echo esc_html( $travelnest_theme_options['top_bar_phone_number_text'] ); ?>"><?php echo esc_html( $travelnest_theme_options['top_bar_phone_number_text'] ); ?></a></li>
                                <?php endif; ?>
                                <?php if(!empty($travelnest_theme_options['top_bar_email_address'])) : ?>
                                <li class="sidebar-single-contact"><i class='bx bxs-envelope'></i><a href="mailto:<?php echo esc_html( $travelnest_theme_options['top_bar_email_address'] ); ?>"><?php echo esc_html( $travelnest_theme_options['top_bar_email_address'] ); ?></a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <div class="main-searchbar">
            <div class="searchbar-close">
                <i class='bx bx-x'></i>
            </div>

            <form method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search" class="search-form">
                    <input type="text" id="s" name="s" class="form-control" placeholder="<?php esc_attr_e( 'Search...', 'travelnest' ); ?>">
                    <button type="submit" id="searchsubmit" class="searchbar-icon"><i class='bx bx-search'></i></button>
            </form>

        </div>
        
    </div>
</header>