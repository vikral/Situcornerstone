<?php
if ( is_front_page() ) {
    require __DIR__ . '/front-page.php';
    return;
}
get_header();
while ( have_posts() ) {
    the_post();
    $full_width = has_shortcode( get_the_content(), 'situ_contact' );
    $account = has_shortcode( get_the_content(), 'situ_login' );
    ?>
    <main class="<?= $account ? 'situ-account' : ( $full_width ? 'situ-contact-page' : 'container situ-content' ) ?>">
        <?php if ( ! $account && ( ! $full_width || get_post_field( 'post_name' ) === 'register' ) ) : ?>
            <h1><?php the_title(); ?></h1>
            <?php if ( has_post_thumbnail() ) : ?>
                <?= situ_photo( get_post_thumbnail_id(), 'wp-post-image', '(max-width: 768px) 100vw, 1200px', true ) ?>
            <?php endif; ?>
        <?php endif; ?>
        <?php the_content(); ?>
        <?php situ_flipbook(); ?>
    </main>
    <?php
}
get_footer();
