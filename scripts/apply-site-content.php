<?php
// Apply the reviewed content changes to an existing Situ installation, using its own URLs and IDs.
if ( PHP_SAPI !== 'cli' ) {
    exit;
}
if ( ! in_array( $argv[1] ?? '', array( '--check', '--apply' ), true ) ) {
    exit( "Usage: php scripts/apply-site-content.php --check or --apply\n" );
}
require dirname( __DIR__ ) . '/wp-load.php';

$apply = '--apply' === $argv[1];
$home = (int) get_option( 'page_on_front' );
$menu = get_nav_menu_locations()['primary'] ?? 0;
if ( ! $home || ! $menu || 'situ' !== get_stylesheet() ) {
    exit( "Expected the Situ theme, a static homepage and a primary menu.\n" );
}

function situ_import_page( $slug, $type = 'page' ) {
    $page = get_page_by_path( $slug, OBJECT, $type );
    if ( ! $page || 'publish' !== $page->post_status ) {
        exit( "Missing published {$type}: {$slug}\n" );
    }
    return $page;
}

function situ_import_post( $changes ) {
    $id = $changes['ID'] ?? 0;
    if ( $id && ! array_diff_assoc( $changes, (array) get_post( $id ) ) ) {
        return $id;
    }
    echo 'Update: ' . ( $changes['post_title'] ?? get_the_title( $id ) ) . "\n";
    if ( ! $GLOBALS['apply'] ) {
        return $id;
    }
    $result = $id ? wp_update_post( wp_slash( $changes ), true ) : wp_insert_post( wp_slash( $changes ), true );
    if ( is_wp_error( $result ) || ! $result ) {
        exit( "Unable to save post.\n" );
    }
    return $result;
}

function situ_import_meta( $id, $key, $value ) {
    if ( get_post_meta( $id, $key, true ) === $value ) {
        return;
    }
    echo "Update: {$key}\n";
    if ( $GLOBALS['apply'] && ! update_post_meta( $id, $key, $value ) ) {
        exit( "Unable to save {$key}.\n" );
    }
}

$traffic = situ_import_page( 'traffic-management' );
$optimisation = get_page_by_path( 'traffic-systems-optimisation' );
$solar = get_page_by_path( 'solar-electricity-systems' ) ?: situ_import_page( 'parcel-delivery' );
$certificates = get_page_by_path( 'ep-certificates' );
$related = array_map( 'situ_import_page', array( 'road-construction', 'street-works-planning', 'route-vegetation-clearance' ) );
$slides = array();
foreach ( array( 'traffic-management', 'route-vegetation-clearance', 'street-lights', 'road-construction' ) as $slug ) {
    $slides[] = situ_import_page( $slug, 'situ_slide' );
}
$areas = get_post_meta( $home, 'service_areas', true );
if ( ! is_array( $areas ) || ! array_intersect( $areas, array( $traffic->ID, $optimisation->ID ?? 0 ) ) ) {
    exit( "Expected the traffic service in the homepage service areas.\n" );
}
$items = wp_get_nav_menu_items( $menu );
$parents = $entries = array();
foreach ( $items as $item ) {
    $parents[ $item->title ] = $item->ID;
    if ( 'page' === $item->object ) {
        $entries[ $item->object_id ] = $item;
    }
}
if ( ! isset( $parents['Transportation'], $parents['Utilities'], $entries[ $solar->ID ], $entries[ $traffic->ID ] ) ) {
    exit( "Expected the original Transportation and Utilities menus.\n" );
}
$contact = get_permalink( situ_import_page( 'contact-us' ) );
$register = get_permalink( situ_import_page( 'register' ) );
$cabling = get_permalink( situ_import_page( 'underground-electric-cabling' ) );

foreach ( array(
    'office_phone'       => '+44 2033528228',
    'ghana_phone'        => '+233 204 987 988',
    'office_address'     => 'Suite 12, 15-17 Warminster Road, London, SE25 4DP',
    'experience_heading' => '20+ Years of Industry Experience',
) as $key => $value ) {
    situ_import_meta( $home, $key, $value );
}

