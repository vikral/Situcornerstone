<?php
$reset = is_page( 'forgot-password' );
$notice = isset( $_GET['notice'] ) && is_string( $_GET['notice'] ) ? sanitize_key( $_GET['notice'] ) : '';
$messages = array(
    'invalid' => $reset ? 'Enter your username or email address and try again.' : 'Check your username or email address and password, then try again.',
    'limited' => 'Too many attempts. Please wait 15 minutes before trying again.',
    'sent' => 'If an account matches your details, check your inbox for a password reset link. If it does not arrive, contact the office for help.',
);
?>
<section class="account-panel">
    <div class="account-photo">
        <?= situ_photo( situ_field( 'experience_image' ), '', '(max-width: 800px) 100vw, 500px' ) ?>
        <div>
            <strong>Situ Cornerstone</strong>
            <p>Security, infrastructure, transport and utilities</p>
        </div>
    </div>
    <div class="account-body">
        <?php if ( is_user_logged_in() ) : ?>
            <h1>My account</h1>
            <p>Signed in as <strong><?= esc_html( wp_get_current_user()->display_name ) ?></strong></p>
            <a class="account-submit" href="<?= esc_url( get_edit_profile_url() ) ?>">Edit profile</a>
            <a class="account-link" href="<?= esc_url( wp_logout_url( situ_account_url() ) ) ?>">Log out</a>
            <a class="account-link" href="<?= esc_url( situ_account_url( 'pay-to-read-more' ) ) ?>">Service materials</a>
        <?php else : ?>
            <h1><?= $reset ? 'Reset your password' : 'Log in' ?></h1>
            <p><?= $reset ? 'Enter your username or email address to request a reset link.' : 'Use your Situ Cornerstone account to sign in.' ?></p>
            <?php if ( isset( $messages[$notice] ) ) : ?>
                <p class="account-notice" role="<?= 'sent' === $notice ? 'status' : 'alert' ?>"><?= esc_html( $messages[$notice] ) ?></p>
            <?php endif; ?>
            <form method="post" action="<?= esc_url( situ_account_url( $reset ? 'forgot-password' : 'log-in' ) ) ?>">
                <?php situ_form_guard( $reset ? 'situ_recovery' : 'situ_login' ); ?>
                <input type="hidden" name="<?= $reset ? 'situ_recovery' : 'situ_login' ?>" value="1">
                <label for="situ-user">Username or email address</label>
                <input type="text" id="situ-user" name="user_login" autocomplete="username" required maxlength="254">
                <?php if ( ! $reset ) : ?>
                    <label for="situ-password">Password</label>
                    <div class="account-password">
                        <input type="password" id="situ-password" name="user_password" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" aria-controls="situ-password" aria-pressed="false">Show</button>
                    </div>
                    <div class="account-options">
                        <label><input type="checkbox" name="rememberme" value="1"> Remember me</label>
                        <a href="<?= esc_url( situ_account_url( 'forgot-password' ) ) ?>">Forgot password?</a>
                    </div>
                <?php endif; ?>
                <button type="submit" class="account-submit"><?= $reset ? 'Send reset link' : 'Log in' ?></button>
            </form>
            <?php if ( $reset ) : ?>
                <a class="account-link" href="<?= esc_url( situ_account_url() ) ?>">Back to login</a>
                <a class="account-link" href="<?= esc_url( situ_account_url( 'contact-us' ) ) ?>">Contact the office</a>
            <?php else : ?>
                <p class="account-link">Need access? <a href="<?= esc_url( situ_account_url( 'register' ) ) ?>">Request a subscription</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
