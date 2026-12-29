<?php
require_once __DIR__ . '/fields.php';
require_once __DIR__ . '/media.php';
require_once __DIR__ . '/account.php';
if ( is_admin() ) {
    require_once __DIR__ . '/slide-order.php';
}

function situ_default_site_icon() {
    if ( has_site_icon() || is_customize_preview() ) {
        return;
    }
    $icon = add_query_arg( 'ver', filemtime( __DIR__ . '/site-icon.png' ), get_theme_file_uri( 'site-icon.png' ) );
    $touch_icon = add_query_arg( 'ver', filemtime( __DIR__ . '/apple-touch-icon.png' ), get_theme_file_uri( 'apple-touch-icon.png' ) );
    ?>
    <link rel="icon" href="<?= esc_url( $icon ) ?>" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="<?= esc_url( $touch_icon ) ?>" sizes="180x180">
    <?php
}
add_action( 'wp_head', 'situ_default_site_icon' );
add_action( 'login_head', 'situ_default_site_icon' );
add_action( 'admin_head', 'situ_default_site_icon' );

function situ_flipbook() {
    $id = absint( get_post_meta( get_the_ID(), 'situ_pdf', true ) );
    if ( ! $id || 'application/pdf' !== get_post_mime_type( $id ) || post_password_required() ) {
        return;
    }
    $url = wp_get_attachment_url( $id );
    if ( ! $url ) {
        return;
    }
    ?>
    <section class="situ-flipbook" aria-label="PDF document">
        <?php if ( shortcode_exists( 'dflip' ) ) : ?>
            <?= do_shortcode( '[dflip source="' . esc_url_raw( $url ) . '" type="button" webgl="false"]Open flipbook[/dflip]' ) ?>
        <?php endif; ?>
        <a href="<?= esc_url( $url ) ?>" target="_blank" rel="noopener">Open PDF</a>
    </section>
    <?php
}

add_action( 'wp_enqueue_scripts', function () {
    $url = get_template_directory_uri();
    $folder = get_template_directory();
    $css = filemtime( $folder . '/site.min.css' );
    wp_enqueue_style( 'situ-site', $url . '/site.min.css', array(), $css );
    wp_enqueue_style( 'situ-overrides', get_stylesheet_uri(), array( 'situ-site' ), filemtime( $folder . '/style.css' ) );
    wp_enqueue_script( 'situ-site', $url . '/home.min.js', array(), filemtime( $folder . '/home.min.js' ), true );
    if ( is_front_page() && isset( wp_scripts()->registered['jquery-core'] ) ) {
        // The hero works independently of the galleries further down the page.
        $jquery = wp_scripts()->registered['jquery-core'];
        $gallery_scripts = array(
            'jquery' => add_query_arg( 'ver', $jquery->ver, site_url( $jquery->src ) ),
            'owl'    => add_query_arg( 'ver', '2.3.4', $url . '/owl.carousel.min.js' ),
        );
        wp_add_inline_script( 'situ-site', 'const situGalleryScripts = ' . wp_json_encode( $gallery_scripts ) . ';', 'before' );
    }
    $page = get_queried_object();
    if ( $page instanceof WP_Post && ! get_post_meta( $page->ID, 'situ_pdf', true ) && ! has_shortcode( $page->post_content, 'dflip' ) ) {
        wp_dequeue_script( 'dflip-script' );
        wp_dequeue_style( 'dflip-style' );
    }
}, 30 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );

add_shortcode( 'situ_contact', function () {
    ob_start();
    get_template_part( 'contact-section' );
    return ob_get_clean();
} );

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    register_nav_menus( array(
        'top'     => 'Top bar',
        'primary' => 'Main navigation',
        'footer'  => 'Footer links',
    ) );
} );

add_action( 'init', function () {
    add_post_type_support( 'page', 'excerpt' );
    foreach ( array( 'situ_project' => 'Project', 'situ_slide' => 'Slide' ) as $type => $label ) {
        register_post_type( $type, array(
            'labels' => array( 'name' => $label . 's', 'singular_name' => $label ),
            'public' => 'situ_project' === $type,
            'show_ui' => true,
            'show_in_rest' => true,
            'rewrite' => 'situ_project' === $type ? array( 'slug' => 'projects', 'with_front' => false ) : false,
            'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
            'menu_icon' => 'situ_project' === $type ? 'dashicons-portfolio' : 'dashicons-images-alt2',
        ) );
    }
} );

function situ_field( $key, $id = 0 ) {
    return get_post_meta( $id ?: get_option( 'page_on_front' ), $key, true );
}

function situ_image( $key ) {
    return situ_photo_url( situ_field( $key ) );
}

function situ_heading( $key ) {
    $heading = esc_html( situ_field( $key ) );
    $parts = explode( ' ', $heading );
    $highlight = 'about_heading' === $key ? 0 : count( $parts ) - 1;
    if ( 'services_heading' === $key && count( $parts ) > 2 ) {
        $highlight = 1;
    }
    $parts[$highlight] = '<span class="text-theme-colored1">' . $parts[$highlight] . '</span>';
    return implode( ' ', $parts );
}