$solar_blocks = array(
    'Solar panels turn sunlight into electricity. Planning a system starts with the amount of power you need, the times you use it and the space available for panels.',
    'How much electricity do you need?' => 'List the equipment you want to power and when it runs. For an existing building, recent electricity bills can help estimate demand. For a new site, include the expected daily hours of use.',
    'Where can the panels go?' => 'A site plan can show the available roof or ground area, nearby buildings and trees. Shade and the direction the panels face affect how much electricity they can generate.',
    'What to include in your enquiry' => 'Share the site location, any plans or photographs and your proposed dates. Tell us whether the system will connect to the grid and whether you need power after sunset.',
    '<a href="' . esc_url( $contact ) . '">Discuss your project</a> · <a href="' . esc_url( $cabling ) . '">Underground Electric Cabling</a>',
    '<a href="' . esc_url( $register ) . '">Subscribe</a> to ask about reading or downloading service materials.',
);
$solar_content = '';
foreach ( $solar_blocks as $heading => $text ) {
    if ( is_string( $heading ) ) {
        $solar_content .= '<!-- wp:heading --><h2 class="wp-block-heading">' . $heading . '</h2><!-- /wp:heading -->';
    }
    $solar_content .= '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->';
}
situ_import_post( array(
    'ID'           => $solar->ID,
    'post_title'   => 'Solar Electricity Systems',
    'post_name'    => 'solar-electricity-systems',
    'post_excerpt' => 'Plan a solar electricity system around your site, its power needs and the available space for panels.',
    'post_content' => $solar_content,
) );
if ( $certificates && 'publish' === $certificates->post_status ) {
    situ_import_post( array( 'ID' => $certificates->ID, 'post_status' => 'draft' ) );
    if ( isset( $entries[ $certificates->ID ] ) ) {
        situ_import_post( array( 'ID' => $entries[ $certificates->ID ]->ID, 'post_status' => 'draft' ) );
    }
}

situ_import_post( array( 'ID' => $traffic->ID, 'post_title' => 'Road Works Traffic Management' ) );
if ( ! $optimisation ) {
    $intro = 'We review traffic flows, access needs and road layouts to help highway authorities plan routes through or around a work area. The aim is to reduce delays while keeping routes safe for drivers and pedestrians.';
    $content = preg_replace( '~<p>.*?</p>~s', '<p>' . $intro . '</p>', $traffic->post_content, 1 );
    $id = situ_import_post( array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_name'    => 'traffic-systems-optimisation',
        'post_title'   => 'Traffic Systems Optimisation',
        'post_excerpt' => 'Plan traffic flows around roadworks, diversions and temporary closures.',
        'post_content' => $content,
    ) );
    if ( $apply && has_post_thumbnail( $traffic ) ) {
        set_post_thumbnail( $id, get_post_thumbnail_id( $traffic ) );
    }
} else {
    $id = $optimisation->ID;
}

foreach ( $slides as $index => $slide ) {
    $changes = array( 'ID' => $slide->ID, 'menu_order' => $index + 1 );
    if ( ! $index ) {
        $changes['post_title'] = 'Traffic Systems Optimisation';
        $changes['post_excerpt'] = 'Enhancing traffic management systems through comprehensive traffic analysis, signal coordination, intelligent transport technologies, congestion mitigation, and network performance monitoring to improve traffic flow, road safety, and operational efficiency.';
    }
    situ_import_post( $changes );
}
if ( ! $id ) {
    echo "The new traffic service will also be linked from the menu, homepage and related pages.\n";
    return;
}
situ_import_meta( $slides[0]->ID, 'slide_page', (string) $id );
foreach ( $areas as $index => $area ) {
    if ( (int) $area === $traffic->ID ) {
        $areas[ $index ] = (string) $id;
    }
}
situ_import_meta( $home, 'service_areas', $areas );
foreach ( $related as $page ) {
    $content = str_replace( get_permalink( $traffic ), get_permalink( $id ), $page->post_content );
    $content = str_replace( '>Traffic Management<', '>Traffic Systems Optimisation<', $content );
    situ_import_post( array( 'ID' => $page->ID, 'post_content' => $content ) );
}
foreach ( array( $solar->ID => 'Utilities', $id => 'Transportation' ) as $page_id => $parent ) {
    if ( isset( $entries[ $page_id ] ) ) {
        situ_import_meta( $entries[ $page_id ]->ID, '_menu_item_menu_item_parent', (string) $parents[ $parent ] );
        continue;
    }
    echo "Add menu entry under {$parent}\n";
    if ( $apply ) {
        $result = wp_update_nav_menu_item( $menu, 0, array(
            'menu-item-type'      => 'post_type',
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $page_id,
            'menu-item-parent-id' => $parents[ $parent ],
            'menu-item-status'    => 'publish',
        ) );
        if ( is_wp_error( $result ) ) {
            exit( "Unable to save menu.\n" );
        }
    }
}
echo $apply ? "Content update complete.\n" : "Check complete. No changes written.\n";
