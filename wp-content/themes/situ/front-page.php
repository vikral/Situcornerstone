<?php
get_header();
$featured = situ_services( 'featured_services' );
$areas = situ_services( 'service_areas' );
$projects = situ_items( 'situ_project' );
$photos = situ_gallery();
?>
<main>
    <?php get_template_part( 'hero' ); ?>
    <?php if ( $featured ) : ?>
        <section class="featured-services">
            <div class="container">
                <div class="section-content">
                    <div class="row">
                        <?php foreach ( $featured as $service ) :
                            $background = situ_photo_url( situ_field( 'card_photo', $service->ID ) );
                            $icon = situ_photo_url( situ_field( 'card_icon', $service->ID ) );
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-font-icon text-center iconbox-bg-img-on-hover bg-white iconbox-box-shadow iconbox-theme-colored1 icon-position-icon-top">
                                <div class="bg-img-wrapper" data-tm-bg-img="<?= esc_url( $background ) ?>"></div>
                                <div class="icon-box-wrapper">
                                <div class="icon-wrapper">
                                    <a href="<?= esc_url( get_permalink( $service ) ) ?>" class="icon icon-type-font-icon icon-lg icon-dark icon-circled">
                                        <?php if ( $icon ) : ?>
                                            <img class="pt-20" src="<?= esc_url( $icon ) ?>" loading="lazy" alt="">
                                        <?php else : ?>
                                            <i class="fa fa-<?= esc_attr( situ_field( 'card_symbol', $service->ID ) ) ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </div>
                                    <div class="icon-text">
                                        <h5 class="icon-box-title mt-0"><?= esc_html( $service->post_title ) ?></h5>
                                        <div class="content">
                                            <p><?= esc_html( $service->post_excerpt ) ?></p>
                                            <a class="service-link" href="<?= esc_url( get_permalink( $service ) ) ?>"><?= esc_html( situ_field( 'read_more' ) ) ?> <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
        <section class="situ-about">
            <div class="container ">
                <div class="section-content">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-12">
                            <?= situ_photo( situ_field( 'about_image' ), 'img-fullwidth', '(max-width: 992px) 100vw, 50vw' ) ?>
                        </div>
                        <div class="col-lg-6 col-md-12">
                                                        <h2 class="mb-20"><?= situ_heading( "about_heading" ) ?></h2>
                            <?= wp_kses_post( wpautop( situ_field( "about_text" ) ) ) ?>
                            <?php if ( situ_field( 'about_page' ) ) : ?>
                                <a class="service-link" href="<?= esc_url( get_permalink( situ_field( 'about_page' ) ) ) ?>"><?= esc_html( situ_field( 'read_more' ) ) ?> <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                            <?php endif; ?>
                                                </div>
                    </div>
                </div>
            </div>
        </section>
    <?php if ( $areas ) : ?>
        <section class="bg-white-f5 service-areas">
            <div class="container pt-90">
                <div class="section-title">
                    <div class="row justify-content-md-center">
                        <div class="col-md-8">
                            <div class="text-center mb-60">
                                <div class="tm-sc tm-sc-section-title section-title section-title-style1 text-center bg-img-center bg-no-repeat line-bottom-style3-bordered-line">
                                    <div class="title-wrapper">
                                        <h2 class="title"> <?= situ_heading( "services_heading" ) ?></h2>
                                        <div class="title-seperator-line"></div>
                                        <div class="paragraph">
                                            <p></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-content">
                    <div class="row">
                        <?php foreach ( $areas as $service ) : ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="service-block">
                                <div class="inner-box">
                                    <div class="thumb"><template><?= situ_photo( get_post_thumbnail_id( $service ), '', '(max-width: 768px) 100vw, 33vw' ) ?></template></div>
                                    <div class="content">
                                        <h4><a href="<?= esc_url( get_permalink( $service ) ) ?>"><?= esc_html( $service->post_title ) ?></a></h4>
                                        <p><?= esc_html( $service->post_excerpt ) ?></p>
                                        <a class="service-link" href="<?= esc_url( get_permalink( $service ) ) ?>"><?= esc_html( situ_field( 'read_more' ) ) ?> <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                                                    </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
        <section class="">
            <div class="container-fluid p-0">
                <div class="section-content">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="tm-sc tm-sc-custom-columns-holder tm-cc-two-columns tm-cc-responsive-mode-1280">
                                <div class="tm-sc tm-sc-custom-columns-holder-item " data-item-class="charingo-mascot-custom-columns-872139">
                                    <div class="item-inner">
                                        <div class="item-content charingo-mascot-custom-columns-872139 p-0">
                                            <div class="box-hover-effect play-video-button tm-sc tm-sc-video-popup tm-sc-video-popup-button-over-image">
                                                <div class="effect-wrapper">
                                                    <div class="thumb"><?= situ_photo( situ_field( 'experience_image' ), 'img-fullwidth', '(max-width: 1280px) 100vw, 50vw' ) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tm-sc tm-sc-custom-columns-holder-item section-typo-light bg-theme-colored2 bg-img-left" data-item-class="charingo-mascot-custom-columns-923123" data-1200-up="70px 10% 70px 10%" data-1199-down="90px 10% 90px 10%">
                                    <div class="item-inner">
                                        <div class="item-content charingo-mascot-custom-columns-923123">
                                            <div class="tm-element-holder">
                                                <div class="tm-element-holder-wrapper">
                                                    <div class="tm-element-holder-content text-center">
                                                        <h2 class="mt-0 mb-40"><?= esc_html( situ_field( "experience_heading" ) ) ?></h2>
                                                        <div class="row">
                                                            <div class="col-md-6 col-lg-6">
                                                                <div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-font-icon iconbox-theme-colored1 icon-position-icon-top mb-md-50">
                                                                    <div class="icon-box-wrapper">
                                                                        <div class="icon-wrapper"> <a class="icon icon-type-font-icon icon-lg icon-dark icon-circled"> <img class="pt-20" src="<?= esc_url( situ_image( "expert_image" ) ) ?>" loading="lazy" alt=""> </a></div>
                                                                        <div class="icon-text">
                                                                            <h5 class="icon-box-title mt-0"> <?= esc_html( situ_field( "expert_title" ) ) ?></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 col-lg-6">
                                                                <div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-font-icon iconbox-theme-colored1 icon-position-icon-top">
                                                                    <div class="icon-box-wrapper">
                                                                        <div class="icon-wrapper"> <a class="icon icon-type-font-icon icon-lg icon-dark icon-circled"> <img src="<?= esc_url( situ_image( "results_image" ) ) ?>" class="pt-20" loading="lazy" alt=""> </a></div>
                                                                        <div class="icon-text">
                                                                            <h5 class="icon-box-title mt-0"><?= esc_html( situ_field( "results_title" ) ) ?></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Divider -->
    <?php if ( $projects ) : ?>
        <section class="bg-white-f5 situ-projects">
            <div class="container">
                <div class="section-title">
                    <div class="row justify-content-md-center">
                        <div class="col-md-8">
                            <div class="text-center mb-60">
                                <div class="tm-sc tm-sc-section-title section-title section-title-style1 text-center bg-img-center bg-no-repeat line-bottom-style3-bordered-line">
                                    <div class="title-wrapper">
                                        <h2 class="title"> <?= situ_heading( "projects_heading" ) ?></h2>
                                        <div class="title-seperator-line"></div>
                                        <div class="paragraph">
                                            <p></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-content">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="tm-sc tm-sc-projects tm-sc-projects-carousel projects-style8-current-theme owl-dots-light-skin owl-dots-center">
                                <div class="owl-carousel owl-theme tm-owl-carousel-3col" data-autoplay="true" data-loop="true" data-duration="6000" data-smartspeed="300" data-margin="0" data-stagepadding="0">
                                    <?php foreach ( $projects as $project ) : ?>
                                    <div class="tm-carousel-item">
                                        <div class="project-one">
                                            <div class="thumb">
                                                <div class="thumb-inner"><?= situ_photo( get_post_thumbnail_id( $project ), 'img-fullwidth wp-post-image', '(max-width: 768px) 100vw, 33vw' ) ?></div>
                                            </div>
                                            <div class="inner-box text-center">
                                                <h3 class="text-white"><a class="text-white" href="<?= esc_url( get_permalink( $project ) ) ?>"><?= esc_html( $project->post_title ) ?></a></h3>
                                                <p class="text-white"><?= esc_html( get_the_excerpt( $project ) ) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Divider -->
    <?php endif; ?>
    <?php situ_home_content(); ?>
    <?php situ_flipbook(); ?>
    <?php get_template_part( 'contact-section' ); ?>
    <?php if ( $photos ) : ?>
        <section>
            <div class="container-fluid p-0">
                <div class="section-content">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="tm-sc tm-sc-projects tm-sc-projects-carousel projects-style8-current-theme owl-dots-light-skin owl-dots-center">
                                <div class="owl-carousel owl-theme tm-owl-carousel-4col" data-autoplay="true" data-loop="true" data-duration="6000" data-smartspeed="300" data-margin="0" data-stagepadding="0">
                                    <?php foreach ( $photos as $photo ) : ?>
                                        <div class="tm-carousel-item">
                                            <div class="thumb">
                                                <div class="thumb-inner"><?= situ_photo( $photo, 'img-fullwidth', '(max-width: 768px) 100vw, 25vw' ) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Divider -->
    <?php endif; ?>
</main>
<?php get_footer(); ?>
