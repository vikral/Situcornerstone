<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?= esc_url( situ_photo_url( get_theme_mod( 'custom_logo' ) ) ) ?>" type="image/webp">
    <?php wp_head(); ?>
</head>
<body <?php body_class( "container-1340px" ); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="clearfix">
    <!-- Header -->
<header id="header" class="header header-layout-type-header-2rows">
        <div class="header-top ">
            <div class="container">
                <div class="row">
                    <div class="col-xl-auto header-top-left align-self-center text-center text-xl-left">
                        <ul class="element contact-info">
                            <li class="contact-phone"><a href="tel:<?= esc_attr( preg_replace( "/[^+0-9]/", "", situ_field( "office_phone" ) ) ) ?>"><i class="fa fa-phone font-icon sm-display-block"></i> Tel <?= esc_html( situ_field( "office_phone" ) ) ?>  </a></li>
                            <li class="contact-email"><a href="mailto:<?= esc_html( situ_field( "office_email" ) ) ?>"><i class="fa fa-envelope-o font-icon sm-display-block"></i> <?= esc_html( situ_field( "office_email" ) ) ?></a></li>
                            <li class="contact-address"><i class="fa fa-map-o font-icon sm-display-block"></i> <?= esc_html( situ_field( "office_address" ) ) ?></li>
                        </ul>
                    </div>
                    <div class="col-xl-auto ml-xl-auto header-top-right align-self-center text-center text-xl-right">
                        <div class="element">
                            <?php situ_menu( "top", "top-nav", "header-top-nav list-inline" ); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-nav">
            <div class="header-nav-wrapper navbar-scrolltofixed green">
                <div class="menuzord-container header-nav-container green ">
                    <div class="container position-relative">
                        <div class="row">
                            <div class="col">
                                <div class="row header-nav-col-row">
                                    <div class="col-sm-auto align-self-center">
                                        <a class="menuzord-brand site-brand" href="<?= esc_url( home_url( "/" ) ) ?>">
                                            <img class="logo-default" width="300" height="100" src="<?= esc_url( situ_photo_url( get_theme_mod( 'custom_logo' ) ) ) ?>" alt="Situ Cornerstone">
                                        </a>
                                    </div>
                                    <div class="col-sm-auto  pr-0 align-self-center">
                                        <nav id="top-primary-nav" class="menuzord green" data-effect="fade" data-animation="none" data-align="right">
                                            <a class="mobile-account" href="<?= esc_url( situ_account_url( is_user_logged_in() ? 'my-account' : 'log-in' ) ) ?>" aria-label="<?= is_user_logged_in() ? 'My account' : 'Log in' ?>">
                                                <i class="fa fa-user-o" aria-hidden="true"></i>
                                            </a>
                                            <button class="menu-toggle" type="button" aria-label="Menu" aria-controls="main-nav" aria-expanded="false"><i class="fa fa-bars"></i></button>
                                            <?php situ_menu( "primary", "main-nav", "menuzord-menu menuzord-right" ); ?>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
