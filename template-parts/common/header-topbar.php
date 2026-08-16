<?php 
    $travelnest_theme_options = get_option( 'travelnest_theme_options' ); // prefix of framework
?>
<div class="topbar-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-5 tob-contact-row">
                <div class="topbar-contact">
                    <ul>
                        <?php if(!empty($travelnest_theme_options['top_bar_phone_number_text'])) : ?>
                        <li><i class='bx bxs-phone'></i><a href="tel:<?php echo esc_html( $travelnest_theme_options['top_bar_phone_number_text'] ); ?>"><?php echo esc_html( $travelnest_theme_options['top_bar_phone_number_text'] ); ?></a></li>
                        <?php endif; ?>
                        <?php if(!empty($travelnest_theme_options['top_bar_email_address'])) : ?>
                        <li><i class='bx bxs-envelope'></i><a href="mailto:<?php echo esc_html( $travelnest_theme_options['top_bar_email_address'] ); ?>"><?php echo esc_html( $travelnest_theme_options['top_bar_email_address'] ); ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 col-6">
                <div class="topbar-social">
                    <ul>
                        <?php if(!empty($travelnest_theme_options['top_bar_social_facebook'])) : ?>
                        <li>
                            <a target="_blank" href="<?php echo esc_url( $travelnest_theme_options['top_bar_social_facebook'] );?>"><i class='bx bxl-facebook'></i></a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($travelnest_theme_options['top_bar_social_twitter'])) : ?>
                        <li>
                            <a target="_blank" href="<?php echo esc_url( $travelnest_theme_options['top_bar_social_twitter'] );?>"><i class='bx bxl-twitter'></i></a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($travelnest_theme_options['top_bar_social_instagram'])) : ?>
                        <li>
                            <a target="_blank" href="<?php echo esc_url( $travelnest_theme_options['top_bar_social_instagram'] );?>"><i class='bx bxl-instagram'></i></a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($travelnest_theme_options['top_bar_social_youtube'])) : ?>
                        <li>
                            <a target="_blank" href="<?php echo esc_url( $travelnest_theme_options['top_bar_social_youtube'] );?>"><i class='bx bxl-youtube'></i></a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($travelnest_theme_options['top_bar_social_whatsapp'])) : ?>
                        <li>
                            <a target="_blank" href="<?php echo esc_url( $travelnest_theme_options['top_bar_social_whatsapp'] );?>"><i class='bx bxl-whatsapp'></i></a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 col-6">
                <div class="custom-select languege-select">
                    <select>
                        <option value="0">ENG</option>
                        <option value="1">BAN</option>
                        <option value="2">FSP</option>
                        <option value="3">CHI</option>
                    </select>
                </div>
            </div>
        </div>

    </div>
</div>