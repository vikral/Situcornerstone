<?php
function situ_account_url( $slug = 'log-in' ) {
    $page = get_page_by_path( $slug );
    return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function situ_rate_key( $action, $identity = '' ) {
    $address = $_SERVER['REMOTE_ADDR'] ?? '';
    return 'situ_' . $action . '_' . hash_hmac( 'sha256', $address . '|' . strtolower( $identity ), wp_salt( 'auth' ) );
}

function situ_rate_hit( $key, $limit, $window ) {
    $bucket = get_transient( $key );
    if ( ! is_array( $bucket ) || $bucket['expires'] <= time() ) {
        $bucket = array( 'hits' => 0, 'expires' => time() + $window );
    }
    if ( $bucket['hits'] >= $limit ) {
        return false;
    }
    ++$bucket['hits'];
    set_transient( $key, $bucket, $bucket['expires'] - time() );
    return true;
}

function situ_is_login_request() {
    return 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) &&
        ( 'wp-login.php' === ( $GLOBALS['pagenow'] ?? '' ) || isset( $_POST['situ_login'] ) );
}

add_filter( 'authenticate', function ( $user, $login ) {
    if ( ! situ_is_login_request() || ! $login ) {
        return $user;
    }
    $account = get_transient( situ_rate_key( 'login', $login ) );
    $network = get_transient( situ_rate_key( 'network' ) );
    if ( ( $account['hits'] ?? 0 ) >= 5 || ( $network['hits'] ?? 0 ) >= 30 ) {
        return new WP_Error( 'situ_limit', 'Too many attempts. Wait 15 minutes before trying again.' );
    }
    return $user;
}, 99, 2 );

add_action( 'wp_login_failed', function ( $login, $error ) {
    if ( ! situ_is_login_request() || 'situ_limit' === $error->get_error_code() ) {
        return;
    }
    situ_rate_hit( situ_rate_key( 'login', $login ), 5, 15 * MINUTE_IN_SECONDS );
    situ_rate_hit( situ_rate_key( 'network' ), 30, 15 * MINUTE_IN_SECONDS );
}, 10, 2 );

add_action( 'wp_login', function ( $login ) {
    delete_transient( situ_rate_key( 'login', $login ) );
} );

function situ_form_guard( $action ) {
    wp_nonce_field( $action );
    ?>
    <div class="situ-trap" aria-hidden="true">
        <label for="situ-website">Leave this field empty</label>
        <input id="situ-website" type="text" name="situ_website" tabindex="-1" autocomplete="off">
    </div>
    <?php
}

function situ_account_redirect( $slug, $status = '' ) {
    $url = situ_account_url( $slug );
    wp_safe_redirect( $status ? add_query_arg( 'notice', $status, $url ) : $url, 303 );
    exit;
}

add_action( 'template_redirect', function () {
    if ( ! is_page( array( 'log-in', 'forgot-password', 'my-account' ) ) ) {
        return;
    }
    nocache_headers();
    if ( is_page( 'my-account' ) ) {
        if ( ! is_user_logged_in() ) {
            situ_account_redirect( 'log-in' );
        }
        return;
    }
    if ( is_user_logged_in() ) {
        situ_account_redirect( 'my-account' );
    }
    if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
        return;
    }
    $reset = is_page( 'forgot-password' );
    $slug = $reset ? 'forgot-password' : 'log-in';
    $action = $reset ? 'situ_recovery' : 'situ_login';
    $nonce = $_POST['_wpnonce'] ?? '';
    if ( ! is_string( $nonce ) || ! wp_verify_nonce( $nonce, $action ) || ! empty( $_POST['situ_website'] ) ) {
        situ_account_redirect( $slug, 'invalid' );
    }
    $login = isset( $_POST['user_login'] ) && is_string( $_POST['user_login'] ) ? trim( wp_unslash( $_POST['user_login'] ) ) : '';
    if ( ! $login || strlen( $login ) > 254 ) {
        situ_account_redirect( $slug, 'invalid' );
    }
    if ( $reset ) {
        if ( ! situ_rate_hit( situ_rate_key( 'recovery' ), 5, 15 * MINUTE_IN_SECONDS ) ) {
            situ_account_redirect( $slug, 'limited' );
        }
        retrieve_password( wp_slash( $login ) );
        situ_account_redirect( $slug, 'sent' );
    }
    $password = isset( $_POST['user_password'] ) && is_string( $_POST['user_password'] ) ? wp_unslash( $_POST['user_password'] ) : '';
    if ( ! $password ) {
        situ_account_redirect( $slug, 'invalid' );
    }
    $user = wp_signon( array(
        'user_login' => $login,
        'user_password' => $password,
        'remember' => ! empty( $_POST['rememberme'] ),
    ) );
    if ( is_wp_error( $user ) ) {
        situ_account_redirect( $slug, 'situ_limit' === $user->get_error_code() ? 'limited' : 'invalid' );
    }
    situ_account_redirect( 'my-account' );
} );

add_shortcode( 'situ_login', function () {
    ob_start();
    get_template_part( 'account-form' );
    return ob_get_clean();
} );

add_action( 'login_enqueue_scripts', function () {
    wp_enqueue_style( 'situ-reset', get_template_directory_uri() . '/reset.css', array(), filemtime( __DIR__ . '/reset.css' ) );
} );
add_filter( 'login_headerurl', function () {
    return home_url( '/' );
} );
add_filter( 'login_headertext', function () {
    return get_bloginfo( 'name' );
} );
add_filter( 'lostpassword_url', function () {
    return situ_account_url( 'forgot-password' );
} );
