<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="breadcrumb-wrap">
                    <h2><?php echo __( 'Tour Packages', 'travelnest' )?></h2>
                   
                    <div class="breadcrumb-links">
                        <ul class="d-flex justify-content-center">
                        <?php if ( function_exists( 'bcn_display' ) ) {
                            echo '<li typeof="BreadcrumbList" vocab="http://schema.org/">';
                            bcn_display();
                            echo '</li>';
                        }
                        ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>