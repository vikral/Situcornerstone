<?php
$slides = situ_items( 'situ_slide' );
if ( ! $slides ) {
    return;
}
?>
<section id="home" class="situ-hero" aria-label="Featured services" aria-roledescription="carousel">
    <?php foreach ( $slides as $index => $slide ) :
        $destination = situ_field( 'slide_page', $slide->ID );
        $active = 0 === $index;
    ?>
        <article class="hero-slide<?= $active ? ' is-active' : '' ?>" aria-hidden="<?= $active ? 'false' : 'true' ?>" <?= $active ? '' : 'inert' ?>>
            <?php if ( ! $active ) : ?><template><?php endif; ?>
            <?= situ_photo( get_post_thumbnail_id( $slide ), 'hero-photo', '100vw', $active ) ?>
            <?php if ( ! $active ) : ?></template><?php endif; ?>
            <div class="container hero-content">
                <h2><?= esc_html( $slide->post_title ) ?></h2>
                <?php if ( $slide->post_excerpt ) : ?>
                    <p><?= esc_html( $slide->post_excerpt ) ?></p>
                <?php endif; ?>
                <?php if ( $destination && 'publish' === get_post_status( $destination ) ) : ?>
                    <a class="hero-link" href="<?= esc_url( get_permalink( $destination ) ) ?>">
                        <?= esc_html( situ_field( 'read_more' ) ) ?>
                        <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if ( count( $slides ) > 1 ) : ?>
        <div class="container hero-controls">
            <div class="hero-pagination">
                <?php foreach ( $slides as $index => $slide ) : ?>
                    <button type="button" aria-label="<?= esc_attr( $slide->post_title ) ?>" aria-current="<?= $index ? 'false' : 'true' ?>"></button>
                <?php endforeach; ?>
            </div>
            <button type="button" class="hero-pause" aria-label="Pause slideshow"><i class="fa fa-pause" aria-hidden="true"></i></button>
            <button type="button" class="hero-prev" aria-label="Previous slide"><i class="fa fa-angle-left" aria-hidden="true"></i></button>
            <button type="button" class="hero-next" aria-label="Next slide"><i class="fa fa-angle-right" aria-hidden="true"></i></button>
        </div>
    <?php endif; ?>
</section>
