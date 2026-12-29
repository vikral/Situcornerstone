<?php
$copyright = preg_replace( '/^(©\s*)\d{4}\b/u', '${1}' . wp_date( 'Y' ), situ_field( 'copyright_text' ) );
?>
<footer id="footer" class="footer">
        <div class="footer-widget-area">
            <div class="container pt-90 pb-60">
                <div class="row">
                    <div class="col-md-6 col-lg-6 col-xl-4">
                        <div id="tm_widget_contact_info-1" class="split-nav-menu clearfix widget widget-contact-info clearfix mb-20">
                            <div class="tm-widget tm-widget-contact-info contact-info contact-info-style1  contact-icon-theme-colored1">
                                <div class="thumb">
                                    <?= situ_photo( get_theme_mod( 'custom_logo' ), '', '300px' ) ?>
                                </div>
                                <div class="description"><?= esc_html( situ_field( "footer_text" ) ) ?></div>
                            </div>
                        </div>
                        <div id="tm_widget_social_list_custom-1" class="split-nav-menu clearfix widget widget-social-list-custom clearfix iconf">
                            <ul class="tm-widget tm-widget-social-list tm-widget-social-list-custom styled-icons  icon-dark  icon-rounded icon-theme-colored1 ">
                            <?php foreach ( array( 'facebook', 'whatsapp', 'youtube', 'instagram' ) as $network ) : ?>
                                <?php if ( situ_field( $network ) ) : ?>
                                    <li><a class="social-link" href="<?= esc_url( situ_field( $network ) ) ?>" aria-label="<?= esc_attr( $network ) ?>"><i class="fa fa-<?= esc_attr( $network ) ?>"></i></a></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-4">
                        <div id="nav_menu-1" class="widget widget_nav_menu">
                            <h4 class="widget-title widget-title-line-bottom line-bottom-footer-widget line-bottom-theme-colored1">Links</h4>
                            <div class="menu-service-nav-menu-container">
                            <?php situ_menu( "footer", "menu-service-nav-menu", "menu" ); ?>
                            </div>
                        </div>
                    </div>
                <div class="col-md-6 col-lg-6 col-xl-4">
                        <div id="tm_widget_opening_hours_compressed-1" class="split-nav-menu clearfix widget widget-                                opening-hours-compressed clearfix">
                            <h4 class="widget-title widget-title-line-bottom line-bottom-footer-widget line-bottom-theme-colored1">Contact Us</h4>
                            <ul class="tm-widget tm-widget-opening-hours tm-widget-opening-hours-compressed opening-hours border-dark">
                                <li class="contact-address"><img src="<?= esc_url( situ_image( "ghana_flag" ) ) ?>"> <?= esc_html( situ_field( "ghana_address" ) ) ?></li>
                                <li class="contact-phone"><a href="tel:<?= esc_attr( preg_replace( "/[^+0-9]/", "", situ_field( "ghana_phone" ) ) ) ?>"><i class="fa fa-phone font-icon sm-display-block"></i> <?= esc_html( situ_field( "ghana_phone" ) ) ?></a></li>
                                <li class="contact-address"><img src="<?= esc_url( situ_image( "uk_flag" ) ) ?>"> <?= esc_html( situ_field( "office_address" ) ) ?></li>
                                <li class="contact-phone"><a href="tel:<?= esc_attr( preg_replace( "/[^+0-9]/", "", situ_field( "office_phone" ) ) ) ?>"><i class="fa fa-phone font-icon sm-display-block"></i>  <?= esc_html( situ_field( "office_phone" ) ) ?></a></li>
                            <li class="contact-email"><a href="mailto:<?= esc_html( situ_field( "office_email" ) ) ?>"><i class="fa fa-envelope-o font-icon sm-display-block"></i> <?= esc_html( situ_field( "office_email" ) ) ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom" data-tm-bg-color="#102248">
                <div class="container">
                    <div class="row pt-20 pb-20">
                        <div class="col-md-6">
                            <div class="footer-paragraph">
                                <?= esc_html( $copyright ) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="footer-paragraph footer-credit">
                                <a href="https://digitlad.com/"><?= esc_html( situ_field( "credit" ) ) ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <a class="scrollToTop" href="#"><i class="fa fa-angle-up"></i></a>
</div>
<?php wp_footer(); ?>
</body>
</html>
