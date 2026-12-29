<section id="contact">
            <div class="container">
                <div class="section-content p-50 box-shadow-2">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="item-inner">
                                <div class="item-content">
                                    <div class="tm-element-holder">
                                        <div class="tm-element-holder-wrapper">
                                            <div class="tm-element-holder-content">
                                                <div class="tm-sc">
                                                    <div class="title-wrapper">
                                                        <h2 class="title line-height-1.3"> <?= situ_heading( "contact_heading" ) ?></h2>
                                                        <div class="title-seperator-line"></div>
                                                    </div>
                                                </div>
                                                <h5 class="mb-10">Email</h5>
                                                <p class="mb-30"><a href="mailto:<?= esc_html( situ_field( "office_email" ) ) ?>"><?= esc_html( situ_field( "office_email" ) ) ?></a></p>
                                                <h5 class="mb-10">Phone</h5>
                                                <p class="mb-30"><a href="tel:<?= esc_attr( preg_replace( "/[^+0-9]/", "", situ_field( "office_phone" ) ) ) ?>"><?= esc_html( situ_field( "office_phone" ) ) ?></a></p>
                                                <h5 class="mb-10">Address</h5>
                                                <p class=""><img src="<?= esc_url( situ_image( "uk_flag" ) ) ?>"> <?= esc_html( situ_field( "office_address" ) ) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="">
                                <div class="wpforms-container wpforms-container-full" id="wpforms-1371"><?php get_template_part( "contact" ); ?></div>                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Divider -->