function situ_gallery() {
    $photos = array();
    foreach ( parse_blocks( get_post_field( 'post_content', get_option( 'page_on_front' ) ) ) as $block ) {
        if ( 'core/gallery' !== $block['blockName'] ) {
            continue;
        }
        foreach ( $block['innerBlocks'] as $image ) {
            if ( ! empty( $image['attrs']['id'] ) && wp_attachment_is_image( $image['attrs']['id'] ) ) {
                $photos[] = $image['attrs']['id'];
            }
        }
    }
    return $photos;
}

function situ_home_content() {
    $blocks = parse_blocks( get_post_field( 'post_content', get_option( 'page_on_front' ) ) );
    $blocks = array_filter( $blocks, function ( $block ) {
        return 'core/gallery' !== $block['blockName'];
    } );
    $content = trim( serialize_blocks( $blocks ) );
    if ( $content ) {
        echo '<div class="container situ-content">' . apply_filters( 'the_content', $content ) . '</div>';
    }
}

function situ_items( $type ) {
    return get_posts( array(
        'post_type' => $type,
        'posts_per_page' => -1,
        'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
        'meta_key' => '_thumbnail_id',
    ) );
}

function situ_services( $field ) {
    $ids = situ_field( $field );
    if ( ! $ids ) {
        return array();
    }
    return get_posts( array(
        'post_type' => 'page',
        'post__in' => $ids,
        'orderby' => 'post__in',
        'posts_per_page' => -1,
    ) );
}

function situ_menu( $location, $id, $class ) {
    wp_nav_menu( array(
        'theme_location' => $location,
        'menu_id' => $id,
        'menu_class' => $class,
        'container' => false,
        'fallback_cb' => false,
    ) );
}

add_filter( 'nav_menu_submenu_css_class', function ( $classes, $args ) {
    if ( 'primary' === $args->theme_location ) {
        $classes[] = 'dropdown';
    }
    return $classes;
}, 10, 2 );

add_filter( 'nav_menu_item_title', function ( $title, $item, $args ) {
    if ( 'top' === $args->theme_location ) {
        return '<strong>' . esc_html( $title ) . '</strong>';
    }
    if ( in_array( 'loginbtn', $item->classes, true ) ) {
        $label = is_user_logged_in() ? 'My account' : $title;
        return '<i class="fa fa-user-o" aria-hidden="true"></i>' . esc_html( $label );
    }
    return $title;
}, 10, 3 );

add_filter( 'nav_menu_link_attributes', function ( $attributes, $item ) {
    if ( is_user_logged_in() && in_array( 'loginbtn', $item->classes, true ) ) {
        $attributes['href'] = situ_account_url( 'my-account' );
    }
    return $attributes;
}, 10, 2 );

add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
    if ( 'footer' !== $args->theme_location ) {
        return $items;
    }
    $locations = get_nav_menu_locations();
    $primary = wp_get_nav_menu_items( $locations['primary'] ?? 0 );
    foreach ( $items as $item ) {
        if ( '#' !== $item->url ) {
            continue;
        }
        foreach ( $primary ?: array() as $parent ) {
            if ( $item->title !== $parent->title ) {
                continue;
            }
            foreach ( $primary as $child ) {
                if ( (int) $child->menu_item_parent === (int) $parent->ID ) {
                    $item->url = $child->url;
                    break;
                }
            }
        }
    }
    return $items;
}, 10, 2 );

add_action( 'init', function () {
    register_post_type( 'situ_message', array(
        'label'           => 'Contact messages',
        'show_ui'         => true,
        'public'          => false,
        'capability_type' => 'page',
        'map_meta_cap'    => true,
        'supports'        => array( 'title', 'editor' ),
    ) );
} );

function situ_receive_message() {
    check_admin_referer( 'situ_contact' );
    if ( ! empty( $_POST['situ_website'] ) || ! situ_rate_hit( situ_rate_key( 'contact' ), 5, 10 * MINUTE_IN_SECONDS ) ) {
        wp_safe_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ?: home_url( '/' ) ) . '#contact', 303 );
        exit;
    }
    $fields = wp_unslash( $_POST );
    $name = sanitize_text_field( $fields['name'] ?? '' );
    $email = sanitize_email( $fields['email'] ?? '' );
    $phone = sanitize_text_field( $fields['phone'] ?? '' );
    $subject = sanitize_text_field( $fields['subject'] ?? '' );
    $message = sanitize_textarea_field( $fields['message'] ?? '' );
    $status = 'error';
    if ( $name && is_email( $email ) && $phone && $subject && $message ) {
        $id = wp_insert_post( wp_slash( array(
            'post_type'    => 'situ_message',
            'post_status'  => 'private',
            'post_title'   => $subject,
            'post_content' => "$name\n$email\n$phone\n\n$message",
        ) ) );
        if ( $id ) {
            $status = 'received';
        }
    }
    $return = wp_get_referer() ?: home_url( '/' );
    wp_safe_redirect( add_query_arg( 'contact', $status, $return ) . '#contact', 303 );
    exit;
}
add_action( 'admin_post_situ_contact', 'situ_receive_message' );
add_action( 'admin_post_nopriv_situ_contact', 'situ_receive_message' );
