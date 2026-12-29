<?php
// Keep the default Slides list in the same order as the homepage carousel.
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! $query->is_main_query() || 'situ_slide' !== $query->get( 'post_type' ) || 'edit.php' !== $GLOBALS['pagenow'] ) {
        return;
    }
    if ( ! empty( $_GET['orderby'] ) || ! empty( $_GET['order'] ) || $query->is_search() ) {
        return;
    }
    $query->set( 'orderby', array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
    $query->set( 'posts_per_page', -1 );
} );

// Only published slides with a featured image appear in the carousel.
function situ_editable_slide_ids() {
    $ids = array();
    foreach ( situ_items( 'situ_slide' ) as $slide ) {
        if ( ! current_user_can( 'edit_post', $slide->ID ) ) {
            return array();
        }
        $ids[] = $slide->ID;
    }
    return $ids;
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( 'edit.php' !== $hook || 'situ_slide' !== get_current_screen()->post_type ) {
        return;
    }
    $ids = situ_editable_slide_ids();
    if ( count( $ids ) < 2 ) {
        return;
    }
    wp_enqueue_script(
        'situ-slide-order',
        get_theme_file_uri( 'slide-order.js' ),
        array( 'jquery-ui-sortable', 'jquery-touch-punch', 'wp-a11y' ),
        filemtime( __DIR__ . '/slide-order.js' ),
        true
    );
    wp_add_inline_script( 'situ-slide-order', 'const situSlideOrder = ' . wp_json_encode( array(
        'ids'   => $ids,
        'nonce' => wp_create_nonce( 'situ_slide_order' ),
    ) ) . ';', 'before' );
    wp_add_inline_style( 'list-tables', '
        .situ-slide-handle {
            float: left;
            margin: -4px 8px 0 0;
            min-width: 32px;
            cursor: grab;
            touch-action: none;
        }
        .situ-slide-handle:active { cursor: grabbing; }
        .situ-slide-placeholder { background: #dbeafe; }
        #the-list .ui-sortable-helper { background: #fff; box-shadow: 0 2px 8px #0003; }
        .situ-slide-status { clear: both; margin: 12px 0; }
    ' );
} );

add_action( 'wp_ajax_situ_slide_order', function () {
    check_ajax_referer( 'situ_slide_order', 'nonce' );
    $current = situ_editable_slide_ids();
    if ( count( $current ) < 2 ) {
        wp_send_json_error( null, 403 );
    }
    if ( ! isset( $_POST['previous'], $_POST['order'] ) || ! is_array( $_POST['previous'] ) || ! is_array( $_POST['order'] ) ) {
        wp_send_json_error( null, 400 );
    }
    $previous = array_map( 'intval', $_POST['previous'] );
    $order = array_map( 'intval', $_POST['order'] );
    if ( $previous !== $current ) {
        wp_send_json_error( null, 409 );
    }
    if ( count( $order ) !== count( $current ) || array_diff( $current, $order ) ) {
        wp_send_json_error( null, 400 );
    }

    // Write the entire permutation in one statement so a failed save cannot leave a partial order.
    global $wpdb;
    $positions = array();
    foreach ( $order as $index => $id ) {
        $positions[] = $wpdb->prepare( 'WHEN %d THEN %d', $id, $index + 1 );
    }
    $cases = implode( ' ', $positions );
    $ids = implode( ',', $current );
    $saved = $wpdb->query( "UPDATE {$wpdb->posts} SET menu_order = CASE ID {$cases} END
        WHERE post_type = 'situ_slide' AND ID IN ({$ids})" );
    if ( false === $saved ) {
        wp_send_json_error( null, 500 );
    }
    foreach ( $current as $id ) {
        clean_post_cache( $id );
    }
    wp_send_json_success();
} );
